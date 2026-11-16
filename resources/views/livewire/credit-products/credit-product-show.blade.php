<div>
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">{{ $product->name }}</h1>
            <p class="text-sm text-slate-500">{{ $product->code }} · Estado: {{ $product->status }}</p>
        </div>
        <div class="flex gap-2">
            @can('credit_products.update')
                <a href="{{ route('credit-products.edit', $product) }}" class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700">Editar producto</a>
            @endcan
            @can('credit_products.create')
                <a href="{{ route('credit-products.versions.create', $product) }}" class="bg-blue-700 text-white px-4 py-2 rounded-lg">+ Nueva versión</a>
            @endcan
            @can('credit_products.change_status')
                <button wire:click="changeStatus('{{ $product->status === 'active' ? 'inactive' : 'active' }}')" class="px-4 py-2 rounded-lg bg-amber-600 text-white">
                    {{ $product->status === 'active' ? 'Desactivar' : 'Activar' }}
                </button>
            @endcan
        </div>
    </div>

    @if (session('success'))
        <div class="mb-4 rounded-lg bg-green-50 border border-green-200 p-3 text-sm text-green-700">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-xl shadow p-6 mb-6">
        <h2 class="font-semibold text-slate-700 mb-3">Condiciones vigentes</h2>
        @if ($product->publishedVersion)
            @php $v = $product->publishedVersion; @endphp
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm">
                <div><span class="text-slate-500">Versión:</span> v{{ $v->version_number }}</div>
                <div><span class="text-slate-500">Frecuencia:</span> {{ $v->payment_frequency }}</div>
                <div><span class="text-slate-500">Amortización:</span> {{ $v->amortization_method }}</div>
                <div><span class="text-slate-500">TEA:</span> {{ number_format($v->annual_effective_rate, 6) }}%</div>
                <div><span class="text-slate-500">Montos:</span> {{ number_format($v->min_amount,2) }} - {{ number_format($v->max_amount,2) }}</div>
                <div><span class="text-slate-500">Cuotas:</span> {{ $v->min_installments }} - {{ $v->max_installments }}</div>
                <div><span class="text-slate-500">Calendario:</span> {{ json_encode($v->calendar_config) }}</div>
                <div><span class="text-slate-500">Publicado:</span> {{ $v->published_at?->format('d/m/Y H:i') }}</div>
            </div>
        @else
            <p class="text-slate-500 text-sm">Sin versión publicada.</p>
        @endif
    </div>

    <div class="bg-white rounded-xl shadow p-6">
        <h2 class="font-semibold text-slate-700 mb-3">Historial de versiones</h2>
        <div class="divide-y">
            @forelse ($product->versions as $v)
                <div class="py-3 flex items-center justify-between text-sm">
                    <div>
                        <span class="font-medium">v{{ $v->version_number }}</span>
                        <span class="ml-2 px-2 py-1 rounded-full text-xs bg-slate-100">{{ $v->status }}</span>
                        <span class="ml-2 text-slate-500">{{ $v->payment_frequency }} · TEA {{ number_format($v->annual_effective_rate,2) }}%</span>
                    </div>
                    <div class="flex gap-2">
                        @if ($v->status === 'draft')
                            @can('credit_products.update')
                                <a href="{{ route('credit-products.versions.edit', [$product, $v]) }}" class="text-blue-700 hover:underline">Editar</a>
                            @endcan
                            @can('credit_products.publish')
                                <button wire:click="publish({{ $v->id }})" class="text-green-700 hover:underline">Publicar</button>
                            @endcan
                        @elseif ($v->status === 'published')
                            @can('credit_products.create')
                                <button wire:click="newVersion({{ $v->id }})" class="text-blue-700 hover:underline">Nueva versión</button>
                            @endcan
                        @endif
                    </div>
                </div>
            @empty
                <p class="text-slate-500">Sin versiones.</p>
            @endforelse
        </div>
    </div>
</div>