<div>
    <h1 class="text-2xl font-bold text-slate-800 mb-6">Reportes</h1>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @can('reports.portfolio')
            <div class="bg-white rounded-xl shadow p-6">
                <h2 class="font-semibold text-slate-700 mb-2">Cartera de préstamos</h2>
                <a href="{{ route('reports.portfolio.csv') }}" class="bg-blue-700 text-white px-4 py-2 rounded-lg inline-block">Exportar CSV</a>
            </div>
        @endcan
        @can('reports.treasury')
            <div class="bg-white rounded-xl shadow p-6">
                <h2 class="font-semibold text-slate-700 mb-2">Caja y tesorería</h2>
                <a href="{{ route('reports.treasury.csv') }}" class="bg-blue-700 text-white px-4 py-2 rounded-lg inline-block">Exportar CSV</a>
            </div>
        @endcan
    </div>
    <p class="mt-6 text-xs text-slate-500">Entorno DEMO — Exportaciones con marca DEMO.</p>
</div>