<div>
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Gestión de clientes</h1>
        @can('customers.create')
            <a href="{{ route('customers.create') }}" class="bg-blue-700 hover:bg-blue-800 text-white font-semibold px-4 py-2 rounded-lg">+ Nuevo cliente</a>
        @endcan
    </div>

    @if (session('success'))
        <div class="mb-4 rounded-lg bg-green-50 border border-green-200 p-3 text-sm text-green-700">{{ session('success') }}</div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow p-4"><div class="text-sm text-slate-500">Total</div><div class="text-2xl font-bold">{{ $total }}</div></div>
        <div class="bg-white rounded-xl shadow p-4"><div class="text-sm text-slate-500">Activos</div><div class="text-2xl font-bold text-green-700">{{ $active }}</div></div>
        <div class="bg-white rounded-xl shadow p-4"><div class="text-sm text-slate-500">Inactivos</div><div class="text-2xl font-bold text-amber-700">{{ $inactive }}</div></div>
    </div>

    <div class="bg-white rounded-xl shadow p-4 mb-4 flex flex-col md:flex-row gap-3">
        <input wire:model.live.debounce.300ms="search" type="text" placeholder="Buscar por código, nombre, documento..." class="flex-1 rounded-lg border-slate-300">
        <select wire:model.live="status" class="rounded-lg border-slate-300">
            <option value="">Todos los estados</option>
            <option value="active">Activo</option>
            <option value="inactive">Inactivo</option>
        </select>
        <select wire:model.live="type" class="rounded-lg border-slate-300">
            <option value="">Todos los tipos</option>
            <option value="person">Persona</option>
            <option value="business">Empresa</option>
        </select>
    </div>

    <div class="bg-white rounded-xl shadow overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="px-4 py-3 text-left">Código</th>
                    <th class="px-4 py-3 text-left">Cliente</th>
                    <th class="px-4 py-3 text-left">Documento</th>
                    <th class="px-4 py-3 text-left">Teléfono</th>
                    <th class="px-4 py-3 text-left">Estado</th>
                    <th class="px-4 py-3 text-left">Registro</th>
                    <th class="px-4 py-3 text-left">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($customers as $c)
                    <tr class="border-t">
                        <td class="px-4 py-3 font-mono text-xs">{{ $c->customer_code }}</td>
                        <td class="px-4 py-3">{{ $c->full_name }}</td>
                        <td class="px-4 py-3">{{ $c->document_type }} {{ $c->document_number }}</td>
                        <td class="px-4 py-3">{{ $c->phone }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 rounded-full text-xs {{ $c->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700' }}">{{ $c->status }}</span>
                        </td>
                        <td class="px-4 py-3 text-xs">{{ $c->created_at?->format('d/m/Y') }}</td>
                        <td class="px-4 py-3">
                            <a href="{{ route('customers.show', $c) }}" class="text-blue-700 hover:underline">Ver</a>
                            @can('customers.update')
                                <a href="{{ route('customers.edit', $c) }}" class="text-slate-600 hover:underline ml-2">Editar</a>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-8 text-center text-slate-500">No hay clientes registrados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $customers->links() }}</div>
</div>