<div>
    <h1 class="text-2xl font-bold text-slate-800 mb-2">Dashboard financiero</h1>
    <p class="text-xs text-slate-500 mb-6">Entorno DEMO · Moneda PEN · Fecha de corte: {{ now()->format('d/m/Y') }}</p>

    <div class="flex flex-col md:flex-row gap-3 mb-6">
        <input wire:model="from" type="date" class="rounded-lg border-slate-300">
        <input wire:model="to" type="date" class="rounded-lg border-slate-300">
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow p-5"><div class="text-sm text-slate-500">Capital desembolsado</div><div class="text-2xl font-bold">{{ number_format($capitalDisbursed,2) }}</div></div>
        <div class="bg-white rounded-xl shadow p-5"><div class="text-sm text-slate-500">Capital pendiente</div><div class="text-2xl font-bold">{{ number_format($capitalPending,2) }}</div></div>
        <div class="bg-white rounded-xl shadow p-5"><div class="text-sm text-slate-500">Capital vencido</div><div class="text-2xl font-bold text-red-700">{{ number_format($capitalOverdue,2) }}</div></div>
        <div class="bg-white rounded-xl shadow p-5"><div class="text-sm text-slate-500">Recaudación</div><div class="text-2xl font-bold text-green-700">{{ number_format($collections,2) }}</div></div>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow p-5"><div class="text-sm text-slate-500">Intereses cobrados</div><div class="text-2xl font-bold">{{ number_format($interestCollected,2) }}</div></div>
        <div class="bg-white rounded-xl shadow p-5"><div class="text-sm text-slate-500">Créditos activos</div><div class="text-2xl font-bold">{{ $activeLoans }}</div></div>
        <div class="bg-white rounded-xl shadow p-5"><div class="text-sm text-slate-500">Créditos en mora</div><div class="text-2xl font-bold text-amber-700">{{ $delinquentLoans }}</div></div>
        <div class="bg-white rounded-xl shadow p-5"><div class="text-sm text-slate-500">Custodia pendiente</div><div class="text-2xl font-bold">{{ number_format($custodyPending,2) }}</div></div>
    </div>

    @if ($disbWithoutCash > 0)
        <div class="mb-6 rounded-lg bg-amber-50 border border-amber-200 p-3 text-sm text-amber-700">
            Alerta: {{ $disbWithoutCash }} desembolso(s) en efectivo sin vínculo de caja.
        </div>
    @endif

    <div class="bg-white rounded-xl shadow p-6">
        <h2 class="font-semibold text-slate-700 mb-3">Reportes</h2>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('reports.index') }}" class="bg-blue-700 text-white px-4 py-2 rounded-lg">Ver reportes</a>
        </div>
    </div>
</div>