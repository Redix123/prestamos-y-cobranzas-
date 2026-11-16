<?php

namespace App\Services;

use App\Models\CreditProduct;
use App\Models\CreditProductVersion;
use Illuminate\Support\Facades\DB;

class CreditProductService
{
    public function createProduct(array $data, int $actorId): CreditProduct
    {
        return CreditProduct::create(array_merge($data, [
            'created_by' => $actorId,
            'updated_by' => $actorId,
        ]));
    }

    public function updateProduct(CreditProduct $product, array $data, int $actorId): CreditProduct
    {
        $product->update(array_merge($data, ['updated_by' => $actorId]));
        return $product->fresh();
    }

    public function changeStatus(CreditProduct $product, string $status, int $actorId): void
    {
        $product->update(['status' => $status, 'updated_by' => $actorId]);
    }

    public function nextVersionNumber(CreditProduct $product): int
    {
        return (int) $product->versions()->max('version_number') + 1;
    }

    public function createVersion(CreditProduct $product, array $data, int $actorId): CreditProductVersion
    {
        return DB::transaction(function () use ($product, $data, $actorId) {
            $version = $product->versions()->create(array_merge($data, [
                'version_number' => $this->nextVersionNumber($product),
                'status' => 'draft',
            ]));
            return $version;
        });
    }

    public function updateVersion(CreditProductVersion $version, array $data): CreditProductVersion
    {
        abort_if($version->status !== 'draft', 422, 'Solo se pueden editar versiones en borrador.');
        $version->update($data);
        return $version->fresh();
    }

    public function publishVersion(CreditProductVersion $version, int $actorId): CreditProductVersion
    {
        return DB::transaction(function () use ($version, $actorId) {
            abort_if($version->status !== 'draft', 422, 'Solo se pueden publicar borradores.');

            // supersede previous published
            CreditProductVersion::where('credit_product_id', $version->credit_product_id)
                ->where('status', 'published')
                ->update(['status' => 'superseded']);

            $version->update([
                'status' => 'published',
                'published_at' => now(),
                'published_by' => $actorId,
            ]);

            return $version->fresh();
        });
    }

    public function createNewVersionFrom(CreditProductVersion $published, int $actorId): CreditProductVersion
    {
        abort_if($published->status !== 'published', 422, 'Solo se puede versionar desde una versión publicada.');
        return DB::transaction(function () use ($published, $actorId) {
            $product = $published->product;
            $new = $product->versions()->create([
                'version_number' => $this->nextVersionNumber($product),
                'status' => 'draft',
                'payment_frequency' => $published->payment_frequency,
                'amortization_method' => $published->amortization_method,
                'annual_effective_rate' => $published->annual_effective_rate,
                'min_amount' => $published->min_amount,
                'max_amount' => $published->max_amount,
                'min_installments' => $published->min_installments,
                'max_installments' => $published->max_installments,
                'calendar_config' => $published->calendar_config,
                'effective_from' => null,
            ]);
            return $new;
        });
    }
}