<div>
    <h1 class="text-2xl font-bold text-slate-800 mb-6">Cajas</h1>
    @if (session('success')) <div class="mb-4 rounded-lg bg-green-50 border border-green-200 p-3 text-sm text-green-700">{{ session('success') }}</div> @endif
    @can('cash_boxes.manage')
        <form wire:submit="createBox" class="bg-white rounded-xl shadow p-4 mb-4 grid grid-cols-1 md:grid-cols-4 gap-3">
            <input wire:model="code" placeholder="Código" class="rounded-lg border-slate-300">
            <input wire:model="name" placeholder="Nombre" class="rounded-lg border-slate-300">
            <input wire:model="description" placeholder="Descripción" class="rounded-lg border-slate-300">
            <button type="submit" class="bg-blue-700 text-white rounded-lg">Crear caja</button>
        </form>
    @endcan
    <div class="bg-white rounded-xl shadow overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="px-4 py-3 text-left">Código</th>
                    <th class="px-4 py-3 text-left">Nombre</th>
                    <th class="px-4 py-3 text-left">Estado</th>
                    <th class="px-4 py-3 text-left">Sesión abierta</th>
                    <th class="px-4 py-3 text-left">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($boxes as $b)
                    <tr class="border-t">
                        <td class="px-4 py-3 font-mono text-xs">{{ $b->code }}</td>
                        <td class="px-4 py-3">{{ $b->name }}</td>
                        <td class="px-4 py-3">{{ $b->status }}</td>
                        <td class="px-4 py-3">{{ $b->openSession ? 'Sí' : 'No' }}</td>
                        <td class="px-4 py-3 space-x-2">
                            @if (!$b->openSession)
                                @can('cash_sessions.open')
                                    <input wire:model="opening_amount" type="number" step="0.01" placeholder="Apertura" class="rounded border-slate-300 text-xs">
                                    <button wire:click="openSession({{ $b->id }})" class="text-blue-700 hover:underline">Abrir</button>
                                @endcan
                            @else
                                <a href="{{ route('cash-sessions.show', $b->openSession) }}" class="text-blue-700 hover:underline">Ver sesión</a>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $boxes->links() }}</div>
</div>