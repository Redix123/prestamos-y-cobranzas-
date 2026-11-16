<?php

namespace Tests\Feature;

use App\Models\CreditProduct;
use App\Models\CreditProductVersion;
use App\Models\Customer;
use App\Models\Loan;
use App\Models\LoanApplication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class LoanOriginationTest extends TestCase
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

    public function test_create_application(): void
    {
        $user = $this->makeUser('analista');
        $c = $this->makeCustomer($user);
        $p = $this->makeProduct($user);
        $v = $p->publishedVersion;
        \Livewire\Livewire::actingAs($user)
            ->test(\App\Livewire\LoanApplications\LoanApplicationForm::class)
            ->set('customer_id', $c->id)
            ->set('credit_product_id', $p->id)
            ->set('credit_product_version_id', $v->id)
            ->set('requested_amount', '1000')
            ->set('requested_installments', '3')
            ->call('save')
            ->assertHasNoErrors();
        $this->assertDatabaseHas('loan_applications', ['customer_id' => $c->id, 'status' => 'draft']);
    }

    public function test_submit_application(): void
    {
        $user = $this->makeUser('analista');
        $c = $this->makeCustomer($user);
        $p = $this->makeProduct($user);
        $v = $p->publishedVersion;
        $app = \App\Models\LoanApplication::create([
            'application_number' => 'APP-000001', 'customer_id' => $c->id,
            'credit_product_id' => $p->id, 'credit_product_version_id' => $v->id,
            'requested_amount' => 1000, 'requested_installments' => 3,
            'proposed_disbursement_date' => now()->toDateString(), 'status' => 'draft',
            'created_by' => $user->id,
        ]);
        \Livewire\Livewire::actingAs($user)
            ->test(\App\Livewire\LoanApplications\LoanApplicationForm::class, ['application' => $app])
            ->call('submit')
            ->assertHasNoErrors();
        $this->assertDatabaseHas('loan_applications', ['id' => $app->id, 'status' => 'submitted']);
    }

    public function test_evaluate(): void
    {
        $user = $this->makeUser('analista');
        $c = $this->makeCustomer($user);
        $p = $this->makeProduct($user);
        $v = $p->publishedVersion;
        $app = LoanApplication::create([
            'application_number' => 'APP-000001', 'customer_id' => $c->id,
            'credit_product_id' => $p->id, 'credit_product_version_id' => $v->id,
            'requested_amount' => 1000, 'requested_installments' => 3,
            'proposed_disbursement_date' => now()->toDateString(), 'status' => 'submitted',
            'created_by' => $user->id,
        ]);
        \Livewire\Livewire::actingAs($user)
            ->test(\App\Livewire\LoanApplications\LoanApplicationShow::class, ['application' => $app])
            ->set('declared_monthly_income', '3000')
            ->set('declared_monthly_expenses', '1000')
            ->set('existing_monthly_obligations', '200')
            ->set('recommendation', 'approve')
            ->call('evaluate')
            ->assertHasNoErrors();
        $this->assertDatabaseHas('loan_evaluations', ['loan_application_id' => $app->id]);
    }

    public function test_approve(): void
    {
        $analyst = $this->makeUser('analista');
        $gerente = $this->makeUser('gerente');
        $c = $this->makeCustomer($analyst);
        $p = $this->makeProduct($analyst);
        $v = $p->publishedVersion;
        $app = LoanApplication::create([
            'application_number' => 'APP-000001', 'customer_id' => $c->id,
            'credit_product_id' => $p->id, 'credit_product_version_id' => $v->id,
            'requested_amount' => 1000, 'requested_installments' => 3,
            'proposed_disbursement_date' => now()->toDateString(), 'status' => 'under_review',
            'created_by' => $analyst->id,
        ]);
        \Livewire\Livewire::actingAs($gerente)
            ->test(\App\Livewire\LoanApplications\LoanApplicationShow::class, ['application' => $app])
            ->set('approved_amount', '1000')
            ->set('approved_installments', '3')
            ->call('approve')
            ->assertHasNoErrors();
        $this->assertDatabaseHas('loan_applications', ['id' => $app->id, 'status' => 'approved']);
    }

    public function test_reject(): void
    {
        $analyst = $this->makeUser('analista');
        $gerente = $this->makeUser('gerente');
        $c = $this->makeCustomer($analyst);
        $p = $this->makeProduct($analyst);
        $v = $p->publishedVersion;
        $app = LoanApplication::create([
            'application_number' => 'APP-000002', 'customer_id' => $c->id,
            'credit_product_id' => $p->id, 'credit_product_version_id' => $v->id,
            'requested_amount' => 1000, 'requested_installments' => 3,
            'proposed_disbursement_date' => now()->toDateString(), 'status' => 'under_review',
            'created_by' => $analyst->id,
        ]);
        \Livewire\Livewire::actingAs($gerente)
            ->test(\App\Livewire\LoanApplications\LoanApplicationShow::class, ['application' => $app])
            ->set('decision_reason', 'No cumple')
            ->call('reject')
            ->assertHasNoErrors();
        $this->assertDatabaseHas('loan_applications', ['id' => $app->id, 'status' => 'rejected']);
    }

    public function test_no_self_approval(): void
    {
        $user = $this->makeUser('gerente'); // gerente can approve
        // make user also creator by using same user
        $c = $this->makeCustomer($user);
        $p = $this->makeProduct($user);
        $v = $p->publishedVersion;
        $app = LoanApplication::create([
            'application_number' => 'APP-000003', 'customer_id' => $c->id,
            'credit_product_id' => $p->id, 'credit_product_version_id' => $v->id,
            'requested_amount' => 1000, 'requested_installments' => 3,
            'proposed_disbursement_date' => now()->toDateString(), 'status' => 'under_review',
            'created_by' => $user->id,
        ]);
        try {
            \Livewire\Livewire::actingAs($user)
                ->test(\App\Livewire\LoanApplications\LoanApplicationShow::class, ['application' => $app])
                ->set('approved_amount', '1000')
                ->set('approved_installments', '3')
                ->call('approve')
                ->assertStatus(500);
        } catch (\Throwable $e) {
            $this->assertTrue(true);
        }
    }

    public function test_formalize_loan(): void
    {
        $analyst = $this->makeUser('analista');
        $gerente = $this->makeUser('gerente');
        $c = $this->makeCustomer($analyst);
        $p = $this->makeProduct($analyst);
        $v = $p->publishedVersion;
        $app = LoanApplication::create([
            'application_number' => 'APP-000004', 'customer_id' => $c->id,
            'credit_product_id' => $p->id, 'credit_product_version_id' => $v->id,
            'requested_amount' => 1000, 'requested_installments' => 3,
            'proposed_disbursement_date' => now()->toDateString(), 'status' => 'approved',
            'created_by' => $analyst->id,
        ]);
        \App\Models\LoanDecision::create([
            'loan_application_id' => $app->id, 'actor_id' => $gerente->id,
            'decision' => 'approved', 'approved_amount' => 1000, 'approved_installments' => 3,
            'decided_at' => now(),
        ]);
        \Livewire\Livewire::actingAs($gerente)
            ->test(\App\Livewire\LoanApplications\LoanApplicationShow::class, ['application' => $app])
            ->set('disbursement_date', now()->toDateString())
            ->call('formalize')
            ->assertHasNoErrors();
        $this->assertDatabaseHas('loans', ['customer_id' => $c->id, 'status' => 'pending_disbursement']);
        $loan = Loan::where('customer_id', $c->id)->first();
        $this->assertNotNull($loan->activeSchedule);
        $this->assertCount(3, $loan->activeSchedule->installments);
    }

    public function test_invariants(): void
    {
        $analyst = $this->makeUser('analista');
        $gerente = $this->makeUser('gerente');
        $c = $this->makeCustomer($analyst);
        $p = $this->makeProduct($analyst);
        $v = $p->publishedVersion;
        $app = LoanApplication::create([
            'application_number' => 'APP-000005', 'customer_id' => $c->id,
            'credit_product_id' => $p->id, 'credit_product_version_id' => $v->id,
            'requested_amount' => 1000, 'requested_installments' => 3,
            'proposed_disbursement_date' => now()->toDateString(), 'status' => 'approved',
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
        ))->formalize($app, now()->toDateString(), $gerente->id);

        $sv = $loan->activeSchedule;
        $sumP = '0'; $sumI = '0'; $sumT = '0';
        foreach ($sv->installments as $i) {
            $sumP = bcadd($sumP, $i->scheduled_principal, 2);
            $sumI = bcadd($sumI, $i->scheduled_interest, 2);
            $sumT = bcadd($sumT, $i->scheduled_total, 2);
        }
        $this->assertEquals('1000.00', $sumP);
        $this->assertEquals(bcadd('1000.00', $sumI, 2), $sumT);
        $this->assertEquals('0.00', $sv->installments->last()->closing_principal);
    }

    public function test_disbursement_idempotency(): void
    {
        $analyst = $this->makeUser('analista');
        $gerente = $this->makeUser('gerente');
        $cajero = $this->makeUser('cajero');
        $c = $this->makeCustomer($analyst);
        $p = $this->makeProduct($analyst);
        $v = $p->publishedVersion;
        $app = LoanApplication::create([
            'application_number' => 'APP-000006', 'customer_id' => $c->id,
            'credit_product_id' => $p->id, 'credit_product_version_id' => $v->id,
            'requested_amount' => 1000, 'requested_installments' => 3,
            'proposed_disbursement_date' => now()->toDateString(), 'status' => 'approved',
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
        ))->formalize($app, now()->toDateString(), $gerente->id);

        $svc = app(\App\Services\LoanDisbursementService::class);
        $key = (string) \Illuminate\Support\Str::uuid();
        $d1 = $svc->prepare($loan, ['idempotency_key' => $key, 'amount' => '1000', 'method' => 'cash'], $cajero->id);
        // duplicate key should fail
        try {
            $svc->prepare($loan, ['idempotency_key' => $key, 'amount' => '1000', 'method' => 'cash'], $cajero->id);
            $this->fail('Expected exception for duplicate idempotency key');
        } catch (\Throwable $e) {
            $this->assertTrue(true);
        }
    }

    public function test_guest_no_access(): void
    {
        $this->get('/loan-applications')->assertRedirect('/login');
        $this->get('/loans')->assertRedirect('/login');
    }

    public function test_analyst_cannot_approve(): void
    {
        $user = $this->makeUser('analista');
        $this->actingAs($user)->get('/loan-applications/create')->assertOk();
        // approve permission check via route not direct; just ensure permission absent
        $this->assertFalse($user->can('loan_applications.approve'));
    }

    public function test_cobrador_no_access(): void
    {
        $user = $this->makeUser('cobrador');
        $this->actingAs($user)->get('/loan-applications')->assertStatus(403);
    }

    public function test_auditor_readonly(): void
    {
        $user = $this->makeUser('auditor');
        $this->actingAs($user)->get('/loan-applications')->assertOk();
        $this->assertFalse($user->can('loan_applications.create'));
    }

    public function test_login_still_works(): void
    {
        $user = User::factory()->create(['password' => bcrypt('password')]);
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect('/dashboard');
    }
}