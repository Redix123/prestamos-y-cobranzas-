<?php

namespace App\Livewire\CreditProducts;

use App\Models\CreditProduct;
use Livewire\Component;
use Livewire\WithPagination;

class CreditProductList extends Component
{
    use WithPagination;

    public string $search = '';
    public string $status = '';
    public string $frequency = '';

    public function updatingSearch(): void { $this->resetPage(); }
    public function updatingStatus(): void { $this->resetPage(); }
    public function updatingFrequency(): void { $this->resetPage(); }

    public function render()
    {
        $products = CreditProduct::query()
            ->with('publishedVersion')
            ->when($this->search, fn ($q) => $q->where('name', 'like', "%{$this->search}%")
                ->orWhere('code', 'like', "%{$this->search}%"))
            ->when($this->status, fn ($q) => $q->where('status', $this->status))
            ->when($this->frequency, fn ($q) => $q->whereHas('publishedVersion', fn ($q2) => $q2->where('payment_frequency', $this->frequency)))
            ->orderByDesc('id')
            ->paginate(15);

        return view('livewire.credit-products.credit-product-list', compact('products'))
            ->layout('layouts.admin');
    }
}