<div>
    <h1 class="text-2xl font-bold text-slate-800 mb-6">Revisión de rendiciones</h1>
    <div class="mb-4">
        <label class="block text-sm font-medium">Sesión de caja receptora (opcional)</label>
        <select wire:model="cash_session_id" class="rounded-lg border-slate-300">
            <option value="">Ninguna</option>
            @foreach ($sessions as $s) <option value="{{ $s->id }}">Sesión #{{ $s->id }}</option> @endforeach
        </select>
    </div>
    <div class="bg-white rounded-xl shadow overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="px-4 py-3 text-left">ID</th>
                    <th class="px-4 py-3 text-left">Cobrador</th>
                    <th class="px-4 py-3 text-left">Esperado</th>
                    <th class="px-4 py-3 text-left">Entregado</th>
                    <th class="px-4 py-3 text-left">Diferencia</th>
                    <th class="px-4 py-3 text-left">Estado</th>
                    <th class="px-4 py-3 text-left">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($settlements as $s)
                    <tr class="border-t">
                        <td class="px-4 py-3">{{ $s->id }}</td>
                        <td class="px-4 py-3">{{ $s->collector?->name }}</td>
                        <td class="px-4 py-3">{{ number_format($s->expected_amount,2) }}</td>
                        <td class="px-4 py-3">{{ number_format($s->delivered_amount,2) }}</td>
                        <td class="px-4 py-3">{{ number_format($s->difference_amount,2) }}</td>
                        <td class="px-4 py-3">{{ $s->status }}</td>
                        <td class="px-4 py-3 space-x-2">
                            @if ($s->status === 'submitted')
                                <button wire:click="accept({{ $s->id }})" class="text-green-700 hover:underline">Aceptar</button>
                                <button wire:click="reject({{ $s->id }})" class="text-red-700 hover:underline">Rechazar</button>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $settlements->links() }}</div>
</div>