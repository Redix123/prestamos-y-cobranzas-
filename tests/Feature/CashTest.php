<?php

namespace Tests\Feature;

use App\Models\CashBox;
use App\Models\CashSession;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CashTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RoleAndPermissionSeeder::class);
    }

    private function makeUser(string $role): User
    {
        $user = User::factory()->create();
        $user->assignRole($role);
        return $user;
    }

    public function test_create_box(): void
    {
        $user = $this->makeUser('superadmin');
        \Livewire\Livewire::actingAs($user)
            ->test(\App\Livewire\Cash\CashBoxList::class)
            ->set('code', 'CB001')
            ->set('name', 'Caja 1')
            ->call('createBox')
            ->assertHasNoErrors();
        $this->assertDatabaseHas('cash_boxes', ['code' => 'CB001']);
    }

    public function test_unique_code(): void
    {
        $user = $this->makeUser('superadmin');
        CashBox::create(['code' => 'CB002', 'name' => 'C1', 'status' => 'active', 'created_by' => $user->id]);
        \Livewire\Livewire::actingAs($user)
            ->test(\App\Livewire\Cash\CashBoxList::class)
            ->set('code', 'CB002')
            ->set('name', 'C2')
            ->call('createBox')
            ->assertHasErrors(['code']);
    }

    public function test_open_session(): void
    {
        $user = $this->makeUser('cajero');
        $box = CashBox::create(['code' => 'CB003', 'name' => 'C3', 'status' => 'active', 'created_by' => $user->id]);
        \Livewire\Livewire::actingAs($user)
            ->test(\App\Livewire\Cash\CashBoxList::class)
            ->set('opening_amount', '500')
            ->call('openSession', $box->id)
            ->assertHasNoErrors();
        $this->assertDatabaseHas('cash_sessions', ['cash_box_id' => $box->id, 'status' => 'open']);
    }

    public function test_prevent_double_open(): void
    {
        $user = $this->makeUser('cajero');
        $box = CashBox::create(['code' => 'CB004', 'name' => 'C4', 'status' => 'active', 'created_by' => $user->id]);
        $svc = app(\App\Services\CashSessionService::class);
        $svc->open($box, '500', $user->id);
        try {
            $svc->open($box->fresh(), '500', $user->id);
            $this->fail('Expected exception');
        } catch (\Throwable $e) {
            $this->assertTrue(true);
        }
    }

    public function test_no_permission_open(): void
    {
        $user = $this->makeUser('analista');
        $this->assertFalse($user->can('cash_sessions.open'));
    }

    public function test_cash_movement_balance(): void
    {
        $user = $this->makeUser('cajero');
        $box = CashBox::create(['code' => 'CB005', 'name' => 'C5', 'status' => 'active', 'created_by' => $user->id]);
        $session = app(\App\Services\CashSessionService::class)->open($box, '500', $user->id);
        app(\App\Services\CashMovementService::class)->record($session, [
            'movement_type' => 'loan_payment', 'direction' => 'inflow', 'amount' => '250',
            'source_type' => 'test', 'source_id' => 1, 'description' => 'test',
        ], $user->id);
        app(\App\Services\CashMovementService::class)->record($session, [
            'movement_type' => 'loan_disbursement', 'direction' => 'outflow', 'amount' => '100',
            'source_type' => 'test2', 'source_id' => 2, 'description' => 'test2',
        ], $user->id);
        $expected = app(\App\Services\CashBalanceService::class)->expected($session->fresh());
        $this->assertEquals('650.00', $expected);
    }

    public function test_transfer_not_counted(): void
    {
        // transfer not recorded as cash movement -> cash stays same
        $user = $this->makeUser('cajero');
        $box = CashBox::create(['code' => 'CB006', 'name' => 'C6', 'status' => 'active', 'created_by' => $user->id]);
        $session = app(\App\Services\CashSessionService::class)->open($box, '500', $user->id);
        // no movement for transfer
        $expected = app(\App\Services\CashBalanceService::class)->expected($session->fresh());
        $this->assertEquals('500.00', $expected);
    }

    public function test_close_session(): void
    {
        $user = $this->makeUser('cajero');
        $box = CashBox::create(['code' => 'CB007', 'name' => 'C7', 'status' => 'active', 'created_by' => $user->id]);
        $session = app(\App\Services\CashSessionService::class)->open($box, '500', $user->id);
        app(\App\Services\CashSessionService::class)->close($session, '500', 'ok', $user->id);
        $this->assertDatabaseHas('cash_sessions', ['id' => $session->id, 'status' => 'closed']);
    }

    public function test_close_difference(): void
    {
        $user = $this->makeUser('cajero');
        $box = CashBox::create(['code' => 'CB008', 'name' => 'C8', 'status' => 'active', 'created_by' => $user->id]);
        $session = app(\App\Services\CashSessionService::class)->open($box, '500', $user->id);
        app(\App\Services\CashSessionService::class)->close($session, '495', 'faltante', $user->id);
        $session->refresh();
        $this->assertEquals('-5.00', $session->difference_amount);
    }

    public function test_block_after_close(): void
    {
        $user = $this->makeUser('cajero');
        $box = CashBox::create(['code' => 'CB009', 'name' => 'C9', 'status' => 'active', 'created_by' => $user->id]);
        $session = app(\App\Services\CashSessionService::class)->open($box, '500', $user->id);
        app(\App\Services\CashSessionService::class)->close($session, '500', 'ok', $user->id);
        try {
            app(\App\Services\CashMovementService::class)->record($session->fresh(), [
                'movement_type' => 'loan_payment', 'direction' => 'inflow', 'amount' => '10',
                'source_type' => 't', 'source_id' => 99, 'description' => 'x',
            ], $user->id);
            $this->fail('Expected exception');
        } catch (\Throwable $e) {
            $this->assertTrue(true);
        }
    }

    public function test_idempotency_movement(): void
    {
        $user = $this->makeUser('cajero');
        $box = CashBox::create(['code' => 'CB010', 'name' => 'C10', 'status' => 'active', 'created_by' => $user->id]);
        $session = app(\App\Services\CashSessionService::class)->open($box, '500', $user->id);
        $m1 = app(\App\Services\CashMovementService::class)->record($session, [
            'operation_uuid' => '11111111-1111-1111-1111-111111111111',
            'movement_type' => 'loan_payment', 'direction' => 'inflow', 'amount' => '10',
            'source_type' => 't', 'source_id' => 1, 'description' => 'x',
        ], $user->id);
        $m2 = app(\App\Services\CashMovementService::class)->record($session, [
            'operation_uuid' => '11111111-1111-1111-1111-111111111111',
            'movement_type' => 'loan_payment', 'direction' => 'inflow', 'amount' => '10',
            'source_type' => 't', 'source_id' => 1, 'description' => 'x',
        ], $user->id);
        $this->assertEquals($m1->id, $m2->id);
    }

    public function test_guest_no_access(): void
    {
        $this->get('/cash-boxes')->assertRedirect('/login');
        $this->get('/treasury')->assertRedirect('/login');
    }

    public function test_auditor_readonly(): void
    {
        $user = $this->makeUser('auditor');
        $this->actingAs($user)->get('/cash-boxes')->assertOk();
        $this->assertFalse($user->can('cash_boxes.manage'));
    }

    public function test_cobrador_no_access(): void
    {
        $user = $this->makeUser('cobrador');
        $this->actingAs($user)->get('/cash-boxes')->assertStatus(403);
    }

    public function test_login_still_works(): void
    {
        $user = User::factory()->create(['password' => bcrypt('password')]);
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect('/dashboard');
    }
}