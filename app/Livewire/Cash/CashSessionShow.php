<?php

namespace App\Livewire\Cash;

use App\Models\CashSession;
use App\Services\CashBalanceService;
use App\Services\CashSessionService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CashSessionShow extends Component
{
    public CashSession $session;
    public string $counted_amount = '';
    public string $notes = '';

    public function mount(CashSession $session): void
    {
        $this->session = $session->load(['box', 'movements.recorder', 'opener']);
    }

    public function close(CashSessionService $service): void
    {
        $this->validate(['counted_amount' => 'required|numeric|min:0', 'notes' => 'required_if:difference,!=,0']);
        $service->close($this->session, $this->counted_amount, $this->notes ?: null, Auth::id());
        $this->session->refresh()->load(['box', 'movements.recorder', 'counts']);
        session()->flash('success', 'Sesión cerrada.');
    }

    public function getExpectedProperty(): string
    {
        return app(CashBalanceService::class)->expected($this->session);
    }

    public function render()
    {
        return view('livewire.cash.cash-session-show')->layout('layouts.admin');
    }
}