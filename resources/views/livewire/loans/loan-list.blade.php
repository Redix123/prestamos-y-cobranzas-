<div>
    <h1 class="text-2xl font-bold text-slate-800 mb-6">Préstamos</h1>
    <div class="bg-white rounded-xl shadow p-4 mb-4 flex flex-col md:flex-row gap-3">
        <input wire:model.live.debounce.300ms="search" type="text" placeholder="Buscar..." class="flex-1 rounded-lg border-slate-300">
        <select wire:model.live="status" class="rounded-lg border-slate-300">
            <option value="">Todos</option>
            @foreach (['pending_disbursement','active','cancelled','closed'] as $s)
                <option value="{{ $s }}">{{ $s }}</option>
            @endforeach
        </select>
    </div>
    <div class="bg-white rounded-xl shadow overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="px-4 py-3 text-left">Nº</th>
                    <th class="px-4 py-3 text-left">Cliente</th>
                    <th class="px-4 py-3 text-left">Capital</th>
                    <th class="px-4 py-3 text-left">Estado</th>
                    <th class="px-4 py-3 text-left">Desembolso</th>
                    <th class="px-4 py-3 text-left">Vencimiento final</th>
                    <th class="px-4 py-3 text-left">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($loans as $l)
                    <tr class="border-t">
                        <td class="px-4 py-3 font-mono text-xs">{{ $l->loan_number }}</td>
                        <td class="px-4 py-3">{{ $l->customer?->full_name }}</td>
                        <td class="px-4 py-3">{{ number_format($l->principal_amount,2) }}</td>
                        <td class="px-4 py-3"><span class="px-2 py-1 rounded-full text-xs bg-slate-100">{{ $l->status }}</span></td>
                        <td class="px-4 py-3 text-xs">{{ $l->disbursed_at?->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 text-xs">{{ $l->maturity_date?->format('d/m/Y') }}</td>
                        <td class="px-4 py-3"><a href="{{ route('loans.show', $l) }}" class="text-blue-700 hover:underline">Ver</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-8 text-center text-slate-500">Sin préstamos.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $loans->links() }}</div>
</div>