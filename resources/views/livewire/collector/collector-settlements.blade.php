<div>
    <h1 class="text-2xl font-bold text-slate-800 mb-6">Mis rendiciones</h1>
    @if (session('success')) <div class="mb-4 rounded-lg bg-green-50 border border-green-200 p-3 text-sm text-green-700">{{ session('success') }}</div> @endif
    <div class="bg-white rounded-xl shadow p-4 mb-4">
        <div class="text-sm text-slate-500">Efectivo pendiente de rendición</div>
        <div class="text-2xl font-bold">{{ number_format($custody,2) }}</div>
    </div>
    <form wire:submit="submit" class="bg-white rounded-xl shadow p-6 space-y-4 max-w-2xl mb-6">
        <div>
            <label class="block text-sm font-medium">Importe entregado</label>
            <input wire:model="delivered_amount" type="number" step="0.01" class="mt-1 w-full rounded-lg border-slate-300">
        </div>
        <div>
            <label class="block text-sm font-medium">Operaciones pendientes</label>
            <div class="space-y-1 mt-1">
                @foreach ($movements as $m)
                    <label class="flex items-center gap-2 text-sm">
                        <input type="checkbox" wire:model="selected" value="{{ $m->id }}"> {{ $m->description }} — {{ number_format($m->amount,2) }}
                    </label>
                @endforeach
            </div>
        </div>
        <button type="submit" class="bg-blue-700 text-white font-semibold px-6 py-2.5 rounded-lg">Presentar rendición</button>
    </form>
    <div class="bg-white rounded-xl shadow overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-600">
                <tr><th class="px-4 py-3 text-left">ID</th><th class="px-4 py-3 text-left">Esperado</th><th class="px-4 py-3 text-left">Entregado</th><th class="px-4 py-3 text-left">Diferencia</th><th class="px-4 py-3 text-left">Estado</th></tr>
            </thead>
            <tbody>
                @foreach ($settlements as $s)
                    <tr class="border-t">
                        <td class="px-4 py-3">{{ $s->id }}</td>
                        <td class="px-4 py-3">{{ number_format($s->expected_amount,2) }}</td>
                        <td class="px-4 py-3">{{ number_format($s->delivered_amount,2) }}</td>
                        <td class="px-4 py-3">{{ number_format($s->difference_amount,2) }}</td>
                        <td class="px-4 py-3">{{ $s->status }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>