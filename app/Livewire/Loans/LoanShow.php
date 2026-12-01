<?php

namespace App\Livewire\Loans;

use App\Models\Loan;
use App\Models\LoanDisbursement;
use App\Services\LoanDisbursementService;
use App\Services\LoanOriginationService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;

class LoanShow extends Component
{
    use WithFileUploads;

    public Loan $loan;
    public string $tab = 'summary';

    // disbursement fields
    public string $disb_method = 'cash';
    public string $disb_reference = '';
    public string $disb_amount = '';
    public $disb_evidence;
    public ?int $selectedDisbursement = null;
    public ?int $cash_session_id = null;

    public function mount(Loan $loan): void
    {
        $this->loan = $loan->load(['customer', 'version', 'activeSchedule.installments', 'disbursements', 'events.actor']);
        $this->disb_amount = (string) $loan->principal_amount;
    }

    public function recalculate(LoanOriginationService $service): void
    {
        abort_unless(Auth::user()?->can('loans.disburse'), 403);
        $service->recalculate($this->loan, now()->toDateString(), Auth::id());
        $this->loan->refresh()->load(['activeSchedule.installments', 'events.actor']);
        session()->flash('success', 'Cronograma recalculado.');
    }

    public function prepareDisbursement(LoanDisbursementService $service): void
    {
        abort_unless(Auth::user()?->can('loans.disburse'), 403);
        $this->validate([
            'disb_method' => 'required|string',
            'disb_amount' => 'required|numeric|min:0.01',
        ]);
        $key = (string) Str::uuid();
        $evidencePath = null;
        if ($this->disb_evidence) {
            $evidencePath = $this->disb_evidence->store('loan-evidence', 'local');
        }
        $disb = $service->prepare($this->loan, [
            'idempotency_key' => $key,
            'amount' => $this->disb_amount,
            'method' => $this->disb_method,
            'external_reference' => $this->disb_reference ?: null,
            'evidence_path' => $evidencePath,
        ], Auth::id());
        $this->selectedDisbursement = $disb->id;
        $this->loan->refresh()->load('disbursements');
        session()->flash('success', 'Desembolso preparado (DEMO).');
    }

    public function confirmDisbursement(LoanDisbursementService $service): void
    {
        abort_unless(Auth::user()?->can('loans.disburse_confirm'), 403);
        abort_unless($this->selectedDisbursement, 422);
        $disb = LoanDisbursement::findOrFail($this->selectedDisbursement);
        abort_unless($disb->loan_id === $this->loan->id, 403);
        $service->confirm($disb, Auth::id(), false, $this->cash_session_id);
        $this->loan->refresh()->load(['disbursements', 'events.actor']);
        session()->flash('success', 'Desembolso confirmado (DEMO).');
    }

    public function render()
    {
        return view('livewire.loans.loan-show')->layout('layouts.admin');
    }
}