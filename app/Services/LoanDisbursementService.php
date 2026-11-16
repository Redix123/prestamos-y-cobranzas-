<?php

namespace App\Services;

use App\Models\Loan;
use App\Models\LoanDisbursement;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class LoanDisbursementService
{
    public function prepare(Loan $loan, array $data, int $actorId): LoanDisbursement
    {
        abort_if($loan->status !== 'pending_disbursement', 422, 'El crédito no está pendiente de desembolso.');
        if (LoanDisbursement::where('loan_id', $loan->id)->where('status', 'confirmed')->exists()) {
            throw new \RuntimeException('Ya existe un desembolso confirmado.');
        }

        return DB::transaction(function () use ($loan, $data, $actorId) {
            $disb = LoanDisbursement::create([
                'loan_id' => $loan->id,
                'operation_uuid' => (string) Str::uuid(),
                'idempotency_key' => $data['idempotency_key'],
                'amount' => $data['amount'],
                'method' => $data['method'] ?? 'cash',
                'external_reference' => $data['external_reference'] ?? null,
                'evidence_path' => $data['evidence_path'] ?? null,
                'status' => 'pending',
                'recorded_by' => $actorId,
                'recorded_at' => now(),
            ]);
            \App\Models\LoanEvent::create([
                'loan_id' => $loan->id,
                'actor_id' => $actorId,
                'event_type' => 'disbursement_prepared',
                'metadata' => ['amount' => $data['amount']],
                'created_at' => now(),
            ]);
            return $disb;
        });
    }

    public function confirm(LoanDisbursement $disb, int $actorId, bool $allowInProduction = false, ?int $cashSessionId = null): LoanDisbursement
    {
        $loan = $disb->loan;
        // production guard: disabled unless explicitly allowed
        if (app()->environment('production') && !$allowInProduction) {
            throw new \RuntimeException('Desembolsos deshabilitados en producción.');
        }

        return DB::transaction(function () use ($disb, $loan, $actorId, $cashSessionId) {
            $locked = LoanDisbursement::lockForUpdate()->find($disb->id);
            abort_if($locked->status !== 'pending', 422, 'El desembolso no está pendiente.');
            if (LoanDisbursement::where('loan_id', $loan->id)->where('status', 'confirmed')->where('id', '!=', $disb->id)->exists()) {
                throw new \RuntimeException('Ya existe un desembolso confirmado.');
            }

            $locked->update([
                'status' => 'confirmed',
                'confirmed_by' => $actorId,
                'confirmed_at' => now(),
            ]);
            $loan->update([
                'status' => 'active',
                'disbursed_at' => now(),
            ]);

            \App\Models\LoanEvent::create([
                'loan_id' => $loan->id,
                'actor_id' => $actorId,
                'event_type' => 'disbursement_confirmed',
                'metadata' => ['amount' => (string) $locked->amount, 'demo' => true],
                'created_at' => now(),
            ]);

            if ($cashSessionId && $locked->method === 'cash') {
                $session = \App\Models\CashSession::find($cashSessionId);
                if ($session && $session->status === 'open') {
                    app(\App\Services\CashMovementService::class)->record($session, [
                        'movement_type' => 'loan_disbursement',
                        'direction' => 'outflow',
                        'amount' => $locked->amount,
                        'source_type' => 'loan_disbursement',
                        'source_id' => $locked->id,
                        'description' => 'Desembolso '.$loan->loan_number,
                    ], $actorId);
                }
            }

            return $locked->fresh();
        });
    }
}