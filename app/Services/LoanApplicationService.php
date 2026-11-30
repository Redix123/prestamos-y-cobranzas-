<?php

namespace App\Services;

use App\Models\CreditProduct;
use App\Models\CreditProductVersion;
use App\Models\Customer;
use App\Models\LoanApplication;
use Illuminate\Support\Facades\DB;

class LoanApplicationService
{
    public function generateNumber(): string
    {
        $last = LoanApplication::orderByDesc('id')->value('application_number');
        $num = 0;
        if ($last && preg_match('/APP-(\d+)/', $last, $m)) {
            $num = (int) $m[1];
        }
        return 'APP-'.str_pad((string) ($num + 1), 6, '0', STR_PAD_LEFT);
    }

    public function create(array $data, int $actorId): LoanApplication
    {
        return DB::transaction(function () use ($data, $actorId) {
            $customer = Customer::findOrFail($data['customer_id']);
            abort_if($customer->status !== 'active', 422, 'El cliente no está activo.');
            $version = CreditProductVersion::findOrFail($data['credit_product_version_id']);
            abort_if($version->status !== 'published', 422, 'La versión no está publicada.');
            $product = $version->product;
            abort_if($product->status !== 'active', 422, 'El producto no está activo.');

            $amount = (string) $data['requested_amount'];
            if (bccomp($amount, (string) $version->min_amount, 2) < 0 || bccomp($amount, (string) $version->max_amount, 2) > 0) {
                throw new \InvalidArgumentException('Monto fuera de rango.');
            }
            if ($data['requested_installments'] < $version->min_installments || $data['requested_installments'] > $version->max_installments) {
                throw new \InvalidArgumentException('Plazo fuera de rango.');
            }

            $app = LoanApplication::create([
                'application_number' => $this->generateNumber(),
                'customer_id' => $data['customer_id'],
                'credit_product_id' => $product->id,
                'credit_product_version_id' => $version->id,
                'requested_amount' => $amount,
                'requested_installments' => $data['requested_installments'],
                'proposed_disbursement_date' => $data['proposed_disbursement_date'],
                'purpose' => $data['purpose'] ?? null,
                'status' => 'draft',
                'created_by' => $actorId,
            ]);

            return $app;
        });
    }

    public function updateDraft(LoanApplication $app, array $data, int $actorId): LoanApplication
    {
        abort_if($app->status !== 'draft', 422, 'Solo se pueden editar borradores.');
        $app->update([
            'requested_amount' => $data['requested_amount'],
            'requested_installments' => $data['requested_installments'],
            'proposed_disbursement_date' => $data['proposed_disbursement_date'],
            'purpose' => $data['purpose'] ?? null,
            'credit_product_version_id' => $data['credit_product_version_id'] ?? $app->credit_product_version_id,
        ]);
        return $app->fresh();
    }

    public function submit(LoanApplication $app, int $actorId): LoanApplication
    {
        abort_if($app->status !== 'draft', 422, 'Solo se pueden presentar borradores.');
        $app->update(['status' => 'submitted', 'submitted_at' => now()]);
        return $app->fresh();
    }

    public function cancel(LoanApplication $app, string $reason, int $actorId): LoanApplication
    {
        abort_if(in_array($app->status, ['approved', 'rejected', 'cancelled'], true), 422, 'No se puede cancelar.');
        // if loan exists and disbursed, block
        if ($app->loan && $app->loan->status !== 'pending_disbursement') {
            throw new \RuntimeException('No se puede cancelar: crédito ya desembolsado.');
        }
        $app->update(['status' => 'cancelled']);
        return $app->fresh();
    }


}