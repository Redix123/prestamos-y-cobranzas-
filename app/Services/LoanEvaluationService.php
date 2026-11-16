<?php

namespace App\Services;

use App\Models\LoanApplication;
use App\Models\LoanEvaluation;
use Illuminate\Support\Facades\DB;

class LoanEvaluationService
{
    public function evaluate(LoanApplication $app, array $data, int $actorId): LoanEvaluation
    {
        abort_if(!in_array($app->status, ['submitted','under_review'], true), 422, 'La solicitud no está en revisión.');

        return DB::transaction(function () use ($app, $data, $actorId) {
            $capacity = bcsub(bcsub((string) $data['declared_monthly_income'], (string) $data['declared_monthly_expenses'], 2), (string) $data['existing_monthly_obligations'], 2);

            if ($app->status === 'submitted') {
                $app->update(['status' => 'under_review']);
            }

            return LoanEvaluation::create([
                'loan_application_id' => $app->id,
                'evaluator_id' => $actorId,
                'declared_monthly_income' => $data['declared_monthly_income'],
                'declared_monthly_expenses' => $data['declared_monthly_expenses'],
                'existing_monthly_obligations' => $data['existing_monthly_obligations'],
                'estimated_payment_capacity' => $capacity,
                'recommendation' => $data['recommendation'],
                'observations' => $data['observations'] ?? null,
                'evaluated_at' => now(),
            ]);
        });
    }
}