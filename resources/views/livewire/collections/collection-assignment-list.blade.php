<div>
    <h1 class="text-2xl font-bold text-slate-800 mb-6">Asignación de cartera</h1>
    @if (session('success')) <div class="mb-4 rounded-lg bg-green-50 border border-green-200 p-3 text-sm text-green-700">{{ session('success') }}</div> @endif
    @can('collection_assignments.manage')
        <form wire:submit="assign" class="bg-white rounded-xl shadow p-4 mb-4 grid grid-cols-1 md:grid-cols-4 gap-3">
            <select wire:model="loan_id" class="rounded-lg border-slate-300">
                <option value="">Crédito...</option>
                @foreach ($loans as $l) <option value="{{ $l->id }}">{{ $l->loan_number }}</option> @endforeach
            </select>
            <select wire:model="collector_id" class="rounded-lg border-slate-300">
                <option value="">Cobrador...</option>
                @foreach ($collectors as $c) <option value="{{ $c->id }}">{{ $c->name }}</option> @endforeach
            </select>
            <input wire:model="reason" placeholder="Motivo" class="rounded-lg border-slate-300">
            <button type="submit" class="bg-blue-700 text-white rounded-lg">Asignar</button>
        </form>
    @endcan
    <div class="bg-white rounded-xl shadow overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="px-4 py-3 text-left">Crédito</th>
                    <th class="px-4 py-3 text-left">Cobrador</th>
                    <th class="px-4 py-3 text-left">Estado</th>
                    <th class="px-4 py-3 text-left">Inicio</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($assignments as $a)
                    <tr class="border-t">
                        <td class="px-4 py-3 font-mono text-xs">{{ $a->loan?->loan_number }}</td>
                        <td class="px-4 py-3">{{ $a->collector?->name }}</td>
                        <td class="px-4 py-3">{{ $a->status }}</td>
                        <td class="px-4 py-3 text-xs">{{ $a->starts_at?->format('d/m/Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $assignments->links() }}</div>
</div>