<?php

namespace App\Livewire\LoanApplications;

use App\Models\CreditProduct;
use App\Models\CreditProductVersion;
use App\Models\Customer;
use App\Models\LoanApplication;
use App\Services\LoanApplicationService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class LoanApplicationForm extends Component
{
    public ?int $applicationId = null;
    public ?int $customer_id = null;
    public ?int $credit_product_id = null;
    public ?int $credit_product_version_id = null;
    public string $requested_amount = '';
    public int $requested_installments = 1;
    public string $proposed_disbursement_date = '';
    public string $purpose = '';

    public function mount(?LoanApplication $application = null): void
    {
        if ($application && $application->exists) {
            $this->applicationId = $application->id;
            $this->customer_id = $application->customer_id;
            $this->credit_product_id = $application->credit_product_id;
            $this->credit_product_version_id = $application->credit_product_version_id;
            $this->requested_amount = (string) $application->requested_amount;
            $this->requested_installments = $application->requested_installments;
            $this->proposed_disbursement_date = $application->proposed_disbursement_date?->toDateString() ?? '';
            $this->purpose = $application->purpose ?? '';
        } else {
            $this->proposed_disbursement_date = now()->toDateString();
        }
    }

    public function updatedCreditProductId(): void
    {
        $this->credit_product_version_id = null;
    }

    protected function rules(): array
    {
        return [
            'customer_id' => 'required|exists:customers,id',
            'credit_product_id' => 'required|exists:credit_products,id',
            'credit_product_version_id' => 'required|exists:credit_product_versions,id',
            'requested_amount' => 'required|numeric|min:0.01',
            'requested_installments' => 'required|integer|min:1',
            'proposed_disbursement_date' => 'required|date',
        ];
    }

    public function save(LoanApplicationService $service)
    {
        abort_unless(Auth::user()?->can($this->applicationId ? 'loan_applications.update' : 'loan_applications.create'), 403);
        $this->validate();
        $data = [
            'customer_id' => $this->customer_id,
            'credit_product_version_id' => $this->credit_product_version_id,
            'requested_amount' => $this->requested_amount,
            'requested_installments' => $this->requested_installments,
            'proposed_disbursement_date' => $this->proposed_disbursement_date,
            'purpose' => $this->purpose,
        ];

        if ($this->applicationId) {
            $app = LoanApplication::findOrFail($this->applicationId);
            $service->updateDraft($app, $data, Auth::id());
            session()->flash('success', 'Solicitud actualizada.');
        } else {
            $data['customer_id'] = $this->customer_id;
            $service->create($data, Auth::id());
            session()->flash('success', 'Solicitud creada.');
        }

        $this->redirectRoute('loan-applications.index');
    }

    public function submit(LoanApplicationService $service)
    {
        abort_unless(Auth::user()?->can('loan_applications.submit'), 403);
        if (!$this->applicationId) {
            $this->save($service);
        }
        $app = LoanApplication::findOrFail($this->applicationId);
        $service->submit($app, Auth::id());
        session()->flash('success', 'Solicitud presentada.');
        $this->redirectRoute('loan-applications.show', $app);
    }

    public function render()
    {
        $customers = Customer::where('status', 'active')->orderBy('first_names')->get();
        $products = CreditProduct::where('status', 'active')->with('publishedVersion')->get();
        $versions = $this->credit_product_id
            ? CreditProduct::find($this->credit_product_id)?->versions()->where('status', 'published')->get() ?? collect()
            : collect();

        return view('livewire.loan-applications.loan-application-form', compact('customers', 'products', 'versions'))
            ->layout('layouts.admin');
    }
}