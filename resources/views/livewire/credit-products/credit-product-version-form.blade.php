<div>
    <h1 class="text-2xl font-bold text-slate-800 mb-6">{{ $versionId ? 'Editar versión' : 'Nueva versión de condiciones' }} — {{ $product->name }}</h1>
    <form wire:submit="save" class="bg-white rounded-xl shadow p-6 space-y-4 max-w-3xl">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium">Frecuencia de pago</label>
                <select wire:model.live="payment_frequency" class="mt-1 w-full rounded-lg border-slate-300">
                    <option value="daily">Diaria</option>
                    <option value="weekly">Semanal</option>
                    <option value="monthly">Mensual</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium">Método de amortización</label>
                <select wire:model="amortization_method" class="mt-1 w-full rounded-lg border-slate-300">
                    <option value="french">Francés (cuota nivelada)</option>
                    <option value="constant_principal">Capital constante</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium">TEA (%)</label>
                <input wire:model="annual_effective_rate" type="number" step="0.000001" class="mt-1 w-full rounded-lg border-slate-300">
                @error('annual_effective_rate') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium">Monto mínimo</label>
                <input wire:model="min_amount" type="number" step="0.01" class="mt-1 w-full rounded-lg border-slate-300">
                @error('min_amount') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium">Monto máximo</label>
                <input wire:model="max_amount" type="number" step="0.01" class="mt-1 w-full rounded-lg border-slate-300">
                @error('max_amount') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium">Cuotas mínimas</label>
                <input wire:model="min_installments" type="number" class="mt-1 w-full rounded-lg border-slate-300">
            </div>
            <div>
                <label class="block text-sm font-medium">Cuotas máximas</label>
                <input wire:model="max_installments" type="number" class="mt-1 w-full rounded-lg border-slate-300">
            </div>
        </div>

        <div class="border-t pt-4">
            @if ($payment_frequency === 'daily')
                <label class="block text-sm font-medium">Días de vencimiento (ISO 1-7, separados por coma)</label>
                <input wire:model="calendar_days" type="text" placeholder="1,3,5" class="mt-1 w-full rounded-lg border-slate-300">
                @error('calendar_days') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
            @elseif ($payment_frequency === 'weekly')
                <label class="block text-sm font-medium">Día de vencimiento semanal (1-7)</label>
                <input wire:model="weekly_day" type="number" min="1" max="7" class="mt-1 w-full rounded-lg border-slate-300">
            @else
                <label class="block text-sm font-medium">Día de vencimiento mensual (1-31)</label>
                <input wire:model="monthly_day" type="number" min="1" max="31" class="mt-1 w-full rounded-lg border-slate-300">
            @endif
        </div>

        <div class="flex gap-3">
            <button type="submit" class="bg-blue-700 text-white font-semibold px-6 py-2.5 rounded-lg">Guardar versión</button>
            <a href="{{ route('credit-products.show', $product) }}" class="px-6 py-2.5 rounded-lg border border-slate-300 text-slate-700">Cancelar</a>
        </div>
    </form>
</div>