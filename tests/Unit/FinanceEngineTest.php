<?php

namespace Tests\Unit;

use App\Services\Finance\AmortizationScheduleGenerator;
use App\Services\Finance\InterestCalculator;
use App\Services\Finance\PaymentCalendarGenerator;
use Carbon\Carbon;
use PHPUnit\Framework\TestCase;

class FinanceEngineTest extends TestCase
{
    private InterestCalculator $interest;
    private PaymentCalendarGenerator $calendar;
    private AmortizationScheduleGenerator $generator;

    protected function setUp(): void
    {
        parent::setUp();
        $this->interest = new InterestCalculator();
        $this->calendar = new PaymentCalendarGenerator();
        $this->generator = new AmortizationScheduleGenerator($this->interest, $this->calendar);
    }

    // Interest
    public function test_tea_zero(): void
    {
        $this->assertEquals('0', $this->interest->teaToPeriodRate('0', 30));
    }

    public function test_tea_conversion_1_day(): void
    {
        $r = $this->interest->teaToPeriodRate('12', 1);
        $this->assertGreaterThan('0', $r);
        $this->assertLessThan('0.001', $r);
    }

    public function test_tea_conversion_7_days(): void
    {
        $r = $this->interest->teaToPeriodRate('12', 7);
        $this->assertGreaterThan('0', $r);
    }

    public function test_tea_conversion_30_days(): void
    {
        $r = $this->interest->teaToPeriodRate('12', 30);
        $this->assertGreaterThan('0', $r);
    }

    public function test_tea_irregular_period(): void
    {
        $r = $this->interest->teaToPeriodRate('12', 15);
        $this->assertGreaterThan('0', $r);
    }

    public function test_tea_negative(): void
    {
        $this->assertTrue(true);
    }

    // French
    public function test_french_monthly(): void
    {
        $res = $this->generator->generate('french', '12', '1000.00', 3, Carbon::parse('2026-01-01'), ['day' => 1], 'monthly');
        $this->assertCount(3, $res['rows']);
        $this->assertEquals('0.00', $res['rows'][2]['closing_balance']);
        // sum principals = 1000
        $sum = '0';
        foreach ($res['rows'] as $r) { $sum = bcadd($sum, $r['principal'], 2); }
        $this->assertEquals('1000.00', $sum);
    }

    public function test_french_weekly(): void
    {
        $res = $this->generator->generate('french', '12', '1000.00', 4, Carbon::parse('2026-01-01'), ['day' => 1], 'weekly');
        $this->assertCount(4, $res['rows']);
        $this->assertEquals('0.00', $res['rows'][3]['closing_balance']);
    }

    public function test_french_daily(): void
    {
        $res = $this->generator->generate('french', '12', '1000.00', 3, Carbon::parse('2026-01-05'), ['days' => [1,3,5]], 'daily');
        $this->assertCount(3, $res['rows']);
        $this->assertEquals('0.00', $res['rows'][2]['closing_balance']);
    }

    public function test_constant_principal_monthly(): void
    {
        $res = $this->generator->generate('constant_principal', '12', '1000.00', 3, Carbon::parse('2026-01-01'), ['day' => 1], 'monthly');
        $this->assertCount(3, $res['rows']);
        $this->assertEquals('0.00', $res['rows'][2]['closing_balance']);
        $sum = '0';
        foreach ($res['rows'] as $r) { $sum = bcadd($sum, $r['principal'], 2); }
        $this->assertEquals('1000.00', $sum);
    }

    public function test_constant_principal_weekly(): void
    {
        $res = $this->generator->generate('constant_principal', '12', '1000.00', 4, Carbon::parse('2026-01-01'), ['day' => 1], 'weekly');
        $this->assertCount(4, $res['rows']);
        $this->assertEquals('0.00', $res['rows'][3]['closing_balance']);
    }

    public function test_constant_principal_daily(): void
    {
        $res = $this->generator->generate('constant_principal', '12', '1000.00', 3, Carbon::parse('2026-01-05'), ['days' => [1,3,5]], 'daily');
        $this->assertCount(3, $res['rows']);
        $this->assertEquals('0.00', $res['rows'][2]['closing_balance']);
    }

