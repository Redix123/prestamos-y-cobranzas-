<?php

namespace App\Livewire\Collector;

use App\Models\CollectionAssignment;
use App\Models\Loan;
use App\Models\LoanPayment;
use App\Services\CollectorCashService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CollectorDashboard extends Component
{
    public function render()
    {
        $user = Auth::user();
        $assignments = CollectionAssignment::where('collector_id', $user->id)->where('status', 'active')->with('loan.customer')->get();
        $loanIds = $assignments->pluck('loan_id');
        $today = now()->toDateString();
        $dueToday = \App\Models\LoanInstallment::whereHas('scheduleVersion', fn($q) => $q->whereIn('loan_id', $loanIds))->where('due_date', $today)->count();
        $overdue = \App\Models\LoanInstallment::whereHas('scheduleVersion', fn($q) => $q->whereIn('loan_id', $loanIds))->where('due_date', '<', $today)->count();
        $custody = app(CollectorCashService::class)->custodyBalance($user->id);
        return view('livewire.collector.collector-dashboard', compact('assignments','dueToday','overdue','custody'))
            ->layout('layouts.admin');
    }
}