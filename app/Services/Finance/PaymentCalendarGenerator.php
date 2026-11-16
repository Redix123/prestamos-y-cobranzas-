<?php

namespace App\Services\Finance;

use Carbon\Carbon;

class PaymentCalendarGenerator
{
    /**
     * Generate payment dates.
     *
     * @return Carbon[]
     */
    public function generate(string $frequency, array $config, Carbon $startDate, int $installments): array
    {
        $dates = [];
        if ($frequency === 'daily') {
            $days = $config['days'] ?? [];
            $cursor = $startDate->copy()->startOfDay();
            // advance to first matching day >= startDate
            while (!in_array((int) $cursor->dayOfWeekIso, $days, true)) {
                $cursor->addDay();
            }
            while (count($dates) < $installments) {
                if (in_array((int) $cursor->dayOfWeekIso, $days, true)) {
                    $dates[] = $cursor->copy();
                }
                $cursor->addDay();
            }
        } elseif ($frequency === 'weekly') {
            $day = (int) ($config['day'] ?? 1);
            $cursor = $startDate->copy()->startOfDay();
            while ((int) $cursor->dayOfWeekIso !== $day) {
                $cursor->addDay();
            }
            for ($i = 0; $i < $installments; $i++) {
                $dates[] = $cursor->copy();
                $cursor->addWeek();
            }
        } else { // monthly
            $day = (int) ($config['day'] ?? 1);
            $cursor = $startDate->copy()->startOfDay();
            // first month
            $first = $this->monthlyDate($cursor->year, $cursor->month, $day);
            if ($first->lt($startDate)) {
                $first = $this->monthlyDate($cursor->year, $cursor->month + 1, $day);
            }
            $dates[] = $first;
            $y = $first->year;
            $m = $first->month;
            while (count($dates) < $installments) {
                $m++;
                if ($m > 12) { $m = 1; $y++; }
                $dates[] = $this->monthlyDate($y, $m, $day);
            }
        }
        return $dates;
    }

    private function monthlyDate(int $year, int $month, int $day): Carbon
    {
        $lastDay = Carbon::create($year, $month, 1)->endOfMonth()->day;
        $d = min($day, $lastDay);
        return Carbon::create($year, $month, $d)->startOfDay();
    }
}