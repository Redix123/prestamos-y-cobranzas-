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

            $reversal = LoanPaymentReversal::create([
                'loan_payment_id' => $locked->id,
                'operation_uuid' => (string) Str::uuid(),
                'reason' => $reason,
                'authorized_by' => $authorizedBy,
                'reversed_by' => $reversedBy,
                'reversed_at' => now(),
            ]);
            $locked->update(['status' => 'reversed', 'reversed_at' => now()]);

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