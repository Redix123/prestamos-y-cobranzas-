<div>
    <h1 class="text-2xl font-bold text-slate-800 mb-6">Mi panel</h1>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow p-4"><div class="text-sm text-slate-500">Créditos asignados</div><div class="text-2xl font-bold">{{ $assignments->count() }}</div></div>
        <div class="bg-white rounded-xl shadow p-4"><div class="text-sm text-slate-500">Cuotas hoy</div><div class="text-2xl font-bold">{{ $dueToday }}</div></div>
        <div class="bg-white rounded-xl shadow p-4"><div class="text-sm text-slate-500">Vencidas</div><div class="text-2xl font-bold text-red-700">{{ $overdue }}</div></div>
    </div>
    <div class="bg-white rounded-xl shadow p-4 mb-6">
        <div class="text-sm text-slate-500">Efectivo pendiente de rendición</div>
        <div class="text-2xl font-bold">{{ number_format($custody,2) }}</div>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('collector.portfolio') }}" class="bg-blue-700 text-white px-4 py-2 rounded-lg">Mi cartera</a>
        <a href="{{ route('collector.actions') }}" class="bg-blue-700 text-white px-4 py-2 rounded-lg">Registrar gestión</a>
        <a href="{{ route('collector.settlements') }}" class="bg-blue-700 text-white px-4 py-2 rounded-lg">Rendiciones</a>
    </div>
</div>