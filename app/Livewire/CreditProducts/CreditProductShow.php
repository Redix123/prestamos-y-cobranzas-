<?php

namespace App\Livewire\CreditProducts;

use App\Models\CreditProduct;
use App\Models\CreditProductVersion;
use App\Services\CreditProductService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CreditProductShow extends Component
{
    public CreditProduct $product;

    public function mount(CreditProduct $product): void
    {
        $this->product = $product->load(['versions.publisher', 'publishedVersion']);
    }

    public function publish(int $versionId, CreditProductService $service): void
    {
        abort_unless(Auth::user()->can('credit_products.publish'), 403);
        $v = CreditProductVersion::findOrFail($versionId);
        abort_unless($v->credit_product_id === $this->product->id, 404);
        $service->publishVersion($v, Auth::id());
        $this->product->load(['versions.publisher', 'publishedVersion']);
        session()->flash('success', 'Versión publicada.');
    }

    public function newVersion(int $versionId, CreditProductService $service): void
    {
        abort_unless(Auth::user()?->can('credit_products.create'), 403);
        $v = CreditProductVersion::findOrFail($versionId);
        abort_unless($v->credit_product_id === $this->product->id, 404);
        $new = $service->createNewVersionFrom($v, Auth::id());
        session()->flash('success', 'Nueva versión creada.');
        $this->redirectRoute('credit-products.versions.edit', [$this->product, $new]);
    }

    public function changeStatus(string $status, CreditProductService $service): void
    {
        abort_unless(Auth::user()->can('credit_products.change_status'), 403);
        $service->changeStatus($this->product, $status, Auth::id());
        $this->product->refresh();
        session()->flash('success', 'Estado actualizado.');
    }

    public function render()
    {
        return view('livewire.credit-products.credit-product-show')->layout('layouts.admin');
    }
}