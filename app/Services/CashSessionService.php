<?php

namespace App\Services;

use App\Models\CashBox;
use App\Models\CashSession;
use Illuminate\Support\Facades\DB;

class CashSessionService
{
    public function open(CashBox $box, float|string $openingAmount, int $actorId): CashSession
    {
        abort_if($box->status !== 'active', 422, 'La caja no está activa.');

        return DB::transaction(function () use ($box, $openingAmount, $actorId) {
            $locked = CashBox::lockForUpdate()->find($box->id);
            $existing = CashSession::where('cash_box_id', $locked->id)->where('status', 'open')->first();
            if ($existing) {
                throw new \RuntimeException('Ya existe una sesión abierta para esta caja.');
            }
            $session = CashSession::create([
                'cash_box_id' => $locked->id,
                'opened_by' => $actorId,
                'opened_at' => now(),
                'opening_amount' => $openingAmount,
                'status' => 'open',
            ]);
            return $session->fresh();
        });
    }

    public function close(CashSession $session, string $countedAmount, ?string $notes, int $actorId): CashSession
    {
        abort_if($session->status !== 'open', 422, 'La sesión ya está cerrada.');

        return DB::transaction(function () use ($session, $countedAmount, $notes, $actorId) {
            $locked = CashSession::lockForUpdate()->find($session->id);
            abort_if($locked->status !== 'open', 422);

            $expected = app(CashBalanceService::class)->expected($locked);
            $diff = bcsub($countedAmount, $expected, 2);
            if (bccomp($diff, '0', 2) !== 0 && empty(trim((string) $notes))) {
                throw new \InvalidArgumentException('Las observaciones son obligatorias cuando existe diferencia de arqueo.');
            }

            $locked->update([
                'status' => 'closed',
                'closed_by' => $actorId,
                'closed_at' => now(),
                'expected_closing_amount' => $expected,
                'counted_closing_amount' => $countedAmount,
                'difference_amount' => $diff,
                'closing_notes' => $notes,
            ]);

            \App\Models\CashCount::create([
                'cash_session_id' => $locked->id,
                'counted_by' => $actorId,
                'counted_at' => now(),
                'counted_amount' => $countedAmount,
                'notes' => $notes,
            ]);

            return $locked->fresh();
        });
    }
}