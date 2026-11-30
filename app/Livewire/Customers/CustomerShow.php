<?php

namespace App\Livewire\Customers;

use App\Models\Customer;
use App\Models\CustomerDocument;
use App\Services\CustomerService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithFileUploads;

class CustomerShow extends Component
{
    use WithFileUploads;

    public Customer $customer;
    public string $document_category = 'identity';
    public $file;
    public string $tab = 'info';

    public function mount(Customer $customer): void
    {
        $this->customer = $customer->load(['addresses', 'documents.uploader', 'events.actor']);
    }

    public function uploadDocument(CustomerService $service): void
    {
        abort_unless(Auth::user()?->can('customers.documents.upload'), 403);
        $this->validate([
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'document_category' => 'required|string|max:100',
        ]);

        $service->uploadDocument($this->customer, $this->file, $this->document_category, Auth::id());
        $this->reset('file');
        $this->customer->load('documents.uploader', 'events.actor');
        session()->flash('success', 'Documento subido correctamente.');
    }

    public function removeDocument(int $id, CustomerService $service): void
    {
        abort_unless(Auth::user()?->can('customers.documents.remove'), 403);
        $doc = CustomerDocument::findOrFail($id);
        if ($doc->customer_id !== $this->customer->id) {
            abort(403);
        }
        $service->removeDocument($doc, Auth::id());
        $this->customer->load('documents.uploader', 'events.actor');
        session()->flash('success', 'Documento retirado.');
    }

    public function toggleStatus(CustomerService $service): void
    {
        abort_unless(Auth::user()?->can('customers.change_status'), 403);
        $new = $this->customer->status === 'active' ? 'inactive' : 'active';
        $service->changeStatus($this->customer, $new, Auth::id());
        $this->customer->refresh();
        session()->flash('success', 'Estado actualizado.');
    }

    public function render()
    {
        return view('livewire.customers.customer-show')->layout('layouts.admin');
    }
}