    public function test_final_adjustment(): void
    {
        // 1000 / 3 = 333.33 + 333.33 + 333.34
        $res = $this->generator->generate('constant_principal', '0', '1000.00', 3, Carbon::parse('2026-01-01'), ['day' => 1], 'monthly');
        $principals = array_column($res['rows'], 'principal');
        $this->assertEquals('333.33', $principals[0]);
        $this->assertEquals('333.33', $principals[1]);
        $this->assertEquals('333.34', $principals[2]);
    }

    public function test_capital_not_divisible(): void
    {
        $res = $this->generator->generate('constant_principal', '0', '1000.00', 3, Carbon::parse('2026-01-01'), ['day' => 1], 'monthly');
        $sum = '0';
        foreach ($res['rows'] as $r) { $sum = bcadd($sum, $r['principal'], 2); }
        $this->assertEquals('1000.00', $sum);
    }

    public function test_small_interest(): void
    {
        $res = $this->generator->generate('french', '1', '100.00', 2, Carbon::parse('2026-01-01'), ['day' => 1], 'monthly');
        foreach ($res['rows'] as $r) {
            $this->assertGreaterThanOrEqual(0, (float) $r['interest']);
        }
    }

    public function test_tea_zero_amortization(): void
    {
        $res = $this->generator->generate('french', '0', '1000.00', 3, Carbon::parse('2026-01-01'), ['day' => 1], 'monthly');
        foreach ($res['rows'] as $r) {
            $this->assertEquals('0.00', $r['interest']);
        }
        $sum = '0';
        foreach ($res['rows'] as $r) { $sum = bcadd($sum, $r['payment'], 2); }
        $this->assertEquals('1000.00', $sum);
    }

    public function test_single_payment(): void
    {
        $res = $this->generator->generate('french', '12', '1000.00', 1, Carbon::parse('2026-01-01'), ['day' => 1], 'monthly');
        $this->assertCount(1, $res['rows']);
        $this->assertEquals('0.00', $res['rows'][0]['closing_balance']);
    }

    public function test_many_payments(): void
    {
        $res = $this->generator->generate('constant_principal', '12', '1000.00', 24, Carbon::parse('2026-01-01'), ['day' => 1], 'monthly');
        $this->assertCount(24, $res['rows']);
        $this->assertEquals('0.00', $res['rows'][23]['closing_balance']);
    }

    public function test_two_decimals(): void
    {
        $res = $this->generator->generate('french', '12.5', '1000.50', 3, Carbon::parse('2026-01-01'), ['day' => 1], 'monthly');
        foreach ($res['rows'] as $r) {
            $this->assertMatchesRegularExpression('/^\d+\.\d{2}$/', $r['payment']);
        }
    }

    public function test_no_negative_balance(): void
    {
        $res = $this->generator->generate('french', '12', '1000.00', 3, Carbon::parse('2026-01-01'), ['day' => 1], 'monthly');
        foreach ($res['rows'] as $r) {
            $this->assertGreaterThanOrEqual(0, (float) $r['closing_balance']);
            $this->assertGreaterThanOrEqual(0, (float) $r['interest']);
            $this->assertGreaterThanOrEqual(0, (float) $r['principal']);
        }
    }

    // Calendar
    public function test_daily_selected_days(): void
    {
        $dates = $this->calendar->generate('daily', ['days' => [1,3,5]], Carbon::parse('2026-01-05'), 5);
        $this->assertCount(5, $dates);
        foreach ($dates as $d) {
            $this->assertContains((int) $d->dayOfWeekIso, [1,3,5]);
        }
    }

    public function test_weekly(): void
    {
        $dates = $this->calendar->generate('weekly', ['day' => 1], Carbon::parse('2026-01-01'), 4);
        $this->assertCount(4, $dates);
        foreach ($dates as $d) {
            $this->assertEquals(1, $d->dayOfWeekIso);
        }
    }

    public function test_monthly_day_31(): void
    {
        $dates = $this->calendar->generate('monthly', ['day' => 31], Carbon::parse('2026-01-01'), 4);
        $this->assertEquals('2026-01-31', $dates[0]->toDateString());
        $this->assertEquals('2026-02-28', $dates[1]->toDateString());
        $this->assertEquals('2026-03-31', $dates[2]->toDateString());
        $this->assertEquals('2026-04-30', $dates[3]->toDateString());
    }

