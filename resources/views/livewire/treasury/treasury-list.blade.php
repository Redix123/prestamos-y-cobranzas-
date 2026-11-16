<div>
    <h1 class="text-2xl font-bold text-slate-800 mb-6">Tesorería</h1>
    <p class="text-xs text-slate-500 mb-4">Entorno DEMO — No registra movimientos bancarios reales.</p>
    <div class="bg-white rounded-xl shadow overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="px-4 py-3 text-left">#</th>
                    <th class="px-4 py-3 text-left">Caja</th>
                    <th class="px-4 py-3 text-left">Tipo</th>
                    <th class="px-4 py-3 text-left">Dirección</th>
                    <th class="px-4 py-3 text-left">Importe</th>
                    <th class="px-4 py-3 text-left">Descripción</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($movements as $m)
                    <tr class="border-t">
                        <td class="px-4 py-3 font-mono text-xs">{{ $m->movement_number }}</td>
                        <td class="px-4 py-3">{{ $m->session?->box?->name }}</td>
                        <td class="px-4 py-3">{{ $m->movement_type }}</td>
                        <td class="px-4 py-3">{{ $m->direction }}</td>
                        <td class="px-4 py-3">{{ number_format($m->amount,2) }}</td>
                        <td class="px-4 py-3 text-xs">{{ $m->description }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $movements->links() }}</div>
</div>