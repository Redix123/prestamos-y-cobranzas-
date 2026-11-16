<?php

namespace App\Services;

use App\Models\CashSession;
use Illuminate\Support\Facades\DB;

class CashBalanceService
{
    public function expected(CashSession $session): string
    {
        $total = (string) $session->opening_amount;
        foreach ($session->movements as $m) {
            if ($m->direction === 'inflow') {
                $total = bcadd($total, (string) $m->amount, 2);
            } else {
                $total = bcsub($total, (string) $m->amount, 2);
            }
        }
        return $total;
    }
}