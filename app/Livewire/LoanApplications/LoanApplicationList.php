<?php

namespace App\Livewire\LoanApplications;

use App\Models\LoanApplication;
use Livewire\Component;
use Livewire\WithPagination;

class LoanApplicationList extends Component
{
    use WithPagination;

    public string $search = '';
    public string $status = '';

    public function updatingSearch(): void { $this->resetPage(); }
    public function updatingStatus(): void { $this->resetPage(); }

    public function render()
    {
        $apps = LoanApplication::query()
            ->with(['customer', 'product'])
            ->when($this->search, fn ($q) => $q->where('application_number', 'like', "%{$this->search}%")
                ->orWhereHas('customer', fn ($q2) => $q2->where('first_names', 'like', "%{$this->search}%")
                    ->orWhere('paternal_surname', 'like', "%{$this->search}%")
                    ->orWhere('business_name', 'like', "%{$this->search}%")))
            ->when($this->status, fn ($q) => $q->where('status', $this->status))
            ->orderByDesc('id')
            ->paginate(15);

        return view('livewire.loan-applications.loan-application-list', compact('apps'))
            ->layout('layouts.admin');
    }
}