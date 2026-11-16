<?php

namespace App\Livewire\Customers;

use App\Models\Customer;
use Livewire\Component;
use Livewire\WithPagination;

class CustomerList extends Component
{
    use WithPagination;

    public string $search = '';
    public string $status = '';
    public string $type = '';

    public function updatingSearch(): void { $this->resetPage(); }
    public function updatingStatus(): void { $this->resetPage(); }
    public function updatingType(): void { $this->resetPage(); }

    public function render()
    {
        $query = Customer::query()
            ->when($this->search, function ($q) {
                $s = $this->search;
                $q->where(function ($q2) use ($s) {
                    $q2->where('customer_code', 'like', "%{$s}%")
                        ->orWhere('first_names', 'like', "%{$s}%")
                        ->orWhere('paternal_surname', 'like', "%{$s}%")
                        ->orWhere('maternal_surname', 'like', "%{$s}%")
                        ->orWhere('business_name', 'like', "%{$s}%")
                        ->orWhere('document_number', 'like', "%{$s}%");
                });
            })
            ->when($this->status, fn ($q) => $q->where('status', $this->status))
            ->when($this->type, fn ($q) => $q->where('customer_type', $this->type))
            ->orderByDesc('id');

        return view('livewire.customers.customer-list', [
            'customers' => $query->paginate(15),
            'total' => Customer::count(),
            'active' => Customer::where('status', 'active')->count(),
            'inactive' => Customer::where('status', 'inactive')->count(),
        ])->layout('layouts.admin');
    }
}