<?php

namespace App\Services;

use App\Models\LoanApplication;
use App\Models\LoanDecision;
use Illuminate\Support\Facades\DB;

class LoanApprovalService
{
    public function approve(LoanApplication $app, array $data, int $actorId): LoanDecision
    {
        abort_if($app->status !== 'under_review', 422, 'La solicitud no está en evaluación.');
        // prevent self-approval
        if ($app->created_by === $actorId) {
            throw new \RuntimeException('No puede aprobar su propia solicitud.');
        }
        // check existing decision
        if ($app->decisions()->where('decision', 'approved')->exists()) {
            throw new \RuntimeException('La solicitud ya fue aprobada.');
        }

        return DB::transaction(function () use ($app, $data, $actorId) {
            $decision = LoanDecision::create([
                'loan_application_id' => $app->id,
                'actor_id' => $actorId,
                'decision' => 'approved',
                'approved_amount' => $data['approved_amount'],
                'approved_installments' => $data['approved_installments'],
                'reason' => $data['reason'] ?? null,
                'decided_at' => now(),
            ]);
            $app->update(['status' => 'approved']);
            return $decision;
        });
    }

    public function reject(LoanApplication $app, string $reason, int $actorId): LoanDecision
    {
        abort_if(!in_array($app->status, ['submitted','under_review'], true), 422, 'No se puede rechazar en este estado.');
        if ($app->created_by === $actorId) {
            throw new \RuntimeException('No puede rechazar su propia solicitud.');
        }

        return DB::transaction(function () use ($app, $reason, $actorId) {
            $decision = LoanDecision::create([
                'loan_application_id' => $app->id,
                'actor_id' => $actorId,
                'decision' => 'rejected',
                'reason' => $reason,
                'decided_at' => now(),
            ]);
            $app->update(['status' => 'rejected']);
            return $decision;
        });
    }
}