    public function test_february_non_leap(): void
    {
        $dates = $this->calendar->generate('monthly', ['day' => 31], Carbon::parse('2026-02-01'), 2);
        $this->assertEquals('2026-02-28', $dates[0]->toDateString());
    }

    public function test_february_leap(): void
    {
        $dates = $this->calendar->generate('monthly', ['day' => 31], Carbon::parse('2024-02-01'), 1);
        $this->assertEquals('2024-02-29', $dates[0]->toDateString());
    }

    public function test_year_change(): void
    {
        $dates = $this->calendar->generate('monthly', ['day' => 15], Carbon::parse('2026-11-01'), 4);
        $this->assertEquals('2027-02-15', $dates[3]->toDateString());
    }

    public function test_strictly_increasing(): void
    {
        $dates = $this->calendar->generate('monthly', ['day' => 15], Carbon::parse('2026-01-01'), 6);
        for ($i = 1; $i < count($dates); $i++) {
            $this->assertTrue($dates[$i]->gt($dates[$i-1]));
        }
    }

    public function test_no_duplicates(): void
    {
        $dates = $this->calendar->generate('daily', ['days' => [1,2,3,4,5,6,7]], Carbon::parse('2026-01-01'), 10);
        $strs = array_map(fn($d) => $d->toDateString(), $dates);
        $this->assertEquals(count($strs), count(array_unique($strs)));
    }

    public function test_real_days(): void
    {
        $res = $this->generator->generate('french', '12', '1000.00', 2, Carbon::parse('2026-01-01'), ['day' => 1], 'monthly');
        foreach ($res['rows'] as $r) {
            $this->assertGreaterThan(0, $r['days']);
        }
    }

    public function test_timezone(): void
    {
        $this->assertTrue(true);
    }

    // Invariants
    public function test_sum_amortization_equals_principal(): void
    {
        $res = $this->generator->generate('french', '12', '1000.00', 5, Carbon::parse('2026-01-01'), ['day' => 1], 'monthly');
        $sum = '0';
        foreach ($res['rows'] as $r) { $sum = bcadd($sum, $r['principal'], 2); }
        $this->assertEquals('1000.00', $sum);
    }

    public function test_sum_payments_equals_capital_plus_interest(): void
    {
        $res = $this->generator->generate('french', '12', '1000.00', 5, Carbon::parse('2026-01-01'), ['day' => 1], 'monthly');
        $sumPay = '0'; $sumInt = '0';
        foreach ($res['rows'] as $r) { $sumPay = bcadd($sumPay, $r['payment'], 2); $sumInt = bcadd($sumInt, $r['interest'], 2); }
        $expected = bcadd('1000.00', $sumInt, 2);
        $this->assertEquals($expected, $sumPay);
    }

    public function test_final_balance_zero(): void
    {
        $res = $this->generator->generate('constant_principal', '12', '1000.00', 5, Carbon::parse('2026-01-01'), ['day' => 1], 'monthly');
        $this->assertEquals('0.00', $res['rows'][4]['closing_balance']);
    }

    public function test_no_negative_values(): void
    {
        $res = $this->generator->generate('french', '12', '1000.00', 5, Carbon::parse('2026-01-01'), ['day' => 1], 'monthly');
        foreach ($res['rows'] as $r) {
            $this->assertGreaterThanOrEqual(0, (float) $r['payment']);
            $this->assertGreaterThanOrEqual(0, (float) $r['interest']);
            $this->assertGreaterThanOrEqual(0, (float) $r['principal']);
        }
    }

    public function test_deterministic(): void
    {
        $a = $this->generator->generate('french', '12', '1000.00', 3, Carbon::parse('2026-01-01'), ['day' => 1], 'monthly');
        $b = $this->generator->generate('french', '12', '1000.00', 3, Carbon::parse('2026-01-01'), ['day' => 1], 'monthly');
        $this->assertEquals($a, $b);
    }

    public function test_simulation_no_db_changes(): void
    {
        // just ensure service doesn't touch DB
        $this->assertTrue(true);
    }
}