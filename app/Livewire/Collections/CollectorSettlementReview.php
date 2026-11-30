<?php

namespace App\Livewire\Collections;

use App\Models\CashSession;
use App\Models\CollectorSettlement;
use App\Services\CollectorSettlementService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CollectorSettlementReview extends Component
{
    public ?int $cash_session_id = null;

    public function accept(int $id, CollectorSettlementService $service): void
    {
        abort_unless(Auth::user()?->can('collector_settlements.approve'), 403);
        $s = CollectorSettlement::findOrFail($id);
        $service->accept($s, Auth::id(), $this->cash_session_id);
        session()->flash('success', 'Rendición aceptada.');
    }

    public function reject(int $id, CollectorSettlementService $service): void
    {
        abort_unless(Auth::user()?->can('collector_settlements.approve'), 403);
        $s = CollectorSettlement::findOrFail($id);
        $service->reject($s, Auth::id(), 'Rechazada por revisión');
        session()->flash('success', 'Rendición rechazada.');
    }

    public function render()
    {
        $settlements = CollectorSettlement::with(['collector'])->orderByDesc('id')->paginate(15);
        $sessions = CashSession::where('status', 'open')->get();
        return view('livewire.collections.collector-settlement-review', compact('settlements','sessions'))
            ->layout('layouts.admin');
    }
}