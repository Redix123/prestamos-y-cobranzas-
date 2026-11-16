<div>
    <h1 class="text-2xl font-bold text-slate-800 mb-6">Sesión de caja #{{ $session->id }}</h1>
    @if (session('success')) <div class="mb-4 rounded-lg bg-green-50 border border-green-200 p-3 text-sm text-green-700">{{ session('success') }}</div> @endif
    <div class="bg-white rounded-xl shadow p-6 mb-6 grid grid-cols-1 md:grid-cols-3 gap-3 text-sm">
        <div><span class="text-slate-500">Caja:</span> {{ $session->box?->name }}</div>
        <div><span class="text-slate-500">Apertura:</span> {{ number_format($session->opening_amount,2) }}</div>
        <div><span class="text-slate-500">Estado:</span> {{ $session->status }}</div>
        <div><span class="text-slate-500">Saldo esperado:</span> {{ number_format($this->expected,2) }}</div>
    </div>
    <div class="bg-white rounded-xl shadow p-6 mb-6 overflow-x-auto">
        <h2 class="font-semibold text-slate-700 mb-3">Movimientos</h2>
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-600">
                <tr><th class="px-3 py-2 text-left">#</th><th class="px-3 py-2 text-left">Tipo</th><th class="px-3 py-2 text-left">Dirección</th><th class="px-3 py-2 text-left">Importe</th><th class="px-3 py-2 text-left">Descripción</th></tr>
            </thead>
            <tbody>
                @foreach ($session->movements as $m)
                    <tr class="border-t">
                        <td class="px-3 py-2 font-mono text-xs">{{ $m->movement_number }}</td>
                        <td class="px-3 py-2">{{ $m->movement_type }}</td>
                        <td class="px-3 py-2">{{ $m->direction }}</td>
                        <td class="px-3 py-2">{{ number_format($m->amount,2) }}</td>
                        <td class="px-3 py-2 text-xs">{{ $m->description }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if ($session->status === 'open')
        @can('cash_sessions.close')
            <div class="bg-white rounded-xl shadow p-6">
                <label class="block text-sm font-medium">Efectivo contado</label>
                <input wire:model="counted_amount" type="number" step="0.01" class="mt-1 w-full rounded-lg border-slate-300">
                <label class="block text-sm font-medium mt-3">Observaciones (obligatorio si hay diferencia)</label>
                <textarea wire:model="notes" rows="2" class="mt-1 w-full rounded-lg border-slate-300"></textarea>
                <button wire:click="close" class="mt-3 bg-red-700 text-white px-4 py-2 rounded-lg">Cerrar caja</button>
            </div>
        @endcan
    @endif
    <p class="mt-4 text-xs text-slate-500">Entorno DEMO — No registra movimientos bancarios reales.</p>
</div>