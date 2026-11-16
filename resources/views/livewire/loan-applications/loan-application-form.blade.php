<div>
    <h1 class="text-2xl font-bold text-slate-800 mb-6">{{ $applicationId ? 'Editar solicitud' : 'Nueva solicitud' }}</h1>
    <form wire:submit="save" class="bg-white rounded-xl shadow p-6 space-y-4 max-w-3xl">
        <div>
            <label class="block text-sm font-medium">Cliente</label>
            <select wire:model="customer_id" class="mt-1 w-full rounded-lg border-slate-300">
                <option value="">Seleccione...</option>
                @foreach ($customers as $c)
                    <option value="{{ $c->id }}">{{ $c->full_name }} ({{ $c->document_number }})</option>
                @endforeach
            </select>
            @error('customer_id') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
        </div>
        <div>
            <label class="block text-sm font-medium">Producto</label>
            <select wire:model.live="credit_product_id" class="mt-1 w-full rounded-lg border-slate-300">
                <option value="">Seleccione...</option>
                @foreach ($products as $p)
                    <option value="{{ $p->id }}">{{ $p->name }} ({{ $p->code }})</option>
                @endforeach
            </select>
            @error('credit_product_id') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
        </div>
        <div>
            <label class="block text-sm font-medium">Versión publicada</label>
            <select wire:model="credit_product_version_id" class="mt-1 w-full rounded-lg border-slate-300">
                <option value="">Seleccione...</option>
                @foreach ($versions as $v)
                    <option value="{{ $v->id }}">v{{ $v->version_number }} · {{ $v->payment_frequency }} · TEA {{ number_format($v->annual_effective_rate,2) }}%</option>
                @endforeach
            </select>
            @error('credit_product_version_id') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium">Monto solicitado</label>
                <input wire:model="requested_amount" type="number" step="0.01" class="mt-1 w-full rounded-lg border-slate-300">
                @error('requested_amount') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium">Número de cuotas</label>
                <input wire:model="requested_installments" type="number" min="1" class="mt-1 w-full rounded-lg border-slate-300">
            </div>
            <div>
                <label class="block text-sm font-medium">Fecha estimada de desembolso</label>
                <input wire:model="proposed_disbursement_date" type="date" class="mt-1 w-full rounded-lg border-slate-300">
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium">Motivo</label>
            <textarea wire:model="purpose" rows="3" class="mt-1 w-full rounded-lg border-slate-300"></textarea>
        </div>
        <div class="flex gap-3">
            <button type="submit" class="bg-blue-700 text-white font-semibold px-6 py-2.5 rounded-lg">Guardar borrador</button>
            <button type="button" wire:click="submit" class="bg-green-700 text-white font-semibold px-6 py-2.5 rounded-lg">Presentar</button>
            <a href="{{ route('loan-applications.index') }}" class="px-6 py-2.5 rounded-lg border border-slate-300 text-slate-700">Cancelar</a>
        </div>
    </form>
</div>