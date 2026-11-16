<?php

namespace App\Livewire\LoanPayments;

use App\Models\LoanPayment;
use Livewire\Component;
use Livewire\WithPagination;

class LoanPaymentList extends Component
{
    use WithPagination;

    public string $search = '';

    public function updatingSearch(): void { $this->resetPage(); }

    public function render()
    {
        $payments = LoanPayment::query()
            ->with(['loan.customer', 'recorder'])
            ->when($this->search, fn ($q) => $q->where('payment_number', 'like', "%{$this->search}%"))
            ->orderByDesc('id')
            ->paginate(15);

        return view('livewire.loan-payments.loan-payment-list', compact('payments'))
            ->layout('layouts.admin');
    }
}