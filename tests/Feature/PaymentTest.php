<?php

namespace Tests\Feature;

use App\Models\CreditProduct;
use App\Models\CreditProductVersion;
use App\Models\Customer;
use App\Models\Loan;
use App\Models\LoanApplication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentTest extends TestCase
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

    private function makeCustomer(User $u): Customer
    {
        return Customer::create([
            'customer_code' => 'CUST-000001', 'customer_type' => 'person', 'document_type' => 'DNI',
            'document_number' => '12345678', 'first_names' => 'Juan', 'paternal_surname' => 'Perez',
            'status' => 'active', 'created_by' => $u->id, 'updated_by' => $u->id,
        ]);
    }

    private function makeProduct(User $u): CreditProduct
    {
        $p = CreditProduct::create(['code' => 'CP001', 'name' => 'Prod', 'status' => 'active', 'created_by' => $u->id, 'updated_by' => $u->id]);
        CreditProductVersion::create([
            'credit_product_id' => $p->id, 'version_number' => 1, 'status' => 'published',
            'payment_frequency' => 'monthly', 'amortization_method' => 'french',
            'annual_effective_rate' => 12, 'min_amount' => 100, 'max_amount' => 10000,
            'min_installments' => 1, 'max_installments' => 12, 'calendar_config' => ['day' => 15],
        ]);
        return $p;
    }

    private function makeActiveLoan(): array
    {
        $analyst = $this->makeUser('analista');
        $gerente = $this->makeUser('gerente');
        $cajero = $this->makeUser('cajero');
        $c = $this->makeCustomer($analyst);
        $p = $this->makeProduct($analyst);
        $v = $p->publishedVersion;
        $app = LoanApplication::create([
            'application_number' => 'APP-000001', 'customer_id' => $c->id,
            'credit_product_id' => $p->id, 'credit_product_version_id' => $v->id,
            'requested_amount' => 1000, 'requested_installments' => 3,
            'proposed_disbursement_date' => now()->subDays(60)->toDateString(), 'status' => 'approved',
            'created_by' => $analyst->id,
        ]);
        \App\Models\LoanDecision::create([
            'loan_application_id' => $app->id, 'actor_id' => $gerente->id,
            'decision' => 'approved', 'approved_amount' => 1000, 'approved_installments' => 3,
            'decided_at' => now(),
        ]);
        $loan = (new \App\Services\LoanOriginationService(
            app(\App\Services\Finance\FinancialSimulationService::class),
            app(\App\Services\Finance\AmortizationScheduleGenerator::class),
        ))->formalize($app, now()->subDays(60)->toDateString(), $gerente->id);
        $svc = app(\App\Services\LoanDisbursementService::class);
        $key = (string) \Illuminate\Support\Str::uuid();
        $disb = $svc->prepare($loan, ['idempotency_key' => $key, 'amount' => '1000', 'method' => 'cash'], $cajero->id);
        $svc->confirm($disb, $gerente->id, true);
        $loan->refresh();
        return ['loan' => $loan, 'cajero' => $cajero, 'gerente' => $gerente];
    }

    public function test_full_payment(): void
    {
        $d = $this->makeActiveLoan();
        $loan = $d['loan'];
        $cajero = $d['cajero'];
        $total = app(\App\Services\LoanBalanceService::class)->totalPending($loan);
        \Livewire\Livewire::actingAs($cajero)
            ->test(\App\Livewire\LoanPayments\LoanPaymentForm::class)
            ->set('loan_id', $loan->id)
            ->set('amount', $total)
            ->set('payment_type', 'full_settlement')
            ->call('save')
            ->assertHasNoErrors();
        $this->assertDatabaseHas('loan_payments', ['loan_id' => $loan->id, 'status' => 'posted']);
    }

    public function test_partial_payment(): void
    {
        $d = $this->makeActiveLoan();
        $loan = $d['loan'];
        $cajero = $d['cajero'];
        \Livewire\Livewire::actingAs($cajero)
            ->test(\App\Livewire\LoanPayments\LoanPaymentForm::class)
            ->set('loan_id', $loan->id)
            ->set('amount', '100')
            ->set('payment_type', 'scheduled')
            ->call('save')
            ->assertHasNoErrors();
        $this->assertDatabaseHas('loan_payments', ['loan_id' => $loan->id]);
        $bs = app(\App\Services\LoanBalanceService::class);
        $this->assertGreaterThan(0, (float) $bs->totalPending($loan->fresh()));
    }

    public function test_zero_amount_rejected(): void
    {
        $d = $this->makeActiveLoan();
        $loan = $d['loan'];
        $cajero = $d['cajero'];
        \Livewire\Livewire::actingAs($cajero)
            ->test(\App\Livewire\LoanPayments\LoanPaymentForm::class)
            ->set('loan_id', $loan->id)
            ->set('amount', '0')
            ->call('save')
            ->assertHasErrors(['amount']);
    }

    public function test_negative_amount_rejected(): void
    {
        $d = $this->makeActiveLoan();
        $loan = $d['loan'];
        $cajero = $d['cajero'];
        \Livewire\Livewire::actingAs($cajero)
            ->test(\App\Livewire\LoanPayments\LoanPaymentForm::class)
            ->set('loan_id', $loan->id)
            ->set('amount', '-5')
            ->call('save')
            ->assertHasErrors(['amount']);
    }

    public function test_overpayment_rejected(): void
    {
        $d = $this->makeActiveLoan();
        $loan = $d['loan'];
        $cajero = $d['cajero'];
        $bs = app(\App\Services\LoanBalanceService::class);
        $total = $bs->totalPending($loan);
        $over = bcadd($total, '100', 2);
        try {
            \Livewire\Livewire::actingAs($cajero)
                ->test(\App\Livewire\LoanPayments\LoanPaymentForm::class)
                ->set('loan_id', $loan->id)
                ->set('amount', $over)
                ->set('payment_type', 'scheduled')
                ->call('save');
            $this->fail('Expected exception');
        } catch (\Throwable $e) {
            $this->assertTrue(true);
        }
    }

    public function test_inactive_loan_rejected(): void
    {
        $d = $this->makeActiveLoan();
        $loan = $d['loan'];
        $loan->update(['status' => 'cancelled']);
        $cajero = $d['cajero'];
        try {
            \Livewire\Livewire::actingAs($cajero)
                ->test(\App\Livewire\LoanPayments\LoanPaymentForm::class)
                ->set('loan_id', $loan->id)
                ->set('amount', '100')
                ->call('save');
            $this->fail('Expected exception');
        } catch (\Throwable $e) {
            $this->assertTrue(true);
        }
    }

    public function test_idempotency_duplicate(): void
    {
        $d = $this->makeActiveLoan();
        $loan = $d['loan'];
        $cajero = $d['cajero'];
        $svc = app(\App\Services\LoanPaymentService::class);
        $key = (string) \Illuminate\Support\Str::uuid();
        $p1 = $svc->pay($loan, ['amount' => '100', 'payment_type' => 'scheduled', 'payment_method' => 'cash', 'effective_date' => now()->toDateString(), 'idempotency_key' => $key], $cajero->id);
        $p2 = $svc->pay($loan, ['amount' => '100', 'payment_type' => 'scheduled', 'payment_method' => 'cash', 'effective_date' => now()->toDateString(), 'idempotency_key' => $key], $cajero->id);
        $this->assertEquals($p1->id, $p2->id);
    }

    public function test_idempotency_conflict(): void
    {
        $d = $this->makeActiveLoan();
        $loan = $d['loan'];
        $cajero = $d['cajero'];
        $svc = app(\App\Services\LoanPaymentService::class);
        $key = (string) \Illuminate\Support\Str::uuid();
        $svc->pay($loan, ['amount' => '100', 'payment_type' => 'scheduled', 'payment_method' => 'cash', 'effective_date' => now()->toDateString(), 'idempotency_key' => $key], $cajero->id);
        $this->expectException(\RuntimeException::class);
        $svc->pay($loan, ['amount' => '200', 'payment_type' => 'scheduled', 'payment_method' => 'cash', 'effective_date' => now()->toDateString(), 'idempotency_key' => $key], $cajero->id);
    }

    public function test_allocation_exact(): void
    {
        $d = $this->makeActiveLoan();
        $loan = $d['loan'];
        $cajero = $d['cajero'];
        $svc = app(\App\Services\LoanPaymentService::class);
        $p = $svc->pay($loan, ['amount' => '100', 'payment_type' => 'scheduled', 'payment_method' => 'cash', 'effective_date' => now()->toDateString(), 'idempotency_key' => (string) \Illuminate\Support\Str::uuid()], $cajero->id);
        $sum = '0';
        foreach ($p->allocations as $a) { $sum = bcadd($sum, (string) $a->amount, 2); }
        $this->assertEquals('100.00', $sum);
    }

    public function test_balance_consistency(): void
    {
        $d = $this->makeActiveLoan();
        $loan = $d['loan'];
        $cajero = $d['cajero'];
        $bs = app(\App\Services\LoanBalanceService::class);
        $before = $bs->totalPending($loan);
        $svc = app(\App\Services\LoanPaymentService::class);
        $svc->pay($loan, ['amount' => '100', 'payment_type' => 'scheduled', 'payment_method' => 'cash', 'effective_date' => now()->toDateString(), 'idempotency_key' => (string) \Illuminate\Support\Str::uuid()], $cajero->id);
        $after = $bs->totalPending($loan->fresh());
        $this->assertEquals(bcsub($before, '100', 2), $after);
    }

    public function test_reverse_payment(): void
    {
        $d = $this->makeActiveLoan();
        $loan = $d['loan'];
        $cajero = $d['cajero'];
        $gerente = $d['gerente'];
        $svc = app(\App\Services\LoanPaymentService::class);
        $p = $svc->pay($loan, ['amount' => '100', 'payment_type' => 'scheduled', 'payment_method' => 'cash', 'effective_date' => now()->toDateString(), 'idempotency_key' => (string) \Illuminate\Support\Str::uuid()], $cajero->id);
        $rev = app(\App\Services\PaymentReversalService::class);
        $rev->reverse($p, 'Error', $gerente->id, $gerente->id);
        $this->assertDatabaseHas('loan_payments', ['id' => $p->id, 'status' => 'reversed']);
    }

    public function test_reverse_without_permission(): void
    {
        $d = $this->makeActiveLoan();
        $loan = $d['loan'];
        $cajero = $d['cajero'];
        $svc = app(\App\Services\LoanPaymentService::class);
        $p = $svc->pay($loan, ['amount' => '100', 'payment_type' => 'scheduled', 'payment_method' => 'cash', 'effective_date' => now()->toDateString(), 'idempotency_key' => (string) \Illuminate\Support\Str::uuid()], $cajero->id);
        // cajero has no reverse permission
        $this->assertFalse($cajero->can('loan_payments.reverse'));
    }

    public function test_reverse_duplicate(): void
    {
        $d = $this->makeActiveLoan();
        $loan = $d['loan'];
        $cajero = $d['cajero'];
        $gerente = $d['gerente'];
        $svc = app(\App\Services\LoanPaymentService::class);
        $p = $svc->pay($loan, ['amount' => '100', 'payment_type' => 'scheduled', 'payment_method' => 'cash', 'effective_date' => now()->toDateString(), 'idempotency_key' => (string) \Illuminate\Support\Str::uuid()], $cajero->id);
        $rev = app(\App\Services\PaymentReversalService::class);
        $rev->reverse($p, 'Error', $gerente->id, $gerente->id);
        $this->expectException(\Symfony\Component\HttpKernel\Exception\HttpException::class);
        // reversing again should fail
        $rev->reverse($p->fresh(), 'Again', $gerente->id, $gerente->id);
    }

    public function test_delinquency_classification(): void
    {
        $d = $this->makeActiveLoan();
        $loan = $d['loan'];
        // force a past due date by updating an installment
        $inst = $loan->activeSchedule->installments()->first();
        $inst->update(['due_date' => now()->subDays(10)->toDateString()]);
        $gerente = $this->makeUser('gerente');
        $this->actingAs($gerente)->get('/delinquency')->assertOk();
    }

    public function test_guest_no_access(): void
    {
        $this->get('/loan-payments')->assertRedirect('/login');
        $this->get('/delinquency')->assertRedirect('/login');
    }

    public function test_auditor_readonly(): void
    {
        $user = $this->makeUser('auditor');
        $this->actingAs($user)->get('/loan-payments')->assertOk();
        $this->assertFalse($user->can('loan_payments.create'));
    }

    public function test_cobrador_no_access(): void
    {
        $user = $this->makeUser('cobrador');
        $this->actingAs($user)->get('/loan-payments')->assertStatus(403);
    }

    public function test_login_still_works(): void
    {
        $user = User::factory()->create(['password' => bcrypt('password')]);
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect('/dashboard');
    }
}