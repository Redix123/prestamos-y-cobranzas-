<div>
    <h1 class="text-2xl font-bold text-slate-800 mb-6">Simulador de préstamos</h1>
    <p class="text-sm text-amber-700 bg-amber-50 border border-amber-200 rounded-lg p-3 mb-6">
        Simulación referencial. No constituye una oferta ni aprobación de crédito.
    </p>

    @if ($error)
        <div class="mb-4 rounded-lg bg-red-50 border border-red-200 p-3 text-sm text-red-700">{{ $error }}</div>
    @endif

    <div class="bg-white rounded-xl shadow p-6 mb-6 grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium">Producto crediticio</label>
            <select wire:model.live="productId" class="mt-1 w-full rounded-lg border-slate-300">
                <option value="">Seleccione...</option>
                @foreach ($this->products as $p)
                    <option value="{{ $p->id }}">{{ $p->name }} ({{ $p->code }})</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium">Versión publicada</label>
            <select wire:model="versionId" class="mt-1 w-full rounded-lg border-slate-300">
                <option value="">Seleccione...</option>
                @foreach ($versions as $v)
                    <option value="{{ $v->id }}">v{{ $v->version_number }} · {{ $v->payment_frequency }} · TEA {{ number_format($v->annual_effective_rate,2) }}%</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium">Monto</label>
            <input wire:model="amount" type="number" step="0.01" class="mt-1 w-full rounded-lg border-slate-300">
        </div>
        <div>
            <label class="block text-sm font-medium">Número de cuotas</label>
            <input wire:model="installments" type="number" min="1" class="mt-1 w-full rounded-lg border-slate-300">
        </div>
        <div>
            <label class="block text-sm font-medium">Fecha prevista de desembolso</label>
            <input wire:model="disbursement_date" type="date" class="mt-1 w-full rounded-lg border-slate-300">
        </div>
        <div class="flex items-end gap-2">
            <button wire:click="simulate" class="bg-blue-700 text-white font-semibold px-6 py-2.5 rounded-lg">Calcular</button>
            <button wire:click="clear" class="px-6 py-2.5 rounded-lg border border-slate-300 text-slate-700">Limpiar</button>
        </div>
    </div>

    @if ($result)
        @php $s = $result['summary']; @endphp
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-white rounded-xl shadow p-4"><div class="text-sm text-slate-500">Capital</div><div class="text-xl font-bold">{{ number_format($s['principal'],2) }}</div></div>
            <div class="bg-white rounded-xl shadow p-4"><div class="text-sm text-slate-500">Interés total</div><div class="text-xl font-bold">{{ number_format($s['total_interest'],2) }}</div></div>
            <div class="bg-white rounded-xl shadow p-4"><div class="text-sm text-slate-500">Total a pagar</div><div class="text-xl font-bold">{{ number_format($s['total_payment'],2) }}</div></div>
            <div class="bg-white rounded-xl shadow p-4"><div class="text-sm text-slate-500">Cuotas</div><div class="text-xl font-bold">{{ $s['installments'] }}</div></div>
        </div>
        <div class="bg-white rounded-xl shadow p-6 overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-3 py-2 text-left">#</th>
                        <th class="px-3 py-2 text-left">Vencimiento</th>
                        <th class="px-3 py-2 text-left">Días</th>
                        <th class="px-3 py-2 text-left">Saldo inicial</th>
                        <th class="px-3 py-2 text-left">Tasa período</th>
                        <th class="px-3 py-2 text-left">Interés</th>
                        <th class="px-3 py-2 text-left">Capital</th>
                        <th class="px-3 py-2 text-left">Cuota</th>
                        <th class="px-3 py-2 text-left">Saldo final</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($result['rows'] as $r)
                        <tr class="border-t">
                            <td class="px-3 py-2">{{ $r['number'] }}</td>
                            <td class="px-3 py-2">{{ $r['date'] }}</td>
                            <td class="px-3 py-2">{{ $r['days'] }}</td>
                            <td class="px-3 py-2">{{ number_format($r['opening_balance'],2) }}</td>
                            <td class="px-3 py-2">{{ number_format($r['rate']*100, 4) }}%</td>
                            <td class="px-3 py-2">{{ number_format($r['interest'],2) }}</td>
                            <td class="px-3 py-2">{{ number_format($r['principal'],2) }}</td>
                            <td class="px-3 py-2 font-semibold">{{ number_format($r['payment'],2) }}</td>
                            <td class="px-3 py-2">{{ number_format($r['closing_balance'],2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>