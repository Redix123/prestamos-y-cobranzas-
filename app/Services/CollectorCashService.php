<?php

namespace App\Services;

use App\Models\CollectorCashMovement;
use App\Models\LoanPayment;
use Illuminate\Support\Facades\DB;

class CollectorCashService
{
    public function recordReceipt(int $collectorId, LoanPayment $payment): CollectorCashMovement
    {
        // idempotency by payment
        $existing = CollectorCashMovement::where('loan_payment_id', $payment->id)->where('movement_type', 'receipt')->first();
        if ($existing) return $existing;

        return CollectorCashMovement::create([
            'collector_id' => $collectorId,
            'loan_payment_id' => $payment->id,
            'movement_type' => 'receipt',
            'direction' => 'inflow',
            'amount' => $payment->amount,
            'description' => 'Cobro '.$payment->payment_number,
            'recorded_at' => now(),
        ]);
    }

    public function custodyBalance(int $collectorId): string
    {
        $total = '0.00';
        foreach (CollectorCashMovement::where('collector_id', $collectorId)->get() as $m) {
            if ($m->direction === 'inflow') {
                $total = bcadd($total, (string) $m->amount, 2);
            } else {
                $total = bcsub($total, (string) $m->amount, 2);
            }
        }
        return $total;
    }
}