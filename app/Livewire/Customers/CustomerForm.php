<?php

namespace App\Livewire\Customers;

use App\Models\Customer;
use App\Models\CustomerAddress;
use App\Rules\ValidRuc;
use App\Services\CustomerService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CustomerForm extends Component
{
    public ?int $customerId = null;
    public string $customer_type = 'person';
    public string $document_type = 'DNI';
    public string $document_number = '';
    public string $first_names = '';
    public string $paternal_surname = '';
    public string $maternal_surname = '';
    public string $business_name = '';
    public string $email = '';
    public string $phone = '';
    public string $alternative_phone = '';
    public string $occupation = '';
    public string $economic_activity = '';
    public string $status = 'active';
    public string $observations = '';

    // address
    public string $address_type = 'primary';
    public string $department = '';
    public string $province = '';
    public string $district = '';
    public string $address_line = '';
    public string $reference = '';

    public function mount(?Customer $customer = null): void
    {
        if ($customer && $customer->exists) {
            $this->customerId = $customer->id;
            $this->customer_type = $customer->customer_type;
            $this->document_type = $customer->document_type;
            $this->document_number = $customer->document_number;
            $this->first_names = $customer->first_names ?? '';
            $this->paternal_surname = $customer->paternal_surname ?? '';
            $this->maternal_surname = $customer->maternal_surname ?? '';
            $this->business_name = $customer->business_name ?? '';
            $this->email = $customer->email ?? '';
            $this->phone = $customer->phone ?? '';
            $this->alternative_phone = $customer->alternative_phone ?? '';
            $this->occupation = $customer->occupation ?? '';
            $this->economic_activity = $customer->economic_activity ?? '';
            $this->status = $customer->status;
            $this->observations = $customer->observations ?? '';
            $addr = $customer->addresses()->first();
            if ($addr) {
                $this->address_type = $addr->address_type;
                $this->department = $addr->department ?? '';
                $this->province = $addr->province ?? '';
                $this->district = $addr->district ?? '';
                $this->address_line = $addr->address_line;
                $this->reference = $addr->reference ?? '';
            }
        }
    }

    protected function rules(): array
    {
        $unique = 'unique:customers,document_number,'.($this->customerId ?? 'NULL').',id,document_type,'.$this->document_type;
        $rules = [
            'customer_type' => 'required|in:person,business',
            'document_type' => 'required|in:DNI,CE,PASSPORT,RUC',
            'document_number' => ['required', 'string', $unique],
            'email' => 'nullable|email|max:150',
            'phone' => 'nullable|string|max:20',
            'alternative_phone' => 'nullable|string|max:20',
            'status' => 'required|in:active,inactive',
            'address_line' => 'nullable|string|max:255',
        ];

        if ($this->customer_type === 'person') {
            $rules['first_names'] = 'required|string|max:100';
            $rules['paternal_surname'] = 'required|string|max:100';
            $rules['business_name'] = 'nullable';
        } else {
            $rules['business_name'] = 'required|string|max:200';
            $rules['first_names'] = 'nullable';
            $rules['paternal_surname'] = 'nullable';
        }

        if ($this->document_type === 'DNI') {
            $rules['document_number'][] = 'digits:8';
        } elseif ($this->document_type === 'RUC') {
            $rules['document_number'][] = new ValidRuc();
        }

        return $rules;
    }

    public function save(CustomerService $service)
    {
        abort_unless(Auth::user()?->can($this->customerId ? 'customers.update' : 'customers.create'), 403);
        $this->validate();

        $data = [
            'customer_type' => $this->customer_type,
            'document_type' => $this->document_type,
            'document_number' => $this->document_number,
            'first_names' => $this->first_names ?: null,
            'paternal_surname' => $this->paternal_surname ?: null,
            'maternal_surname' => $this->maternal_surname ?: null,
            'business_name' => $this->business_name ?: null,
            'email' => $this->email ?: null,
            'phone' => $this->phone ?: null,
            'alternative_phone' => $this->alternative_phone ?: null,
            'occupation' => $this->occupation ?: null,
            'economic_activity' => $this->economic_activity ?: null,
            'status' => $this->status,
            'observations' => $this->observations ?: null,
        ];

        if ($this->address_line) {
            $data['address'] = [
                'address_type' => $this->address_type,
                'department' => $this->department ?: null,
                'province' => $this->province ?: null,
                'district' => $this->district ?: null,
                'address_line' => $this->address_line,
                'reference' => $this->reference ?: null,
                'is_primary' => true,
            ];
        }

        $actorId = Auth::id();

        if ($this->customerId) {
            $customer = Customer::findOrFail($this->customerId);
            $service->update($customer, $data, $actorId);
            session()->flash('success', 'Cliente actualizado correctamente.');
        } else {
            $service->create($data, $actorId);
            session()->flash('success', 'Cliente registrado correctamente.');
        }

        $this->redirectRoute('customers.index');
    }

    public function render()
    {
        return view('livewire.customers.customer-form')->layout('layouts.admin');
    }
}