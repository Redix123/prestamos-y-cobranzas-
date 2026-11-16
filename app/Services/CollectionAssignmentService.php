<?php

namespace App\Services;

use App\Models\CollectionAssignment;
use App\Models\Loan;
use Illuminate\Support\Facades\DB;

class CollectionAssignmentService
{
    public function assign(Loan $loan, int $collectorId, int $actorId, string $reason = ''): CollectionAssignment
    {
        abort_if($loan->status !== 'active', 422, 'El crédito no está activo.');

        return DB::transaction(function () use ($loan, $collectorId, $actorId, $reason) {
            // end existing active assignment
            CollectionAssignment::where('loan_id', $loan->id)->where('status', 'active')->update([
                'status' => 'ended', 'ends_at' => now(),
            ]);
            return CollectionAssignment::create([
                'loan_id' => $loan->id,
                'collector_id' => $collectorId,
                'assigned_by' => $actorId,
                'starts_at' => now(),
                'status' => 'active',
                'reason' => $reason,
            ]);
        });
    }

    public function reassign(Loan $loan, int $newCollectorId, int $actorId, string $reason): CollectionAssignment
    {
        return $this->assign($loan, $newCollectorId, $actorId, $reason);
    }
}