<?php

namespace App\Services\Finance;

use App\Models\CreditProduct;
use App\Models\CreditProductVersion;
use Illuminate\Support\Facades\Validator;

class FinancialSimulationService
{
    public function __construct(
        private AmortizationScheduleGenerator $generator,
    ) {}

    public function simulate(CreditProductVersion $version, string $amount, int $installments, string $disbursementDate): array
    {
        $product = $version->product;
        abort_if($product->status !== 'active', 422, 'El producto no está activo.');
        abort_if($version->status !== 'published', 422, 'La versión no está publicada.');

        if (bccomp($amount, (string) $version->min_amount, 2) < 0) {
            throw new \InvalidArgumentException('El monto es menor al mínimo permitido.');
        }
        if (bccomp($amount, (string) $version->max_amount, 2) > 0) {
            throw new \InvalidArgumentException('El monto es mayor al máximo permitido.');
        }
        if ($installments < $version->min_installments || $installments > $version->max_installments) {
            throw new \InvalidArgumentException('El número de cuotas está fuera de rango.');
        }

        $tea = (string) $version->annual_effective_rate;
        $startDate = \Carbon\Carbon::parse($disbursementDate)->startOfDay();

        return $this->generator->generate(
            $version->amortization_method,
            $tea,
            $amount,
            $installments,
            $startDate,
            $version->calendar_config ?? [],
            $version->payment_frequency,
        );
    }
}