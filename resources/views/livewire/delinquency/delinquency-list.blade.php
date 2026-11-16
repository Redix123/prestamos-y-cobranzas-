<div>
    <h1 class="text-2xl font-bold text-slate-800 mb-6">Cartera vencida</h1>
    <div class="bg-white rounded-xl shadow overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="px-4 py-3 text-left">Crédito</th>
                    <th class="px-4 py-3 text-left">Cliente</th>
                    <th class="px-4 py-3 text-left">Cuotas vencidas</th>
                    <th class="px-4 py-3 text-left">Días</th>
                    <th class="px-4 py-3 text-left">Capital vencido</th>
                    <th class="px-4 py-3 text-left">Interés exigible</th>
                    <th class="px-4 py-3 text-left">Clasificación</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rows as $r)
                    <tr class="border-t">
                        <td class="px-4 py-3 font-mono text-xs">{{ $r['loan']->loan_number }}</td>
                        <td class="px-4 py-3">{{ $r['loan']->customer?->full_name }}</td>
                        <td class="px-4 py-3">{{ $r['overdue_count'] }}</td>
                        <td class="px-4 py-3">{{ $r['days'] }}</td>
                        <td class="px-4 py-3">{{ number_format($r['capital_overdue'],2) }}</td>
                        <td class="px-4 py-3">{{ number_format($r['interest_overdue'],2) }}</td>
                        <td class="px-4 py-3"><span class="px-2 py-1 rounded-full text-xs bg-amber-100 text-amber-700">{{ $r['class'] }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-8 text-center text-slate-500">Sin créditos vencidos.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>