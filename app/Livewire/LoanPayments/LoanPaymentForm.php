<?php

namespace App\Livewire\LoanPayments;

use App\Models\Loan;
use App\Services\LoanBalanceService;
use App\Services\LoanPaymentService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Component;

class LoanPaymentForm extends Component
{
    public ?int $loan_id = null;
    public string $amount = '';
    public string $payment_type = 'scheduled';
    public string $payment_method = 'cash';
    public string $external_reference = '';
    public string $effective_date = '';

    public function mount(): void
    {
        $this->effective_date = now()->toDateString();
    }

    public function render()
    {
        $loans = Loan::where('status', 'active')->with('customer')->get();
        $balance = null;
        if ($this->loan_id) {
            $loan = Loan::find($this->loan_id);
            if ($loan) {
                $bs = app(LoanBalanceService::class);
                $balance = [
                    'pending' => $bs->totalPending($loan),
                    'capital' => $bs->capitalPending($loan),
                ];
            }
        }
        return view('livewire.loan-payments.loan-payment-form', compact('loans', 'balance'))
            ->layout('layouts.admin');
    }

    public function save(LoanPaymentService $service)
    {
        abort_unless(Auth::user()?->can('loan_payments.create'), 403);
        $this->validate([
            'loan_id' => 'required|exists:loans,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_type' => 'required|in:scheduled,advance,full_settlement',
            'effective_date' => 'required|date',
        ]);

        $loan = Loan::findOrFail($this->loan_id);
        $payment = $service->pay($loan, [
            'amount' => $this->amount,
            'payment_type' => $this->payment_type,
            'payment_method' => $this->payment_method,
            'external_reference' => $this->external_reference ?: null,
            'effective_date' => $this->effective_date,
            'idempotency_key' => (string) Str::uuid(),
        ], Auth::id());

        session()->flash('success', 'Pago registrado: '.$payment->payment_number);
        $this->redirectRoute('loan-payments.show', $payment);
    }
}