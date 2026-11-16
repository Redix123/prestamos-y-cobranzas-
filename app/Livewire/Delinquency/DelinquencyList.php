<?php

namespace App\Livewire\Delinquency;

use App\Models\Loan;
use App\Services\LoanBalanceService;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithPagination;

class DelinquencyList extends Component
{
    use WithPagination;

    public function render()
    {
        $loans = Loan::where('status', 'active')->with(['customer', 'activeSchedule.installments'])->paginate(15);
        $bs = app(LoanBalanceService::class);
        $rows = [];
        foreach ($loans as $loan) {
            $paid = $bs->paidByInstallment($loan);
            $overdue = [];
            $daysMax = 0;
            $capitalOverdue = '0.00';
            $interestOverdue = '0.00';
            foreach ($loan->activeSchedule?->installments ?? [] as $inst) {
                $rem = $bs->installmentRemaining($inst, $paid);
                if (bccomp($rem['total'], '0', 2) > 0 && $inst->due_date < now()->toDateString()) {
                    $days = Carbon::parse($inst->due_date)->diffInDays(now());
                    $daysMax = max($daysMax, $days);
                    $capitalOverdue = bcadd($capitalOverdue, $rem['principal'], 2);
                    $interestOverdue = bcadd($interestOverdue, $rem['interest'], 2);
                    $overdue[] = $inst;
                }
            }
            if (count($overdue) === 0) continue;
            $class = 'al día';
            if ($daysMax <= 7) $class = 'atraso inicial';
            elseif ($daysMax <= 30) $class = 'mora temprana';
            elseif ($daysMax <= 60) $class = 'mora intermedia';
            else $class = 'mora prolongada';
            $rows[] = [
                'loan' => $loan,
                'overdue_count' => count($overdue),
                'days' => $daysMax,
                'capital_overdue' => $capitalOverdue,
                'interest_overdue' => $interestOverdue,
                'class' => $class,
            ];
        }

        return view('livewire.delinquency.delinquency-list', compact('rows', 'loans'))
            ->layout('layouts.admin');
    }
}