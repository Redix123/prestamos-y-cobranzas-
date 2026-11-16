<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function portfolioCsv(Request $request)
    {
        $filename = 'cartera_'.now()->format('Ymd_His').'.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ];
        $callback = function () {
            $out = fopen('php://output', 'w');
            // BOM for Excel
            fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($out, ['Código','Cliente','Producto','Capital original','Capital pendiente','Estado','Desembolso'], ';');
            foreach (Loan::with(['customer','version.product'])->chunk(200) as $chunk) {
                foreach ($chunk as $l) {
                    fputcsv($out, [
                        $l->loan_number,
                        $l->customer?->full_name,
                        $l->version?->product?->name,
                        number_format($l->principal_amount, 2, '.', ''),
                        number_format($l->principal_amount, 2, '.', ''), // placeholder
                        $l->status,
                        $l->disbursed_at?->format('d/m/Y'),
                    ], ';');
                }
            }
            fclose($out);
        };
        return response()->stream($callback, 200, $headers);
    }

    public function treasuryCsv(Request $request)
    {
        $filename = 'tesoreria_'.now()->format('Ymd_His').'.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ];
        $callback = function () {
            $out = fopen('php://output', 'w');
            fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($out, ['Nº','Caja','Tipo','Dirección','Importe','Descripción'], ';');
            foreach (\App\Models\CashMovement::with('session.box')->chunk(200) as $chunk) {
                foreach ($chunk as $m) {
                    fputcsv($out, [
                        $m->movement_number,
                        $m->session?->box?->name,
                        $m->movement_type,
                        $m->direction,
                        number_format($m->amount, 2, '.', ''),
                        $m->description,
                    ], ';');
                }
            }
            fclose($out);
        };
        return response()->stream($callback, 200, $headers);
    }
}