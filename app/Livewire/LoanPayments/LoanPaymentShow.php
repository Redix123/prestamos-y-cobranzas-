<?php

namespace App\Livewire\LoanPayments;

use App\Models\LoanPayment;
use App\Services\PaymentReversalService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class LoanPaymentShow extends Component
{
    public LoanPayment $payment;
    public string $reverse_reason = '';

    public function mount(LoanPayment $payment): void
    {
        $this->payment = $payment->load(['loan.customer', 'allocations.installment', 'recorder']);
    }

    public function reverse(PaymentReversalService $service): void
    {
        abort_unless(Auth::user()?->can('loan_payments.reverse'), 403);
        $this->validate(['reverse_reason' => 'required|string']);
        $service->reverse($this->payment, $this->reverse_reason, Auth::id(), Auth::id());
        $this->payment->refresh();
        session()->flash('success', 'Pago revertido.');
    }

    public function render()
    {
        return view('livewire.loan-payments.loan-payment-show')->layout('layouts.admin');
    }
}