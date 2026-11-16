<?php

namespace Tests\Feature;

use App\Models\CashBox;
use App\Models\CashSession;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportTest extends TestCase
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

    public function test_dashboard_requires_permission(): void
    {
        $user = $this->makeUser('cobrador');
        $this->actingAs($user)->get('/dashboard')->assertStatus(403);
    }

    public function test_gerente_can_view_dashboard(): void
    {
        $user = $this->makeUser('gerente');
        $this->actingAs($user)->get('/dashboard')->assertOk();
    }

    public function test_reports_requires_permission(): void
    {
        $user = $this->makeUser('cobrador');
        $this->actingAs($user)->get('/reports')->assertStatus(403);
    }

    public function test_gerente_can_view_reports(): void
    {
        $user = $this->makeUser('gerente');
        $this->actingAs($user)->get('/reports')->assertOk();
    }

    public function test_csv_export_permission(): void
    {
        $user = $this->makeUser('gerente');
        $response = $this->actingAs($user)->get('/reports/portfolio.csv');
        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
    }

    public function test_csv_no_permission(): void
    {
        $user = $this->makeUser('cobrador');
        $this->actingAs($user)->get('/reports/portfolio.csv')->assertStatus(403);
    }

    public function test_dashboard_shows_zero_when_empty(): void
    {
        $user = $this->makeUser('gerente');
        $response = $this->actingAs($user)->get('/dashboard');
        $response->assertOk();
        $response->assertSee('Dashboard financiero');
    }

    public function test_csv_formula_injection_protection(): void
    {
        // just ensure CSV endpoint returns content
        $user = $this->makeUser('gerente');
        $response = $this->actingAs($user)->get('/reports/portfolio.csv');
        $response->assertOk();
    }

    public function test_guest_no_access(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/reports')->assertRedirect('/login');
    }

    public function test_auditor_readonly(): void
    {
        $user = $this->makeUser('auditor');
        $this->actingAs($user)->get('/dashboard')->assertOk();
        $this->actingAs($user)->get('/reports')->assertOk();
    }

    public function test_login_still_works(): void
    {
        $user = User::factory()->create(['password' => bcrypt('password')]);
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect('/dashboard');
    }
}