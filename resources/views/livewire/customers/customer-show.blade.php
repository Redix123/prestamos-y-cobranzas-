<div>
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">{{ $customer->full_name }}</h1>
            <p class="text-sm text-slate-500">{{ $customer->customer_code }} · {{ $customer->document_type }} {{ $customer->document_number }}</p>
        </div>
        <div class="flex gap-2">
            @can('customers.update')
                <a href="{{ route('customers.edit', $customer) }}" class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700">Editar</a>
            @endcan
            @can('customers.change_status')
                <button wire:click="toggleStatus" class="px-4 py-2 rounded-lg bg-amber-600 text-white">{{ $customer->status === 'active' ? 'Desactivar' : 'Reactivar' }}</button>
            @endcan
        </div>
    </div>

    @if (session('success'))
        <div class="mb-4 rounded-lg bg-green-50 border border-green-200 p-3 text-sm text-green-700">{{ session('success') }}</div>
    @endif

    <div class="flex gap-2 mb-4 border-b">
        @foreach (['info' => 'Información', 'addresses' => 'Direcciones', 'documents' => 'Documentos', 'history' => 'Historial', 'loans' => 'Préstamos'] as $key => $label)
            <button wire:click="$set('tab', '{{ $key }}')" class="px-4 py-2 text-sm {{ $tab === $key ? 'border-b-2 border-blue-700 text-blue-700 font-semibold' : 'text-slate-600' }}">{{ $label }}</button>
        @endforeach
    </div>

    @if ($tab === 'info')
        <div class="bg-white rounded-xl shadow p-6 grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
            <div><span class="text-slate-500">Tipo:</span> {{ $customer->customer_type }}</div>
            <div><span class="text-slate-500">Estado:</span> {{ $customer->status }}</div>
            <div><span class="text-slate-500">Correo:</span> {{ $customer->email }}</div>
            <div><span class="text-slate-500">Teléfono:</span> {{ $customer->phone }}</div>
            <div><span class="text-slate-500">Tel. alternativo:</span> {{ $customer->alternative_phone }}</div>
            <div><span class="text-slate-500">Actividad:</span> {{ $customer->economic_activity }}</div>
            <div class="md:col-span-2"><span class="text-slate-500">Observaciones:</span> {{ $customer->observations }}</div>
            <div><span class="text-slate-500">Registrado:</span> {{ $customer->created_at?->format('d/m/Y H:i') }}</div>
        </div>
    @elseif ($tab === 'addresses')
        <div class="bg-white rounded-xl shadow p-6">
            @forelse ($customer->addresses as $a)
                <div class="border-b py-3">
                    <div class="font-semibold">{{ $a->address_type }}</div>
                    <div class="text-sm text-slate-600">{{ $a->address_line }}, {{ $a->district }}, {{ $a->province }}, {{ $a->department }}</div>
                    @if ($a->reference) <div class="text-xs text-slate-500">Ref: {{ $a->reference }}</div> @endif
                </div>
            @empty
                <p class="text-slate-500">Sin direcciones registradas.</p>
            @endforelse
        </div>
    @elseif ($tab === 'documents')
        <div class="bg-white rounded-xl shadow p-6 space-y-4">
            @can('customers.documents.upload')
                <form wire:submit="uploadDocument" class="flex flex-col md:flex-row gap-3 items-end">
                    <div class="flex-1">
                        <label class="block text-sm font-medium">Categoría</label>
                        <input wire:model="document_category" type="text" class="mt-1 w-full rounded-lg border-slate-300">
                    </div>
                    <div class="flex-1">
                        <label class="block text-sm font-medium">Archivo (PDF/JPG/PNG, máx 5MB)</label>
                        <input wire:model="file" type="file" class="mt-1 w-full">
                        @error('file') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                    </div>
                    <button type="submit" class="bg-blue-700 text-white px-4 py-2 rounded-lg">Subir</button>
                </form>
            @endcan

            <div class="divide-y">
                @forelse ($customer->documents as $d)
                    <div class="py-3 flex items-center justify-between">
                        <div>
                            <div class="font-medium text-sm">{{ $d->original_filename }}</div>
                            <div class="text-xs text-slate-500">{{ $d->document_category }} · {{ number_format($d->file_size / 1024, 1) }} KB · {{ $d->created_at?->format('d/m/Y') }}</div>
                        </div>
                        <div class="flex gap-2">
                            @can('customers.documents.view')
                                <a href="{{ route('customers.documents.download', [$customer, $d]) }}" class="text-blue-700 text-sm hover:underline">Descargar</a>
                            @endcan
                            @can('customers.documents.remove')
                                <button wire:click="removeDocument({{ $d->id }})" class="text-red-600 text-sm hover:underline">Retirar</button>
                            @endcan
                        </div>
                    </div>
                @empty
                    <p class="text-slate-500 text-sm">Sin documentos.</p>
                @endforelse
            </div>
        </div>
    @elseif ($tab === 'history')
        <div class="bg-white rounded-xl shadow p-6">
            @forelse ($customer->events as $e)
                <div class="border-b py-3 text-sm">
                    <div class="font-medium">{{ $e->event_type }}</div>
                    <div class="text-slate-600">{{ $e->description }}</div>
                    <div class="text-xs text-slate-500">{{ $e->actor?->name ?? 'Sistema' }} · {{ $e->created_at?->format('d/m/Y H:i') }}</div>
                </div>
            @empty
                <p class="text-slate-500">Sin historial.</p>
            @endforelse
        </div>
    @elseif ($tab === 'loans')
        <div class="bg-white rounded-xl shadow p-6">
            <p class="text-slate-500">Sin préstamos registrados.</p>
        </div>
    @endif
</div>