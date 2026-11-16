<?php

namespace App\Services;

use App\Models\Loan;
use App\Models\LoanInstallment;
use App\Models\LoanPayment;
use Illuminate\Support\Collection;

class LoanBalanceService
{
    /**
     * Per-installment paid principal and interest.
     */
    public function paidByInstallment(Loan $loan): array
    {
        $paidP = [];
        $paidI = [];
        foreach ($loan->payments()->where('status', 'posted')->with('allocations')->get() as $p) {
            foreach ($p->allocations as $a) {
                if (!$a->loan_installment_id) continue;
                if ($a->allocation_type === 'principal') {
                    $paidP[$a->loan_installment_id] = bcadd(($paidP[$a->loan_installment_id] ?? '0'), (string) $a->amount, 2);
                } else {
                    $paidI[$a->loan_installment_id] = bcadd(($paidI[$a->loan_installment_id] ?? '0'), (string) $a->amount, 2);
                }
            }
        }
        return ['principal' => $paidP, 'interest' => $paidI];
    }

    public function installmentRemaining(LoanInstallment $inst, array $paid): array
    {
        $paidP = $paid['principal'][$inst->id] ?? '0';
        $paidI = $paid['interest'][$inst->id] ?? '0';
        $remP = bcsub((string) $inst->scheduled_principal, $paidP, 2);
        $remI = bcsub((string) $inst->scheduled_interest, $paidI, 2);
        if (bccomp($remP, '0', 2) < 0) $remP = '0.00';
        if (bccomp($remI, '0', 2) < 0) $remI = '0.00';
        return ['principal' => $remP, 'interest' => $remI, 'total' => bcadd($remP, $remI, 2)];
    }

    public function eligibleInstallments(Loan $loan): Collection
    {
        $paid = $this->paidByInstallment($loan);
        $sv = $loan->activeSchedule;
        if (!$sv) return collect();
        $today = now()->toDateString();
        return $sv->installments()
            ->where('due_date', '<=', $today)
            ->orderBy('installment_number')
            ->get()
            ->filter(function ($inst) use ($paid) {
                $rem = $this->installmentRemaining($inst, $paid);
                return bccomp($rem['total'], '0', 2) > 0;
            });
    }

    public function totalPending(Loan $loan): string
    {
        $paid = $this->paidByInstallment($loan);
        $sv = $loan->activeSchedule;
        if (!$sv) return '0.00';
        $total = '0.00';
        foreach ($sv->installments as $inst) {
            $rem = $this->installmentRemaining($inst, $paid);
            $total = bcadd($total, $rem['total'], 2);
        }
        return $total;
    }

    public function capitalPending(Loan $loan): string
    {
        $paid = $this->paidByInstallment($loan);
        $sv = $loan->activeSchedule;
        if (!$sv) return '0.00';
        $total = '0.00';
        foreach ($sv->installments as $inst) {
            $rem = $this->installmentRemaining($inst, $paid);
            $total = bcadd($total, $rem['principal'], 2);
        }
        return $total;
    }
}