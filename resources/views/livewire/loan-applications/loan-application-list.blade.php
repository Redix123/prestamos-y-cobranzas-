<div>
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Solicitudes de préstamo</h1>
        @can('loan_applications.create')
            <a href="{{ route('loan-applications.create') }}" class="bg-blue-700 text-white font-semibold px-4 py-2 rounded-lg">+ Nueva solicitud</a>
        @endcan
    </div>
    @if (session('success')) <div class="mb-4 rounded-lg bg-green-50 border border-green-200 p-3 text-sm text-green-700">{{ session('success') }}</div> @endif
    <div class="bg-white rounded-xl shadow p-4 mb-4 flex flex-col md:flex-row gap-3">
        <input wire:model.live.debounce.300ms="search" type="text" placeholder="Buscar..." class="flex-1 rounded-lg border-slate-300">
        <select wire:model.live="status" class="rounded-lg border-slate-300">
            <option value="">Todos</option>
            @foreach (['draft','submitted','under_review','approved','rejected','cancelled'] as $s)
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
                    <th class="px-4 py-3 text-left">Producto</th>
                    <th class="px-4 py-3 text-left">Monto</th>
                    <th class="px-4 py-3 text-left">Estado</th>
                    <th class="px-4 py-3 text-left">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($apps as $a)
                    <tr class="border-t">
                        <td class="px-4 py-3 font-mono text-xs">{{ $a->application_number }}</td>
                        <td class="px-4 py-3">{{ $a->customer?->full_name }}</td>
                        <td class="px-4 py-3">{{ $a->product?->name }}</td>
                        <td class="px-4 py-3">{{ number_format($a->requested_amount,2) }}</td>
                        <td class="px-4 py-3"><span class="px-2 py-1 rounded-full text-xs bg-slate-100">{{ $a->status }}</span></td>
                        <td class="px-4 py-3"><a href="{{ route('loan-applications.show', $a) }}" class="text-blue-700 hover:underline">Ver</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">Sin solicitudes.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $apps->links() }}</div>
</div>