<div>
    <h1 class="text-2xl font-bold text-slate-800 mb-6">Registrar gestión</h1>
    @if (session('success')) <div class="mb-4 rounded-lg bg-green-50 border border-green-200 p-3 text-sm text-green-700">{{ session('success') }}</div> @endif
    <form wire:submit="save" class="bg-white rounded-xl shadow p-6 space-y-4 max-w-2xl">
        <div>
            <label class="block text-sm font-medium">Crédito</label>
            <select wire:model="loan_id" class="mt-1 w-full rounded-lg border-slate-300">
                <option value="">Seleccione...</option>
                @foreach ($assignments as $a)
                    <option value="{{ $a->loan_id }}">{{ $a->loan?->loan_number }} · {{ $a->loan?->customer?->full_name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium">Tipo de gestión</label>
            <select wire:model="action_type" class="mt-1 w-full rounded-lg border-slate-300">
                <option value="visit">Visita</option>
                <option value="contact">Contacto</option>
                <option value="no_contact">Sin contacto</option>
                <option value="payment_commitment">Compromiso de pago</option>
                <option value="other">Otro</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium">Resultado</label>
            <input wire:model="result" type="text" class="mt-1 w-full rounded-lg border-slate-300">
        </div>
        <div>
            <label class="block text-sm font-medium">Observaciones</label>
            <textarea wire:model="notes" rows="3" class="mt-1 w-full rounded-lg border-slate-300"></textarea>
        </div>
        @if ($action_type === 'payment_commitment')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div><label class="block text-sm font-medium">Monto prometido</label><input wire:model="promised_amount" type="number" step="0.01" class="mt-1 w-full rounded-lg border-slate-300"></div>
                <div><label class="block text-sm font-medium">Fecha prometida</label><input wire:model="promised_date" type="date" class="mt-1 w-full rounded-lg border-slate-300"></div>
            </div>
        @endif
        <button type="submit" class="bg-blue-700 text-white font-semibold px-6 py-2.5 rounded-lg">Guardar</button>
    </form>
</div>