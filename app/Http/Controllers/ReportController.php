<?php

namespace App\Http\Controllers;

use App\Models\CashMovement;
use App\Models\Loan;
use App\Services\LoanBalanceService;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public static function sanitizeCsvCell(?string $value): string
    {
        if ($value === null || $value === '') {
            return '';
        }
        if (in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'".$value;
        }
        return $value;
    }

    public function portfolioCsv(Request $request)
    {
        abort_unless($request->user()?->can('reports.portfolio'), 403);
        $filename = 'cartera_'.now()->format('Ymd_His').'.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ];
        $bs = app(LoanBalanceService::class);
        $callback = function () use ($bs) {
            $out = fopen('php://output', 'w');
            // BOM for Excel
            fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($out, ['Código','Cliente','Producto','Capital original','Capital pendiente','Estado','Desembolso','Entorno'], ';');
            foreach (Loan::with(['customer','version.product','activeSchedule.installments','payments.allocations'])->lazy(200) as $l) {
                $pending = $bs->capitalPending($l);
                fputcsv($out, [
                    self::sanitizeCsvCell($l->loan_number),
                    self::sanitizeCsvCell($l->customer?->full_name),
                    self::sanitizeCsvCell($l->version?->product?->name),
                    number_format((float) $l->principal_amount, 2, '.', ''),
                    number_format((float) $pending, 2, '.', ''),
                    self::sanitizeCsvCell($l->status),
                    $l->disbursed_at?->format('d/m/Y') ?? '',
                    'DEMO',
                ], ';');
            }
            fclose($out);
        };
        return response()->stream($callback, 200, $headers);
    }

    public function treasuryCsv(Request $request)
    {
        abort_unless($request->user()?->can('reports.treasury'), 403);
        $filename = 'tesoreria_'.now()->format('Ymd_His').'.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ];
        $callback = function () {
            $out = fopen('php://output', 'w');
            fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($out, ['Nº','Caja','Tipo','Dirección','Importe','Descripción','Entorno'], ';');
            foreach (CashMovement::with('session.box')->lazy(200) as $m) {
                fputcsv($out, [
                    self::sanitizeCsvCell($m->movement_number),
                    self::sanitizeCsvCell($m->session?->box?->name),
                    self::sanitizeCsvCell($m->movement_type),
                    self::sanitizeCsvCell($m->direction),
                    number_format((float) $m->amount, 2, '.', ''),
                    self::sanitizeCsvCell($m->description),
                    'DEMO',
                ], ';');
            }
            fclose($out);
        };
        return response()->stream($callback, 200, $headers);
    }
}