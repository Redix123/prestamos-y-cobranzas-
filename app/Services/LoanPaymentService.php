<?php

namespace App\Services;

use App\Models\Loan;
use App\Models\LoanPayment;
use App\Models\LoanPaymentAllocation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class LoanPaymentService
{
    public function __construct(private LoanBalanceService $balance) {}

    public function pay(Loan $loan, array $data, int $actorId, bool $allowInProduction = false): LoanPayment
    {
        if (app()->environment('production') && !$allowInProduction && empty($data['allow_in_production'])) {
            throw new \RuntimeException('Pagos deshabilitados en producción.');
        }
        abort_if($loan->status !== 'active', 422, 'El crédito no está activo.');

        // idempotency
        $existing = LoanPayment::where('idempotency_key', $data['idempotency_key'])->first();
        if ($existing) {
            if (bccomp((string) $existing->amount, (string) $data['amount'], 2) !== 0) {
                throw new \RuntimeException('Conflicto: clave de idempotencia con datos diferentes.');
            }
            return $existing;
        }

        $amount = (string) $data['amount'];
        if (bccomp($amount, '0', 2) <= 0) {
            throw new \InvalidArgumentException('El importe debe ser mayor que cero.');
        }

        return DB::transaction(function () use ($loan, $data, $actorId, $amount) {
            $lockedLoan = Loan::lockForUpdate()->find($loan->id);
            abort_if($lockedLoan->status !== 'active', 422);

            $paymentType = $data['payment_type'] ?? 'scheduled';
            $paid = $this->balance->paidByInstallment($lockedLoan);
            $sv = $lockedLoan->activeSchedule;
            $allInst = $sv ? $sv->installments()->orderBy('installment_number')->get() : collect();

            if ($paymentType === 'scheduled') {
                $targets = $allInst->filter(function ($inst) use ($paid) {
                    $rem = $this->balance->installmentRemaining($inst, $paid);
                    return bccomp($rem['total'], '0', 2) > 0 && $inst->due_date <= now()->toDateString();
                })->values();
            } elseif ($paymentType === 'advance') {
                // allocate to principal of unpaid installments, last first
                $targets = $allInst->filter(function ($inst) use ($paid) {
                    $rem = $this->balance->installmentRemaining($inst, $paid);
                    return bccomp($rem['principal'], '0', 2) > 0;
                })->sortByDesc('installment_number')->values();
            } else { // full_settlement
                $targets = $allInst->filter(function ($inst) use ($paid) {
                    $rem = $this->balance->installmentRemaining($inst, $paid);
                    return bccomp($rem['total'], '0', 2) > 0;
                })->values();
            }

            $remaining = $amount;
            $allocations = [];

            foreach ($targets as $inst) {
                if (bccomp($remaining, '0', 2) <= 0) break;
                $rem = $this->balance->installmentRemaining($inst, $paid);
                if ($paymentType === 'advance') {
                    $payP = bccomp($remaining, $rem['principal'], 2) >= 0 ? $rem['principal'] : $remaining;
                    $remaining = bcsub($remaining, $payP, 2);
                    if (!isset($allocations[$inst->id])) $allocations[$inst->id] = ['principal' => '0.00', 'interest' => '0.00'];
                    $allocations[$inst->id]['principal'] = bcadd($allocations[$inst->id]['principal'], $payP, 2);
                } else {
                    $payI = bccomp($remaining, $rem['interest'], 2) >= 0 ? $rem['interest'] : $remaining;
                    $remaining = bcsub($remaining, $payI, 2);
                    $payP = bccomp($remaining, $rem['principal'], 2) >= 0 ? $rem['principal'] : $remaining;
                    $remaining = bcsub($remaining, $payP, 2);
                    if (!isset($allocations[$inst->id])) $allocations[$inst->id] = ['principal' => '0.00', 'interest' => '0.00'];
                    $allocations[$inst->id]['interest'] = bcadd($allocations[$inst->id]['interest'], $payI, 2);
                    $allocations[$inst->id]['principal'] = bcadd($allocations[$inst->id]['principal'], $payP, 2);
                }
            }

            if (bccomp($remaining, '0', 2) > 0) {
                throw new \RuntimeException('El importe supera las obligaciones elegibles.');
            }

            $paymentNumber = $this->generateNumber();
            $payment = LoanPayment::create([
                'loan_id' => $lockedLoan->id,
                'payment_number' => $paymentNumber,
                'operation_uuid' => (string) Str::uuid(),
                'idempotency_key' => $data['idempotency_key'],
                'amount' => $amount,
                'payment_type' => $paymentType,
                'payment_method' => $data['payment_method'] ?? 'cash',
                'external_reference' => $data['external_reference'] ?? null,
                'effective_date' => $data['effective_date'] ?? now()->toDateString(),
                'recorded_at' => now(),
                'status' => 'posted',
                'recorded_by' => $actorId,
            ]);

            foreach ($allocations as $instId => $a) {
                if (bccomp($a['interest'], '0', 2) > 0) {
                    LoanPaymentAllocation::create([
                        'loan_payment_id' => $payment->id,
                        'loan_installment_id' => $instId,
                        'allocation_type' => 'compensatory_interest',
                        'amount' => $a['interest'],
                    ]);
                }
                if (bccomp($a['principal'], '0', 2) > 0) {
                    LoanPaymentAllocation::create([
                        'loan_payment_id' => $payment->id,
                        'loan_installment_id' => $instId,
                        'allocation_type' => 'principal',
                        'amount' => $a['principal'],
                    ]);
                }
            }

            \App\Models\LoanEvent::create([
                'loan_id' => $lockedLoan->id,
                'actor_id' => $actorId,
                'event_type' => 'payment_posted',
                'metadata' => ['amount' => $amount, 'payment_number' => $paymentNumber],
                'created_at' => now(),
            ]);

            if (!empty($data['cash_session_id']) && ($data['payment_method'] ?? 'cash') === 'cash') {
                $session = \App\Models\CashSession::find($data['cash_session_id']);
                if ($session && $session->status === 'open') {
                    app(\App\Services\CashMovementService::class)->record($session, [
                        'movement_type' => 'loan_payment',
                        'direction' => 'inflow',
                        'amount' => $amount,
                        'source_type' => 'loan_payment',
                        'source_id' => $payment->id,
                        'description' => 'Pago '.$paymentNumber,
                        'operation_uuid' => $payment->operation_uuid,
                    ], $actorId);
                }
            }

            if (bccomp($this->balance->totalPending($lockedLoan->fresh()), '0', 2) === 0) {
                $lockedLoan->update(['status' => 'closed']);
            }

            return $payment->fresh();
        });
    }

    private function generateNumber(): string
    {
        $last = LoanPayment::orderByDesc('id')->value('payment_number');
        $num = 0;
        if ($last && preg_match('/PAY-(\d+)/', $last, $m)) {
            $num = (int) $m[1];
        }
        return 'PAY-'.str_pad((string) ($num + 1), 6, '0', STR_PAD_LEFT);
    }
}