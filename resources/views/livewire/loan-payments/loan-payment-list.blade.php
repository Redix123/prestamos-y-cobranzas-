<div>
    <h1 class="text-2xl font-bold text-slate-800 mb-6">Pagos</h1>
    <div class="mb-4 flex justify-between">
        @can('loan_payments.create') <a href="{{ route('loan-payments.create') }}" class="bg-blue-700 text-white font-semibold px-4 py-2 rounded-lg">+ Registrar pago</a> @endcan
        <input wire:model.live.debounce.300ms="search" type="text" placeholder="Buscar..." class="rounded-lg border-slate-300">
    </div>
    <div class="bg-white rounded-xl shadow overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="px-4 py-3 text-left">Nº</th>
                    <th class="px-4 py-3 text-left">Cliente</th>
                    <th class="px-4 py-3 text-left">Crédito</th>
                    <th class="px-4 py-3 text-left">Importe</th>
                    <th class="px-4 py-3 text-left">Tipo</th>
                    <th class="px-4 py-3 text-left">Estado</th>
                    <th class="px-4 py-3 text-left">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($payments as $p)
                    <tr class="border-t">
                        <td class="px-4 py-3 font-mono text-xs">{{ $p->payment_number }}</td>
                        <td class="px-4 py-3">{{ $p->loan?->customer?->full_name }}</td>
                        <td class="px-4 py-3 font-mono text-xs">{{ $p->loan?->loan_number }}</td>
                        <td class="px-4 py-3">{{ number_format($p->amount,2) }}</td>
                        <td class="px-4 py-3">{{ $p->payment_type }}</td>
                        <td class="px-4 py-3"><span class="px-2 py-1 rounded-full text-xs bg-slate-100">{{ $p->status }}</span></td>
                        <td class="px-4 py-3"><a href="{{ route('loan-payments.show', $p) }}" class="text-blue-700 hover:underline">Ver</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-8 text-center text-slate-500">Sin pagos.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $payments->links() }}</div>
</div>