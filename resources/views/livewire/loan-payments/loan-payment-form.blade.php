<div>
    <h1 class="text-2xl font-bold text-slate-800 mb-6">Registrar pago</h1>
    <form wire:submit="save" class="bg-white rounded-xl shadow p-6 space-y-4 max-w-2xl">
        <div>
            <label class="block text-sm font-medium">Crédito</label>
            <select wire:model.live="loan_id" class="mt-1 w-full rounded-lg border-slate-300">
                <option value="">Seleccione...</option>
                @foreach ($loans as $l)
                    <option value="{{ $l->id }}">{{ $l->loan_number }} · {{ $l->customer?->full_name }}</option>
                @endforeach
            </select>
        </div>
        @if ($balance)
            <div class="bg-slate-50 rounded-lg p-3 text-sm">
                Saldo pendiente: {{ number_format($balance['pending'],2) }} · Capital pendiente: {{ number_format($balance['capital'],2) }}
            </div>
        @endif
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium">Importe</label>
                <input wire:model="amount" type="number" step="0.01" class="mt-1 w-full rounded-lg border-slate-300">
            </div>
            <div>
                <label class="block text-sm font-medium">Tipo</label>
                <select wire:model="payment_type" class="mt-1 w-full rounded-lg border-slate-300">
                    <option value="scheduled">Programado</option>
                    <option value="advance">Anticipo a capital</option>
                    <option value="full_settlement">Cancelación total</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium">Medio</label>
                <input wire:model="payment_method" type="text" class="mt-1 w-full rounded-lg border-slate-300">
            </div>
            <div>
                <label class="block text-sm font-medium">Fecha efectiva</label>
                <input wire:model="effective_date" type="date" class="mt-1 w-full rounded-lg border-slate-300">
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium">Referencia</label>
            <input wire:model="external_reference" type="text" class="mt-1 w-full rounded-lg border-slate-300">
        </div>
        <div class="flex gap-3">
            <button type="submit" class="bg-blue-700 text-white font-semibold px-6 py-2.5 rounded-lg">Registrar pago</button>
            <a href="{{ route('loan-payments.index') }}" class="px-6 py-2.5 rounded-lg border border-slate-300 text-slate-700">Cancelar</a>
        </div>
    </form>
</div>