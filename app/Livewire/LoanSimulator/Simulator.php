<?php

namespace App\Livewire\LoanSimulator;

use App\Models\CreditProduct;
use App\Models\CreditProductVersion;
use App\Services\Finance\FinancialSimulationService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Simulator extends Component
{
    public ?int $productId = null;
    public ?int $versionId = null;
    public string $amount = '';
    public int $installments = 1;
    public string $disbursement_date = '';
    public ?array $result = null;
    public ?string $error = null;

    public function mount(): void
    {
        $this->disbursement_date = now()->toDateString();
    }

    public function getProductsProperty()
    {
        return CreditProduct::where('status', 'active')->with('publishedVersion')->get();
    }

    public function updatedProductId(): void
    {
        $this->versionId = null;
        $this->result = null;
    }

    public function simulate(FinancialSimulationService $service): void
    {
        $this->error = null;
        $this->result = null;

        if (!$this->productId || !$this->versionId || !$this->amount || !$this->installments || !$this->disbursement_date) {
            $this->error = 'Complete todos los campos.';
            return;
        }

        $version = CreditProductVersion::findOrFail($this->versionId);
        try {
            $this->result = $service->simulate($version, $this->amount, $this->installments, $this->disbursement_date);
        } catch (\Throwable $e) {
            $this->error = $e->getMessage();
        }
    }

    public function clear(): void
    {
        $this->amount = '';
        $this->installments = 1;
        $this->result = null;
        $this->error = null;
    }

    public function render()
    {
        $versions = $this->productId
            ? CreditProduct::find($this->productId)?->versions()->where('status', 'published')->get() ?? collect()
            : collect();

        return view('livewire.loan-simulator.simulator', compact('versions'))
            ->layout('layouts.admin');
    }
}