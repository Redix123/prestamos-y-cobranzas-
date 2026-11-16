<div>
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Productos crediticios</h1>
        @can('credit_products.create')
            <a href="{{ route('credit-products.create') }}" class="bg-blue-700 hover:bg-blue-800 text-white font-semibold px-4 py-2 rounded-lg">+ Nuevo producto</a>
        @endcan
    </div>

    @if (session('success'))
        <div class="mb-4 rounded-lg bg-green-50 border border-green-200 p-3 text-sm text-green-700">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-xl shadow p-4 mb-4 flex flex-col md:flex-row gap-3">
        <input wire:model.live.debounce.300ms="search" type="text" placeholder="Buscar por código o nombre..." class="flex-1 rounded-lg border-slate-300">
        <select wire:model.live="status" class="rounded-lg border-slate-300">
            <option value="">Todos los estados</option>
            <option value="draft">Borrador</option>
            <option value="active">Activo</option>
            <option value="inactive">Inactivo</option>
        </select>
        <select wire:model.live="frequency" class="rounded-lg border-slate-300">
            <option value="">Todas las frecuencias</option>
            <option value="daily">Diaria</option>
            <option value="weekly">Semanal</option>
            <option value="monthly">Mensual</option>
        </select>
    </div>

    <div class="bg-white rounded-xl shadow overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="px-4 py-3 text-left">Código</th>
                    <th class="px-4 py-3 text-left">Nombre</th>
                    <th class="px-4 py-3 text-left">Frecuencia</th>
                    <th class="px-4 py-3 text-left">TEA</th>
                    <th class="px-4 py-3 text-left">Montos</th>
                    <th class="px-4 py-3 text-left">Cuotas</th>
                    <th class="px-4 py-3 text-left">Estado</th>
                    <th class="px-4 py-3 text-left">Versión vigente</th>
                    <th class="px-4 py-3 text-left">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $p)
                    <tr class="border-t">
                        <td class="px-4 py-3 font-mono text-xs">{{ $p->code }}</td>
                        <td class="px-4 py-3">{{ $p->name }}</td>
                        <td class="px-4 py-3">{{ $p->publishedVersion?->payment_frequency ?? '—' }}</td>
                        <td class="px-4 py-3">{{ $p->publishedVersion ? number_format($p->publishedVersion->annual_effective_rate, 2).'%' : '—' }}</td>
                        <td class="px-4 py-3 text-xs">{{ $p->publishedVersion ? number_format($p->publishedVersion->min_amount,2).' - '.number_format($p->publishedVersion->max_amount,2) : '—' }}</td>
                        <td class="px-4 py-3 text-xs">{{ $p->publishedVersion ? $p->publishedVersion->min_installments.' - '.$p->publishedVersion->max_installments : '—' }}</td>
                        <td class="px-4 py-3"><span class="px-2 py-1 rounded-full text-xs bg-slate-100">{{ $p->status }}</span></td>
                        <td class="px-4 py-3 text-xs">{{ $p->publishedVersion?->version_number ? 'v'.$p->publishedVersion->version_number : '—' }}</td>
                        <td class="px-4 py-3">
                            <a href="{{ route('credit-products.show', $p) }}" class="text-blue-700 hover:underline">Ver</a>
                            @can('credit_products.update')
                                <a href="{{ route('credit-products.edit', $p) }}" class="text-slate-600 hover:underline ml-2">Editar</a>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="px-4 py-8 text-center text-slate-500">No hay productos crediticios.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $products->links() }}</div>
</div>