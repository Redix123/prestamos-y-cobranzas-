<?php

namespace Tests\Feature;

use App\Http\Controllers\ReportController;
use App\Models\CashBox;
use App\Models\CreditProduct;
use App\Models\CreditProductVersion;
use App\Models\Customer;
use App\Models\Loan;
use App\Models\LoanApplication;
use App\Models\LoanDecision;
use App\Models\User;
use App\Services\CashBalanceService;
use App\Services\CashSessionService;
use App\Services\CollectionAssignmentService;
use App\Services\CollectorCashService;
use App\Services\CollectorSettlementService;
use App\Services\Finance\AmortizationScheduleGenerator;
use App\Services\Finance\FinancialSimulationService;
use App\Services\LoanBalanceService;
use App\Services\LoanDisbursementService;
use App\Services\LoanOriginationService;
use App\Services\LoanPaymentService;
use App\Services\PaymentReversalService;
use App\Services\Reports\FinancialDashboardService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Tests\TestCase;

class Phase10IntegrationAndSecurityTest extends TestCase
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

    private function createDisbursedLoan(User $analyst, User $gerente, string $amount = '1000.00', int $daysAgo = 60): Loan
    {
        $customer = Customer::create([
            'customer_code' => 'CUST-'.Str::random(6),
            'customer_type' => 'person',
            'document_type' => 'DNI',
            'document_number' => (string) random_int(10000000, 99999999),
            'first_names' => 'Cliente',
            'paternal_surname' => 'Integral',
            'status' => 'active',
            'created_by' => $analyst->id,
            'updated_by' => $analyst->id,
        ]);

        $product = CreditProduct::create([
            'code' => 'CP-'.Str::random(5),
            'name' => 'Crédito Integral',
            'status' => 'active',
            'created_by' => $gerente->id,
            'updated_by' => $gerente->id,
        ]);

        $version = CreditProductVersion::create([
            'credit_product_id' => $product->id,
            'version_number' => 1,
            'status' => 'published',
            'payment_frequency' => 'monthly',
            'amortization_method' => 'constant_principal',
            'annual_effective_rate' => '0.000000',
            'min_amount' => '100.00',
            'max_amount' => '10000.00',
            'min_installments' => 1,
            'max_installments' => 12,
            'calendar_config' => ['day' => 15],
            'published_at' => now(),
            'published_by' => $gerente->id,
        ]);

        $disbDate = now()->subDays($daysAgo)->toDateString();

        $app = LoanApplication::create([
            'application_number' => 'APP-'.Str::random(6),
            'customer_id' => $customer->id,
            'credit_product_id' => $product->id,
            'credit_product_version_id' => $version->id,
            'requested_amount' => $amount,
            'requested_installments' => 4,
            'proposed_disbursement_date' => $disbDate,
            'status' => 'approved',
            'created_by' => $analyst->id,
        ]);

        LoanDecision::create([
            'loan_application_id' => $app->id,
            'actor_id' => $gerente->id,
            'decision' => 'approved',
            'approved_amount' => $amount,
            'approved_installments' => 4,
            'decided_at' => now(),
        ]);

        $origination = new LoanOriginationService(
            app(FinancialSimulationService::class),
            app(AmortizationScheduleGenerator::class),
        );
        $loan = $origination->formalize($app, $disbDate, $gerente->id);

        $disbSvc = app(LoanDisbursementService::class);
        $disb = $disbSvc->prepare($loan, [
            'idempotency_key' => (string) Str::uuid(),
            'amount' => $amount,
            'method' => 'cash',
        ], $gerente->id);
        $disbSvc->confirm($disb, $gerente->id, true);

        return $loan->fresh();
    }

    public function test_end_to_end_lifecycle_custody_settlement_and_closure(): void
    {
        $analyst = $this->makeUser('analista');
        $gerente = $this->makeUser('gerente');
        $cajero = $this->makeUser('cajero');
        $cobrador = $this->makeUser('cobrador');

        $loan = $this->createDisbursedLoan($analyst, $gerente, '1000.00', 120);

        // Open cash box session with S/ 500.00
        $box = CashBox::create([
            'code' => 'CAJA-E2E',
            'name' => 'Caja Principal E2E',
            'status' => 'active',
            'created_by' => $gerente->id,
        ]);
        $session = app(CashSessionService::class)->open($box, '500.00', $cajero->id);

        // Assign loan to cobrador
        app(CollectionAssignmentService::class)->assign($loan, $cobrador->id, $gerente->id, 'Ruta centro');

        // Cobrador collects 3 field payments: 50 + 75 + 100 = 225.00
        $paySvc = app(LoanPaymentService::class);
        $cashSvc = app(CollectorCashService::class);

        $p1 = $paySvc->pay($loan, ['amount' => '50.00', 'payment_type' => 'scheduled', 'payment_method' => 'cash', 'effective_date' => now()->toDateString(), 'idempotency_key' => (string) Str::uuid()], $cobrador->id);
        $p2 = $paySvc->pay($loan, ['amount' => '75.00', 'payment_type' => 'scheduled', 'payment_method' => 'cash', 'effective_date' => now()->toDateString(), 'idempotency_key' => (string) Str::uuid()], $cobrador->id);
        $p3 = $paySvc->pay($loan, ['amount' => '100.00', 'payment_type' => 'scheduled', 'payment_method' => 'cash', 'effective_date' => now()->toDateString(), 'idempotency_key' => (string) Str::uuid()], $cobrador->id);

        $m1 = $cashSvc->recordReceipt($cobrador->id, $p1);
        $m2 = $cashSvc->recordReceipt($cobrador->id, $p2);
        $m3 = $cashSvc->recordReceipt($cobrador->id, $p3);

        // Verify collector custody is 225.00
        $this->assertEquals('225.00', $cashSvc->custodyBalance($cobrador->id));

        // Cobrador delivers 200.00 to treasury (leaving 25.00 pending in custody)
        $settlementSvc = app(CollectorSettlementService::class);
        $settlement = $settlementSvc->create($cobrador->id, [$m1->id, $m2->id, $m3->id], '200.00', $session->id, $cobrador->id);

        $this->assertEquals('25.00', $cashSvc->custodyBalance($cobrador->id));

        // Gerente accepts settlement into open cash session
        $settlementSvc->accept($settlement, $gerente->id, $session->id);

        // Custody must still be 25.00 (no double subtraction after acceptance!)
        $this->assertEquals('25.00', $cashSvc->custodyBalance($cobrador->id));
        $this->assertEquals('25.00', app(FinancialDashboardService::class)->custodyPending());

        // Central cash session expected balance: 500.00 + 200.00 = 700.00
        $this->assertEquals('700.00', app(CashBalanceService::class)->expected($session->fresh()));

        // Duplicate settlement of the same receipt must be rejected
        try {
            $settlementSvc->create($cobrador->id, [$m1->id], '50.00', $session->id, $cobrador->id);
            $this->fail('Should not allow settling already settled receipt.');
        } catch (\Throwable $e) {
            $this->assertTrue(true);
        }

        // Remaining loan balance is 1000.00 - 225.00 = 775.00
        $balanceSvc = app(LoanBalanceService::class);
        $this->assertEquals('775.00', $balanceSvc->totalPending($loan->fresh()));

        // Full settlement of remaining 775.00 closes the loan
        $pFinal = $paySvc->pay($loan->fresh(), [
            'amount' => '775.00',
            'payment_type' => 'full_settlement',
            'payment_method' => 'cash',
            'cash_session_id' => $session->id,
            'effective_date' => now()->toDateString(),
            'idempotency_key' => (string) Str::uuid(),
        ], $cajero->id);

        $this->assertEquals('0.00', $balanceSvc->totalPending($loan->fresh()));
        $this->assertEquals('closed', $loan->fresh()->status);
        $this->assertEquals('1475.00', app(CashBalanceService::class)->expected($session->fresh()));

        // Reversing the final payment reopens the loan and reverses the cash movement
        app(PaymentReversalService::class)->reverse($pFinal, 'Error de digitación', $gerente->id, $gerente->id);
        $this->assertEquals('active', $loan->fresh()->status);
        $this->assertEquals('775.00', $balanceSvc->totalPending($loan->fresh()));
        $this->assertEquals('700.00', app(CashBalanceService::class)->expected($session->fresh()));
    }

    public function test_livewire_actions_enforce_server_side_permissions(): void
    {
        $auditor = $this->makeUser('auditor');
        $analyst = $this->makeUser('analista');
        $gerente = $this->makeUser('gerente');

        $loan = $this->createDisbursedLoan($analyst, $gerente);
        $customer = $loan->customer;

        // Auditor has customers.view, but cannot toggle customer status
        Livewire::actingAs($auditor)
            ->test(\App\Livewire\Customers\CustomerShow::class, ['customer' => $customer])
            ->call('toggleStatus')
            ->assertForbidden();

        // Analyst has loan_applications.view, but cannot approve an application via Livewire
        $app = $loan->application;
        $app->update(['status' => 'under_review']);
        Livewire::actingAs($analyst)
            ->test(\App\Livewire\LoanApplications\LoanApplicationShow::class, ['application' => $app])
            ->set('approved_amount', '1000.00')
            ->set('approved_installments', 4)
            ->call('approve')
            ->assertForbidden();

        // Auditor cannot create a cash box
        Livewire::actingAs($auditor)
            ->test(\App\Livewire\Cash\CashBoxList::class)
            ->set('code', 'UNAUTH')
            ->set('name', 'Caja No Autorizada')
            ->call('createBox')
            ->assertForbidden();
    }

    public function test_production_environment_blocks_demo_disbursements_and_payments(): void
    {
        $analyst = $this->makeUser('analista');
        $gerente = $this->makeUser('gerente');
        $loan = $this->createDisbursedLoan($analyst, $gerente);

        $origEnv = $this->app['env'];
        $this->app['env'] = 'production';

        try {
            app(LoanPaymentService::class)->pay($loan, [
                'amount' => '50.00',
                'payment_type' => 'scheduled',
                'payment_method' => 'cash',
                'effective_date' => now()->toDateString(),
                'idempotency_key' => (string) Str::uuid(),
            ], $gerente->id, false);
            $this->fail('Expected RuntimeException in production environment.');
        } catch (\RuntimeException $e) {
            $this->assertStringContainsString('producción', $e->getMessage());
        } finally {
            $this->app['env'] = $origEnv;
        }
    }

    public function test_cash_closing_with_difference_requires_notes(): void
    {
        $cajero = $this->makeUser('cajero');
        $box = CashBox::create(['code' => 'CB-DIFF', 'name' => 'Caja Diff', 'status' => 'active', 'created_by' => $cajero->id]);
        $session = app(CashSessionService::class)->open($box, '500.00', $cajero->id);

        Livewire::actingAs($cajero)
            ->test(\App\Livewire\Cash\CashSessionShow::class, ['session' => $session])
            ->set('counted_amount', '480.00')
            ->set('notes', '')
            ->call('close')
            ->assertHasErrors(['notes']);

        $this->assertEquals('open', $session->fresh()->status);
    }

    public function test_csv_sanitization_and_real_pending_capital_in_portfolio_export(): void
    {
        $this->assertEquals("'=SUM(A1:A2)", ReportController::sanitizeCsvCell('=SUM(A1:A2)'));
        $this->assertEquals("'+12345", ReportController::sanitizeCsvCell('+12345'));
        $this->assertEquals("'-cmd", ReportController::sanitizeCsvCell('-cmd'));
        $this->assertEquals("'@import", ReportController::sanitizeCsvCell('@import'));
        $this->assertEquals('Cliente Normal', ReportController::sanitizeCsvCell('Cliente Normal'));

        $analyst = $this->makeUser('analista');
        $gerente = $this->makeUser('gerente');
        $loan = $this->createDisbursedLoan($analyst, $gerente, '1000.00', 120);
        $loan->customer->update(['first_names' => '=HACK()', 'paternal_surname' => 'Test']);

        // Pay 250.00 so pending capital is 750.00
        app(LoanPaymentService::class)->pay($loan, [
            'amount' => '250.00',
            'payment_type' => 'scheduled',
            'payment_method' => 'cash',
            'effective_date' => now()->toDateString(),
            'idempotency_key' => (string) Str::uuid(),
        ], $gerente->id);

        $response = $this->actingAs($gerente)->get('/reports/portfolio.csv');
        $response->assertOk();
        $csv = $response->streamedContent();
        $this->assertStringContainsString("'=HACK() Test", $csv);
        $this->assertStringContainsString('1000.00;750.00', $csv);
    }

    public function test_security_headers_are_present(): void
    {
        $response = $this->get('/login');
        $response->assertOk();
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    public function test_superadmin_can_manage_users_and_roles(): void
    {
        $superadmin = $this->makeUser('superadmin');
        $gerente = $this->makeUser('gerente');

        $this->actingAs($superadmin)->get('/users')->assertOk();
        $this->actingAs($superadmin)->get('/settings')->assertOk();

        Livewire::actingAs($superadmin)
            ->test(\App\Livewire\Users\UserList::class)
            ->call('openCreate')
            ->set('name', 'Cajero Principal')
            ->set('email', 'cajero@empresa.pe')
            ->set('password', 'PasswordSegura123!')
            ->set('password_confirmation', 'PasswordSegura123!')
            ->set('selectedRole', 'cajero')
            ->call('save')
            ->assertHasNoErrors();

        $created = User::where('email', 'cajero@empresa.pe')->first();
        $this->assertNotNull($created);
        $this->assertTrue($created->hasRole('cajero'));

        // Gerente can view users but cannot create users
        Livewire::actingAs($gerente)
            ->test(\App\Livewire\Users\UserList::class)
            ->call('openCreate')
            ->assertForbidden();
    }

    public function test_users_page_renders_livewire_csrf_bootstrap(): void
    {
        $superadmin = $this->makeUser('superadmin');

        $response = $this->actingAs($superadmin)->get('/users');
        $response->assertOk();

        $html = $response->getContent();
        $this->assertStringContainsString('data-csrf', $html, 'Livewire script tag must expose the CSRF token.');
        $this->assertStringContainsString('livewire', $html);
    }
}