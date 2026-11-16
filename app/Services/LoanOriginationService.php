<?php

namespace App\Services;

use App\Models\CreditProductVersion;
use App\Models\Loan;
use App\Models\LoanApplication;
use App\Models\LoanScheduleVersion;
use App\Services\Finance\AmortizationScheduleGenerator;
use App\Services\Finance\FinancialSimulationService;
use Illuminate\Support\Facades\DB;

class LoanOriginationService
{
    public function __construct(
        private FinancialSimulationService $sim,
        private AmortizationScheduleGenerator $gen,
    ) {}

    public function formalize(LoanApplication $app, string $disbursementDate, int $actorId): Loan
    {
        abort_if($app->status !== 'approved', 422, 'La solicitud no está aprobada.');
        abort_if($app->loan()->exists(), 422, 'Ya existe un crédito para esta solicitud.');

        $decision = $app->latestDecision;
        abort_if(!$decision || $decision->decision !== 'approved', 422, 'No hay aprobación válida.');

        $version = $app->version;
        $amount = (string) $decision->approved_amount;
        $installments = (int) $decision->approved_installments;

        return DB::transaction(function () use ($app, $version, $amount, $installments, $disbursementDate, $actorId) {
            $appLocked = LoanApplication::lockForUpdate()->find($app->id);
            abort_if($appLocked->loan()->exists(), 422, 'Crédito ya formalizado.');

            $loanNumber = $this->generateLoanNumber();
            $loan = Loan::create([
                'loan_number' => $loanNumber,
                'loan_application_id' => $app->id,
                'customer_id' => $app->customer_id,
                'credit_product_version_id' => $version->id,
                'principal_amount' => $amount,
                'annual_effective_rate' => $version->annual_effective_rate,
                'frequency' => $version->payment_frequency,
                'amortization_method' => $version->amortization_method,
                'calendar_config' => $version->calendar_config,
                'status' => 'pending_disbursement',
                'maturity_date' => null,
            ]);

            $result = $this->gen->generate(
                $version->amortization_method,
                (string) $version->annual_effective_rate,
                $amount,
                $installments,
                \Carbon\Carbon::parse($disbursementDate),
                $version->calendar_config ?? [],
                $version->payment_frequency,
            );

            $sv = LoanScheduleVersion::create([
                'loan_id' => $loan->id,
                'version_number' => 1,
                'calculation_snapshot' => $result,
                'total_principal' => $result['summary']['total_principal'],
                'total_interest' => $result['summary']['total_interest'],
                'total_scheduled' => $result['summary']['total_payment'],
                'status' => 'active',
                'generated_at' => now(),
            ]);

            foreach ($result['rows'] as $row) {
                $sv->installments()->create([
                    'installment_number' => $row['number'],
                    'due_date' => $row['date'],
                    'days_in_period' => $row['days'],
                    'opening_principal' => $row['opening_balance'],
                    'scheduled_principal' => $row['principal'],
                    'scheduled_interest' => $row['interest'],
                    'scheduled_total' => $row['payment'],
                    'closing_principal' => $row['closing_balance'],
                ]);
            }

            $loan->update(['maturity_date' => $result['summary']['last_date']]);

            \App\Models\LoanEvent::create([
                'loan_id' => $loan->id,
                'actor_id' => $actorId,
                'event_type' => 'loan_formalized',
                'metadata' => ['application' => $app->application_number],
                'created_at' => now(),
            ]);

            return $loan->fresh();
        });
    }

    public function recalculate(Loan $loan, string $realDate, int $actorId): LoanScheduleVersion
    {
        abort_if($loan->status !== 'pending_disbursement', 422, 'Solo se puede recalcular antes del desembolso.');
        $version = $loan->version;
        $amount = (string) $loan->principal_amount;
        $installments = $loan->activeSchedule?->installments()->count() ?? 0;
        if ($installments === 0) {
            $installments = (int) ($loan->application?->latestDecision?->approved_installments ?? 1);
        }

        return DB::transaction(function () use ($loan, $version, $amount, $installments, $realDate, $actorId) {
            // supersede active
            LoanScheduleVersion::where('loan_id', $loan->id)->where('status', 'active')->update(['status' => 'superseded']);
            $next = (int) LoanScheduleVersion::where('loan_id', $loan->id)->max('version_number') + 1;

            $result = $this->gen->generate(
                $loan->amortization_method,
                (string) $loan->annual_effective_rate,
                $amount,
                $installments,
                \Carbon\Carbon::parse($realDate),
                $loan->calendar_config ?? [],
                $loan->frequency,
            );

            $sv = LoanScheduleVersion::create([
                'loan_id' => $loan->id,
                'version_number' => $next,
                'calculation_snapshot' => $result,
                'total_principal' => $result['summary']['total_principal'],
                'total_interest' => $result['summary']['total_interest'],
                'total_scheduled' => $result['summary']['total_payment'],
                'status' => 'active',
                'generated_at' => now(),
            ]);
            foreach ($result['rows'] as $row) {
                $sv->installments()->create([
                    'installment_number' => $row['number'],
                    'due_date' => $row['date'],
                    'days_in_period' => $row['days'],
                    'opening_principal' => $row['opening_balance'],
                    'scheduled_principal' => $row['principal'],
                    'scheduled_interest' => $row['interest'],
                    'scheduled_total' => $row['payment'],
                    'closing_principal' => $row['closing_balance'],
                ]);
            }
            $loan->update(['maturity_date' => $result['summary']['last_date']]);

            \App\Models\LoanEvent::create([
                'loan_id' => $loan->id,
                'actor_id' => $actorId,
                'event_type' => 'schedule_regenerated',
                'metadata' => ['date' => $realDate],
                'created_at' => now(),
            ]);

            return $sv;
        });
    }

    private function generateLoanNumber(): string
    {
        $last = Loan::orderByDesc('id')->value('loan_number');
        $num = 0;
        if ($last && preg_match('/LOAN-(\d+)/', $last, $m)) {
            $num = (int) $m[1];
        }
        return 'LOAN-'.str_pad((string) ($num + 1), 6, '0', STR_PAD_LEFT);
    }
}