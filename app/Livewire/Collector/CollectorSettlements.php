<?php

namespace App\Livewire\Collector;

use App\Models\CollectorCashMovement;
use App\Models\CollectorSettlement;
use App\Services\CollectorCashService;
use App\Services\CollectorSettlementService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CollectorSettlements extends Component
{
    public string $delivered_amount = '';
    public array $selected = [];

    public function submit(CollectorSettlementService $service): void
    {
        abort_unless(Auth::user()?->can('collector_settlements.create'), 403);
        $this->validate(['delivered_amount' => 'required|numeric|min:0.01', 'selected' => 'required|array|min:1']);
        $user = Auth::user();
        $service->create($user->id, $this->selected, $this->delivered_amount, null, $user->id);
        session()->flash('success', 'Rendición presentada.');
        $this->reset(['delivered_amount','selected']);
    }

    public function render()
    {
        $user = Auth::user();
        $movements = CollectorCashMovement::where('collector_id', $user->id)->where('movement_type', 'receipt')->get();
        $settlements = CollectorSettlement::where('collector_id', $user->id)->orderByDesc('id')->get();
        $custody = app(CollectorCashService::class)->custodyBalance($user->id);
        return view('livewire.collector.collector-settlements', compact('movements','settlements','custody'))
            ->layout('layouts.admin');
    }
}