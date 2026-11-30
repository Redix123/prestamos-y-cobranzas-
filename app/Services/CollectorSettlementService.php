<?php

namespace App\Services;

use App\Models\CashSession;
use App\Models\CollectorSettlement;
use App\Models\CollectorSettlementItem;
use App\Models\CollectorCashMovement;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CollectorSettlementService
{
    public function create(int $collectorId, array $movementIds, string $deliveredAmount, ?int $cashSessionId, int $actorId): CollectorSettlement
    {
        return DB::transaction(function () use ($collectorId, $movementIds, $deliveredAmount, $cashSessionId, $actorId) {
            $alreadySettled = CollectorSettlementItem::whereIn('collector_cash_movement_id', $movementIds)
                ->whereHas('settlement', fn ($q) => $q->whereIn('status', ['submitted', 'accepted']))
                ->exists();
            abort_if($alreadySettled, 422, 'Uno o más recibos ya fueron incluidos en otra rendición.');

            $expected = '0.00';
            $movements = CollectorCashMovement::whereIn('id', $movementIds)
                ->where('collector_id', $collectorId)
                ->where('movement_type', 'receipt')
                ->get();
            abort_if($movements->isEmpty(), 422, 'Debe seleccionar al menos un cobro válido.');

            foreach ($movements as $m) {
                $expected = bcadd($expected, (string) $m->amount, 2);
            }
            $diff = bcsub($deliveredAmount, $expected, 2);

            $settlement = CollectorSettlement::create([
                'collector_id' => $collectorId,
                'cash_session_id' => $cashSessionId,
                'operation_uuid' => (string) Str::uuid(),
                'expected_amount' => $expected,
                'delivered_amount' => $deliveredAmount,
                'difference_amount' => $diff,
                'status' => 'submitted',
                'submitted_at' => now(),
            ]);

            foreach ($movements as $m) {
                CollectorSettlementItem::create([
                    'collector_settlement_id' => $settlement->id,
                    'collector_cash_movement_id' => $m->id,
                    'amount' => $m->amount,
                ]);
            }

            // record outflow in collector custody for actual delivered amount
            CollectorCashMovement::create([
                'collector_id' => $collectorId,
                'movement_type' => 'settlement',
                'direction' => 'outflow',
                'amount' => $deliveredAmount,
                'description' => 'Rendición '.$settlement->id,
                'recorded_at' => now(),
            ]);

            return $settlement->fresh();
        });
    }

    public function accept(CollectorSettlement $settlement, int $reviewerId, ?int $cashSessionId): CollectorSettlement
    {
        abort_if($settlement->status !== 'submitted', 422, 'La rendición no está pendiente.');
        abort_if($reviewerId === $settlement->collector_id, 422, 'No puede aprobar su propia rendición.');

        return DB::transaction(function () use ($settlement, $reviewerId, $cashSessionId) {
            $locked = CollectorSettlement::lockForUpdate()->find($settlement->id);
            abort_if($locked->status !== 'submitted', 422);

            $locked->update([
                'status' => 'accepted',
                'reviewed_by' => $reviewerId,
                'reviewed_at' => now(),
                'cash_session_id' => $cashSessionId ?? $locked->cash_session_id,
            ]);

            // record cash inflow in receiving session
            if ($cashSessionId) {
                $session = CashSession::find($cashSessionId);
                if ($session && $session->status === 'open') {
                    app(CashMovementService::class)->record($session, [
                        'movement_type' => 'authorized_adjustment',
                        'direction' => 'inflow',
                        'amount' => $locked->delivered_amount,
                        'source_type' => 'collector_settlement',
                        'source_id' => $locked->id,
                        'description' => 'Rendición cobrador #'.$locked->collector_id,
                    ], $reviewerId);
                }
            }

            return $locked->fresh();
        });
    }

    public function reject(CollectorSettlement $settlement, int $reviewerId, string $reason): CollectorSettlement
    {
        abort_if($settlement->status !== 'submitted', 422);
        abort_if($reviewerId === $settlement->collector_id, 422);
        $settlement->update([
            'status' => 'rejected',
            'reviewed_by' => $reviewerId,
            'reviewed_at' => now(),
            'notes' => $reason,
        ]);
        // reverse custody outflow for the delivered amount
        CollectorCashMovement::create([
            'collector_id' => $settlement->collector_id,
            'movement_type' => 'adjustment',
            'direction' => 'inflow',
            'amount' => $settlement->delivered_amount,
            'description' => 'Reversión rendición '.$settlement->id,
            'recorded_at' => now(),
        ]);
        return $settlement->fresh();
    }
}