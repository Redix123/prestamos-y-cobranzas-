<?php

namespace App\Livewire\Loans;

use App\Models\Loan;
use Livewire\Component;
use Livewire\WithPagination;

class LoanList extends Component
{
    use WithPagination;

    public string $search = '';
    public string $status = '';

    public function updatingSearch(): void { $this->resetPage(); }
    public function updatingStatus(): void { $this->resetPage(); }

    public function render()
    {
        $loans = Loan::query()
            ->with(['customer', 'activeSchedule'])
            ->when($this->search, fn ($q) => $q->where('loan_number', 'like', "%{$this->search}%")
                ->orWhereHas('customer', fn ($q2) => $q2->where('first_names', 'like', "%{$this->search}%")
                    ->orWhere('paternal_surname', 'like', "%{$this->search}%")
                    ->orWhere('business_name', 'like', "%{$this->search}%")))
            ->when($this->status, fn ($q) => $q->where('status', $this->status))
            ->orderByDesc('id')
            ->paginate(15);

        return view('livewire.loans.loan-list', compact('loans'))
            ->layout('layouts.admin');
    }
}