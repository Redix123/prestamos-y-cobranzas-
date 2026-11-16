<?php

namespace App\Services\Reports;

use App\Models\Loan;
use App\Models\LoanPayment;
use App\Models\LoanPaymentAllocation;
use Carbon\Carbon;

class FinancialDashboardService
{
    public function capitalDisbursed(?Carbon $from = null, ?Carbon $to = null): string
    {
        $q = Loan::where('status', '!=', 'pending_disbursement');
        if ($from) $q->where('disbursed_at', '>=', $from);
        if ($to) $q->where('disbursed_at', '<', $to);
        $total = '0.00';
        foreach ($q->get() as $l) {
            $total = bcadd($total, (string) $l->principal_amount, 2);
        }
        return $total;
    }

    public function capitalPending(): string
    {
        $total = '0.00';
        foreach (Loan::where('status', 'active')->get() as $loan) {
            $paid = '0.00';
            foreach ($loan->payments()->where('status', 'posted')->with('allocations')->get() as $p) {
                foreach ($p->allocations as $a) {
                    if ($a->allocation_type === 'principal') $paid = bcadd($paid, (string) $a->amount, 2);
                }
            }
            $pending = bcsub((string) $loan->principal_amount, $paid, 2);
            if (bccomp($pending, '0', 2) < 0) $pending = '0.00';
            $total = bcadd($total, $pending, 2);
        }
        return $total;
    }

    public function capitalOverdue(): string
    {
        $total = '0.00';
        $today = now()->toDateString();
        foreach (Loan::where('status', 'active')->with('activeSchedule.installments')->get() as $loan) {
            $paid = [];
            foreach ($loan->payments()->where('status', 'posted')->with('allocations')->get() as $p) {
                foreach ($p->allocations as $a) {
                    if (!$a->loan_installment_id) continue;
                    if ($a->allocation_type === 'principal') {
                        $paid[$a->loan_installment_id] = bcadd(($paid[$a->loan_installment_id] ?? '0'), (string) $a->amount, 2);
                    }
                }
            }
            foreach ($loan->activeSchedule?->installments ?? [] as $inst) {
                if ($inst->due_date < $today) {
                    $paidP = $paid[$inst->id] ?? '0';
                    $rem = bcsub((string) $inst->scheduled_principal, $paidP, 2);
                    if (bccomp($rem, '0', 2) > 0) {
                        $total = bcadd($total, $rem, 2);
                    }
                }
            }
        }
        return $total;
    }

    public function interestCollected(?Carbon $from = null, ?Carbon $to = null): string
    {
        $q = LoanPaymentAllocation::where('allocation_type', 'compensatory_interest')
            ->whereHas('payment', fn ($q2) => $q2->where('status', 'posted'));
        if ($from) $q->whereHas('payment', fn ($q2) => $q2->where('recorded_at', '>=', $from));
        if ($to) $q->whereHas('payment', fn ($q2) => $q2->where('recorded_at', '<', $to));
        $total = '0.00';
        foreach ($q->get() as $a) {
            $total = bcadd($total, (string) $a->amount, 2);
        }
        return $total;
    }

    public function collections(?Carbon $from = null, ?Carbon $to = null): string
    {
        $q = LoanPayment::where('status', 'posted');
        if ($from) $q->where('recorded_at', '>=', $from);
        if ($to) $q->where('recorded_at', '<', $to);
        $total = '0.00';
        foreach ($q->get() as $p) {
            $total = bcadd($total, (string) $p->amount, 2);
        }
        return $total;
    }

    public function activeLoansCount(): int
    {
        return Loan::where('status', 'active')->count();
    }

    public function delinquentLoansCount(): int
    {
        $today = now()->toDateString();
        $count = 0;
        foreach (Loan::where('status', 'active')->with('activeSchedule.installments')->get() as $loan) {
            $paid = [];
            foreach ($loan->payments()->where('status', 'posted')->with('allocations')->get() as $p) {
                foreach ($p->allocations as $a) {
                    if (!$a->loan_installment_id) continue;
                    if ($a->allocation_type === 'principal') {
                        $paid[$a->loan_installment_id] = bcadd(($paid[$a->loan_installment_id] ?? '0'), (string) $a->amount, 2);
                    }
                }
            }
            foreach ($loan->activeSchedule?->installments ?? [] as $inst) {
                if ($inst->due_date < $today) {
                    $paidP = $paid[$inst->id] ?? '0';
                    $rem = bcsub((string) $inst->scheduled_principal, $paidP, 2);
                    if (bccomp($rem, '0', 2) > 0) { $count++; break; }
                }
            }
        }
        return $count;
    }

    public function custodyPending(): string
    {
        $total = '0.00';
        foreach (\App\Models\CollectorCashMovement::all() as $m) {
            if ($m->direction === 'inflow') $total = bcadd($total, (string) $m->amount, 2);
            else $total = bcsub($total, (string) $m->amount, 2);
        }
        // subtract accepted settlements
        $settled = '0.00';
        foreach (\App\Models\CollectorSettlement::where('status', 'accepted')->get() as $s) {
            $settled = bcadd($settled, (string) $s->delivered_amount, 2);
        }
        return bcsub($total, $settled, 2);
    }

    public function disbursementsWithoutCashLink(): int
    {
        $count = 0;
        foreach (\App\Models\LoanDisbursement::where('status', 'confirmed')->where('method', 'cash')->get() as $d) {
            $exists = \App\Models\CashMovement::where('source_type', 'loan_disbursement')->where('source_id', $d->id)->exists();
            if (!$exists) $count++;
        }
        return $count;
    }
}