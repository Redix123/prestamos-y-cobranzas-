<?php

namespace App\Livewire;

use App\Services\Reports\FinancialDashboardService;
use Carbon\Carbon;
use Livewire\Component;

class Dashboard extends Component
{
    public string $from = '';
    public string $to = '';

    public function mount(): void
    {
        $this->from = now()->startOfMonth()->toDateString();
        $this->to = now()->toDateString();
    }

    public function render()
    {
        $svc = app(FinancialDashboardService::class);
        if (empty($this->from)) $this->from = now()->startOfMonth()->toDateString();
        if (empty($this->to)) $this->to = now()->toDateString();
        $from = Carbon::parse($this->from)->startOfDay();
        $to = Carbon::parse($this->to)->endOfDay();
        $data = [
            'capitalDisbursed' => $svc->capitalDisbursed($from, $to),
            'capitalPending' => $svc->capitalPending(),
            'capitalOverdue' => $svc->capitalOverdue(),
            'interestCollected' => $svc->interestCollected($from, $to),
            'collections' => $svc->collections($from, $to),
            'activeLoans' => $svc->activeLoansCount(),
            'delinquentLoans' => $svc->delinquentLoansCount(),
            'custodyPending' => $svc->custodyPending(),
            'disbWithoutCash' => $svc->disbursementsWithoutCashLink(),
        ];
        return view('livewire.dashboard', $data)->layout('layouts.admin');
    }
}