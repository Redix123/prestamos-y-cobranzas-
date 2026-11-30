<?php

namespace App\Livewire\CreditProducts;

use App\Models\CreditProduct;
use App\Models\CreditProductVersion;
use App\Rules\ValidRuc;
use App\Services\CreditProductService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CreditProductVersionForm extends Component
{
    public CreditProduct $product;
    public ?int $versionId = null;
    public string $payment_frequency = 'monthly';
    public string $amortization_method = 'french';
    public string $annual_effective_rate = '';
    public string $min_amount = '';
    public string $max_amount = '';
    public int $min_installments = 1;
    public int $max_installments = 12;
    public string $calendar_days = ''; // comma separated for daily
    public int $weekly_day = 1;
    public int $monthly_day = 1;

    public function mount(CreditProduct $product, ?CreditProductVersion $version = null): void
    {
        $this->product = $product;
        if ($version && $version->exists) {
            $this->versionId = $version->id;
            $this->payment_frequency = $version->payment_frequency;
            $this->amortization_method = $version->amortization_method;
            $this->annual_effective_rate = (string) $version->annual_effective_rate;
            $this->min_amount = (string) $version->min_amount;
            $this->max_amount = (string) $version->max_amount;
            $this->min_installments = $version->min_installments;
            $this->max_installments = $version->max_installments;
            $cfg = $version->calendar_config ?? [];
            if ($this->payment_frequency === 'daily') {
                $this->calendar_days = implode(',', $cfg['days'] ?? []);
            } elseif ($this->payment_frequency === 'weekly') {
                $this->weekly_day = $cfg['day'] ?? 1;
            } else {
                $this->monthly_day = $cfg['day'] ?? 1;
            }
        }
    }

    protected function rules(): array
    {
        $rules = [
            'payment_frequency' => 'required|in:daily,weekly,monthly',
            'amortization_method' => 'required|in:french,constant_principal',
            'annual_effective_rate' => 'required|numeric|min:0|max:1000',
            'min_amount' => 'required|numeric|min:0.01',
            'max_amount' => 'required|numeric|gte:min_amount',
            'min_installments' => 'required|integer|min:1',
            'max_installments' => 'required|integer|gte:min_installments',
        ];
        if ($this->payment_frequency === 'daily') {
            $rules['calendar_days'] = 'required|string';
        } elseif ($this->payment_frequency === 'weekly') {
            $rules['weekly_day'] = 'required|integer|min:1|max:7';
        } else {
            $rules['monthly_day'] = 'required|integer|min:1|max:31';
        }
        return $rules;
    }

    public function save(CreditProductService $service)
    {
        abort_unless(Auth::user()?->can($this->versionId ? 'credit_products.update' : 'credit_products.create'), 403);
        $this->validate();

        $calendar = [];
        if ($this->payment_frequency === 'daily') {
            $days = array_filter(array_map('trim', explode(',', $this->calendar_days)));
            $days = array_map('intval', $days);
            $days = array_values(array_unique($days));
            foreach ($days as $d) {
                if ($d < 1 || $d > 7) {
                    $this->addError('calendar_days', 'Días ISO deben estar entre 1 y 7.');
                    return;
                }
            }
            if (empty($days)) {
                $this->addError('calendar_days', 'Seleccione al menos un día.');
                return;
            }
            $calendar['days'] = $days;
        } elseif ($this->payment_frequency === 'weekly') {
            $calendar['day'] = (int) $this->weekly_day;
        } else {
            $calendar['day'] = (int) $this->monthly_day;
        }

        $data = [
            'payment_frequency' => $this->payment_frequency,
            'amortization_method' => $this->amortization_method,
            'annual_effective_rate' => $this->annual_effective_rate,
            'min_amount' => $this->min_amount,
            'max_amount' => $this->max_amount,
            'min_installments' => $this->min_installments,
            'max_installments' => $this->max_installments,
            'calendar_config' => $calendar,
        ];

        if ($this->versionId) {
            $version = CreditProductVersion::findOrFail($this->versionId);
            abort_unless($version->credit_product_id === $this->product->id, 404);
            $service->updateVersion($version, $data);
            session()->flash('success', 'Versión actualizada.');
        } else {
            $service->createVersion($this->product, $data, Auth::id());
            session()->flash('success', 'Versión creada.');
        }

        $this->redirectRoute('credit-products.show', $this->product);
    }

    public function render()
    {
        return view('livewire.credit-products.credit-product-version-form')->layout('layouts.admin');
    }
}