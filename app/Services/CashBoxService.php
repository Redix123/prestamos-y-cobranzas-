<?php

namespace App\Services;

use App\Models\CashBox;
use Illuminate\Support\Facades\DB;

class CashBoxService
{
    public function create(array $data, int $actorId): CashBox
    {
        return CashBox::create([
            'code' => $data['code'],
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'status' => $data['status'] ?? 'active',
            'created_by' => $actorId,
        ]);
    }

    public function toggleStatus(CashBox $box, string $status): void
    {
        $box->update(['status' => $status]);
    }
}