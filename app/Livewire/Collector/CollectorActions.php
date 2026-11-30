<?php

namespace App\Livewire\Collector;

use App\Models\CollectionAction;
use App\Models\CollectionAssignment;
use App\Models\Loan;
use App\Models\PaymentPromise;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CollectorActions extends Component
{
    public ?int $loan_id = null;
    public string $action_type = 'visit';
    public string $result = '';
    public string $notes = '';
    public string $promised_amount = '';
    public string $promised_date = '';

    public function mount(?int $loan = null): void
    {
        $this->loan_id = $loan;
    }

    public function save(): void
    {
        abort_unless(Auth::user()?->can('collection_actions.create'), 403);
        $this->validate([
            'loan_id' => 'required|exists:loans,id',
            'action_type' => 'required|in:visit,contact,no_contact,payment_commitment,other',
        ]);
        $user = Auth::user();
        $assignment = CollectionAssignment::where('loan_id', $this->loan_id)->where('collector_id', $user->id)->where('status', 'active')->first();
        abort_unless($assignment, 403);

        $action = CollectionAction::create([
            'collection_assignment_id' => $assignment->id,
            'loan_id' => $this->loan_id,
            'collector_id' => $user->id,
            'action_type' => $this->action_type,
            'result' => $this->result ?: null,
            'notes' => $this->notes ?: null,
            'occurred_at' => now(),
        ]);

        if ($this->action_type === 'payment_commitment' && $this->promised_amount && $this->promised_date) {
            PaymentPromise::create([
                'loan_id' => $this->loan_id,
                'collector_id' => $user->id,
                'collection_action_id' => $action->id,
                'promised_amount' => $this->promised_amount,
                'promised_date' => $this->promised_date,
                'status' => 'pending',
            ]);
        }

        session()->flash('success', 'Gestión registrada.');
        $this->reset(['result','notes','promised_amount','promised_date']);
    }

    public function render()
    {
        $user = Auth::user();
        $assignments = CollectionAssignment::where('collector_id', $user->id)->where('status', 'active')->with('loan.customer')->get();
        return view('livewire.collector.collector-actions', compact('assignments'))
            ->layout('layouts.admin');
    }
}