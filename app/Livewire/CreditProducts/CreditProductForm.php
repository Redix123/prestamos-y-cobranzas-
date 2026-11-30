<?php

namespace App\Livewire\CreditProducts;

use App\Models\CreditProduct;
use App\Services\CreditProductService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CreditProductForm extends Component
{
    public ?int $productId = null;
    public string $code = '';
    public string $name = '';
    public string $description = '';
    public string $status = 'draft';

    public function mount(?CreditProduct $product = null): void
    {
        if ($product && $product->exists) {
            $this->productId = $product->id;
            $this->code = $product->code;
            $this->name = $product->name;
            $this->description = $product->description ?? '';
            $this->status = $product->status;
        }
    }

    protected function rules(): array
    {
        $unique = 'unique:credit_products,code,'.($this->productId ?? 'NULL');
        return [
            'code' => ['required', 'string', 'max:30', $unique],
            'name' => 'required|string|max:150',
            'description' => 'nullable|string',
            'status' => 'required|in:draft,active,inactive',
        ];
    }

    public function save(CreditProductService $service)
    {
        abort_unless(Auth::user()?->can($this->productId ? 'credit_products.update' : 'credit_products.create'), 403);
        $this->validate();
        $data = [
            'code' => $this->code,
            'name' => $this->name,
            'description' => $this->description ?: null,
            'status' => $this->status,
        ];

        if ($this->productId) {
            $product = CreditProduct::findOrFail($this->productId);
            $service->updateProduct($product, $data, Auth::id());
            session()->flash('success', 'Producto actualizado.');
        } else {
            $service->createProduct($data, Auth::id());
            session()->flash('success', 'Producto creado.');
        }

        $this->redirectRoute('credit-products.index');
    }

    public function render()
    {
        return view('livewire.credit-products.credit-product-form')->layout('layouts.admin');
    }
}