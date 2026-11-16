<?php

namespace App\Services;

use App\Models\CashMovement;

class TreasuryReconciliationService
{
    public function markReconciled(CashMovement $movement, int $actorId, string $reference): void
    {
        // store reconciliation as metadata? We'll use a simple flag via description append (demo)
        $movement->update(['description' => ($movement->description ?? '').' [Conciliado: '.$reference.']']);
    }

    public function pendingMovements()
    {
        return CashMovement::where('description', 'not like', '%[Conciliado:%')->get();
    }
}