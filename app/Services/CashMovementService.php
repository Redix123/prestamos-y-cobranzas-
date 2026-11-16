<?php

namespace App\Services;

use App\Models\CashMovement;
use App\Models\CashSession;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CashMovementService
{
    public function record(CashSession $session, array $data, int $actorId): CashMovement
    {
        abort_if($session->status !== 'open', 422, 'La sesión está cerrada.');
        // idempotency by operation_uuid if provided
        if (!empty($data['operation_uuid'])) {
            $existing = CashMovement::where('operation_uuid', $data['operation_uuid'])->first();
            if ($existing) return $existing;
        }
        // dedup by source
        if (!empty($data['source_type']) && isset($data['source_id'])) {
            $existing = CashMovement::where('source_type', $data['source_type'])
                ->where('source_id', $data['source_id'])
                ->where('movement_type', $data['movement_type'])
                ->first();
            if ($existing) return $existing;
        }

        $number = $this->generateNumber();
        return CashMovement::create([
            'cash_session_id' => $session->id,
            'operation_uuid' => $data['operation_uuid'] ?? (string) Str::uuid(),
            'movement_number' => $number,
            'movement_type' => $data['movement_type'],
            'direction' => $data['direction'],
            'amount' => $data['amount'],
            'source_type' => $data['source_type'] ?? null,
            'source_id' => $data['source_id'] ?? null,
            'description' => $data['description'] ?? null,
            'recorded_by' => $actorId,
            'recorded_at' => now(),
            'reversal_of_id' => $data['reversal_of_id'] ?? null,
        ]);
    }

    public function reverse(CashMovement $movement, int $actorId, string $reason): CashMovement
    {
        $session = $movement->session;
        abort_if($session->status !== 'open', 422, 'La sesión está cerrada.');
        $direction = $movement->direction === 'inflow' ? 'outflow' : 'inflow';
        return $this->record($session, [
            'movement_type' => 'reversal',
            'direction' => $direction,
            'amount' => $movement->amount,
            'source_type' => 'cash_movement',
            'source_id' => $movement->id,
            'description' => 'Reversión: '.$reason,
            'reversal_of_id' => $movement->id,
        ], $actorId);
    }

    private function generateNumber(): string
    {
        $last = CashMovement::orderByDesc('id')->value('movement_number');
        $num = 0;
        if ($last && preg_match('/CM-(\d+)/', $last, $m)) {
            $num = (int) $m[1];
        }
        return 'CM-'.str_pad((string) ($num + 1), 6, '0', STR_PAD_LEFT);
    }
}