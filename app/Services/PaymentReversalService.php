<?php

namespace App\Services;

use App\Models\LoanPayment;
use App\Models\LoanPaymentReversal;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PaymentReversalService
{
    public function reverse(LoanPayment $payment, string $reason, int $authorizedBy, int $reversedBy): LoanPaymentReversal
    {
        abort_if($payment->status !== 'posted', 422, 'Solo se pueden revertir pagos confirmados.');

        return DB::transaction(function () use ($payment, $reason, $authorizedBy, $reversedBy) {
            $locked = LoanPayment::lockForUpdate()->find($payment->id);
            abort_if($locked->status !== 'posted', 422);

            // Check if collector receipt is already in a settlement
            $collectorMov = \App\Models\CollectorCashMovement::where('loan_payment_id', $locked->id)
                ->where('movement_type', 'receipt')
                ->first();
            if ($collectorMov) {
                $settled = \App\Models\CollectorSettlementItem::where('collector_cash_movement_id', $collectorMov->id)
                    ->whereHas('settlement', fn ($q) => $q->whereIn('status', ['submitted', 'accepted']))
                    ->exists();
                if ($settled) {
                    throw new \RuntimeException('No se puede revertir un pago incluido en una rendición.');
                }
                \App\Models\CollectorCashMovement::create([
                    'collector_id' => $collectorMov->collector_id,
                    'loan_payment_id' => $locked->id,
                    'movement_type' => 'adjustment',
                    'direction' => 'outflow',
                    'amount' => $locked->amount,
                    'description' => 'Reversión '.$locked->payment_number,
                    'recorded_at' => now(),
                ]);
            }

            // Check if there is a cash box movement
            $cashMov = \App\Models\CashMovement::where('source_type', 'loan_payment')
                ->where('source_id', $locked->id)
                ->where('movement_type', 'loan_payment')
                ->first();
            if ($cashMov) {
                if ($cashMov->session->status !== 'open') {
                    throw new \RuntimeException('No se puede revertir un pago de una sesión de caja cerrada.');
                }
                app(CashMovementService::class)->reverse($cashMov, $reversedBy, $reason);
            }

            $reversal = LoanPaymentReversal::create([
                'loan_payment_id' => $locked->id,
                'operation_uuid' => (string) Str::uuid(),
                'reason' => $reason,
                'authorized_by' => $authorizedBy,
                'reversed_by' => $reversedBy,
                'reversed_at' => now(),
            ]);
            $locked->update(['status' => 'reversed', 'reversed_at' => now()]);

            $loan = $locked->loan;
            if ($loan && $loan->status === 'closed') {
                $loan->update(['status' => 'active']);
            }

            \App\Models\LoanEvent::create([
                'loan_id' => $locked->loan_id,
                'actor_id' => $reversedBy,
                'event_type' => 'payment_reversed',
                'metadata' => ['payment_number' => $locked->payment_number, 'reason' => $reason],
                'created_at' => now(),
            ]);

            return $reversal;
        });
    }
}