<?php

namespace App\Services\Finance;

use Carbon\Carbon;

class AmortizationScheduleGenerator
{
    public const SCALE = 18;
    public const MONEY_SCALE = 2;

    public function __construct(
        private InterestCalculator $interest,
        private PaymentCalendarGenerator $calendar,
    ) {}

    /**
     * @return array{summary: array, rows: array}
     */
    public function generate(
        string $method,
        string $teaPercent,
        string $principal,
        int $installments,
        Carbon $startDate,
        array $calendarConfig,
        string $frequency,
    ): array {
        $dates = $this->calendar->generate($frequency, $calendarConfig, $startDate, $installments);

        // compute period days and rates
        $periods = [];
        $prev = $startDate->copy()->startOfDay();
        foreach ($dates as $d) {
            $days = $prev->diffInDays($d);
            if ($days <= 0) {
                $days = 1;
            }
            $rate = $this->interest->teaToPeriodRate($teaPercent, $days);
            $periods[] = ['date' => $d, 'days' => $days, 'rate' => $rate];
            $prev = $d->copy();
        }

        if ($method === 'french') {
            $rows = $this->french($principal, $periods);
        } else {
            $rows = $this->constantPrincipal($principal, $periods, $installments);
        }

        $totalInterest = '0';
        $totalPayment = '0';
        $totalPrincipal = '0';
        foreach ($rows as $r) {
            $totalInterest = bcadd($totalInterest, $r['interest'], self::MONEY_SCALE);
            $totalPayment = bcadd($totalPayment, $r['payment'], self::MONEY_SCALE);
            $totalPrincipal = bcadd($totalPrincipal, $r['principal'], self::MONEY_SCALE);
        }

        $summary = [
            'principal' => $principal,
            'tea' => $teaPercent,
            'frequency' => $frequency,
            'method' => $method,
            'installments' => $installments,
            'first_date' => $dates[0]->toDateString(),
            'last_date' => $dates[count($dates)-1]->toDateString(),
            'total_interest' => $totalInterest,
            'total_payment' => $totalPayment,
            'total_principal' => $totalPrincipal,
        ];

        return ['summary' => $summary, 'rows' => $rows];
    }

    private function french(string $principal, array $periods): array
    {
        $n = count($periods);
        // compute discount factors
        $prod = '1';
        $discounts = [];
        foreach ($periods as $p) {
            $onePlus = bcadd('1', $p['rate'], self::SCALE);
            $prod = bcmul($prod, $onePlus, self::SCALE);
            $df = bcdiv('1', $prod, self::SCALE);
            $discounts[] = $df;
        }
        $sumDf = '0';
        foreach ($discounts as $df) {
            $sumDf = bcadd($sumDf, $df, self::SCALE);
        }
        if (bccomp($sumDf, '0', self::SCALE) === 0) {
            $payment = bcdiv($principal, (string) $n, self::MONEY_SCALE);
        } else {
            $payment = bcdiv($principal, $sumDf, self::MONEY_SCALE);
        }

        $rows = [];
        $balance = $principal;
        foreach ($periods as $i => $p) {
            $interest = $this->interest->periodInterest($balance, $p['rate']);
            $interest = $this->round2($interest);
            $principalPart = bcsub($payment, $interest, self::MONEY_SCALE);
            // last installment adjustment
            if ($i === $n - 1) {
                $principalPart = $balance;
            }
            if (bccomp($principalPart, '0', self::MONEY_SCALE) < 0) {
                $principalPart = '0.00';
            }
            $paymentAdj = bcadd($principalPart, $interest, self::MONEY_SCALE);
            $newBalance = bcsub($balance, $principalPart, self::MONEY_SCALE);
            if ($i === $n - 1) {
                $newBalance = '0.00';
            }
            $rows[] = [
                'number' => $i + 1,
                'date' => $p['date']->toDateString(),
                'days' => $p['days'],
                'opening_balance' => $this->round2($balance),
                'rate' => $p['rate'],
                'interest' => $interest,
                'principal' => $this->round2($principalPart),
                'payment' => $this->round2($paymentAdj),
                'closing_balance' => $this->round2($newBalance),
            ];
            $balance = $newBalance;
        }
        // adjust last payment to close balance
        if (count($rows) > 0) {
            $last = count($rows) - 1;
            $rows[$last]['closing_balance'] = '0.00';
        }
        return $rows;
    }

    private function constantPrincipal(string $principal, array $periods, int $n): array
    {
        $basePrincipal = bcdiv($principal, (string) $n, self::MONEY_SCALE);
        $rows = [];
        $balance = $principal;
        $accumulated = '0.00';
        foreach ($periods as $i => $p) {
            if ($i === count($periods) - 1) {
                $principalPart = bcsub($principal, $accumulated, self::MONEY_SCALE);
            } else {
                $principalPart = $basePrincipal;
            }
            $interest = $this->interest->periodInterest($balance, $p['rate']);
            $interest = $this->round2($interest);
            $payment = bcadd($principalPart, $interest, self::MONEY_SCALE);
            $newBalance = bcsub($balance, $principalPart, self::MONEY_SCALE);
            if ($i === count($periods) - 1) {
                $newBalance = '0.00';
            }
            $rows[] = [
                'number' => $i + 1,
                'date' => $p['date']->toDateString(),
                'days' => $p['days'],
                'opening_balance' => $this->round2($balance),
                'rate' => $p['rate'],
                'interest' => $interest,
                'principal' => $this->round2($principalPart),
                'payment' => $this->round2($payment),
                'closing_balance' => $this->round2($newBalance),
            ];
            $balance = $newBalance;
            $accumulated = bcadd($accumulated, $principalPart, self::MONEY_SCALE);
        }
        return $rows;
    }

    private function round2(string $value): string
    {
        return bcadd($value, '0', self::MONEY_SCALE);
    }
}