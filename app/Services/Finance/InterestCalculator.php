<?php

namespace App\Services\Finance;

class InterestCalculator
{
    public const SCALE = 18;

    public function teaToPeriodRate(string $teaPercent, int $days): string
    {
        if (bccomp($teaPercent, '0', self::SCALE) <= 0) {
            return '0';
        }
        $tea = bcdiv($teaPercent, '100', self::SCALE);
        $base = bcadd('1', $tea, self::SCALE);
        $exp = $days / 365;
        $factor = pow((float) $base, $exp);
        $rate = (string) ($factor - 1.0);
        return $this->format($rate, self::SCALE);
    }

    public function periodInterest(string $balance, string $rate): string
    {
        return bcmul($balance, $rate, self::SCALE);
    }

    private function format(string $value, int $scale): string
    {
        if (str_contains($value, 'E') || str_contains($value, 'e')) {
            $value = sprintf('%.18f', (float) $value);
        }
        return bcadd($value, '0', $scale);
    }
}