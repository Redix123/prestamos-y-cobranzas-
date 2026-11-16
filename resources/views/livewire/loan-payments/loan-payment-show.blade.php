<div>
    <h1 class="text-2xl font-bold text-slate-800 mb-6">Pago {{ $payment->payment_number }}</h1>
    <div class="bg-white rounded-xl shadow p-6 mb-6 grid grid-cols-1 md:grid-cols-2 gap-3 text-sm">
        <div><span class="text-slate-500">Crédito:</span> {{ $payment->loan?->loan_number }}</div>
        <div><span class="text-slate-500">Cliente:</span> {{ $payment->loan?->customer?->full_name }}</div>
        <div><span class="text-slate-500">Importe:</span> {{ number_format($payment->amount,2) }}</div>
        <div><span class="text-slate-500">Tipo:</span> {{ $payment->payment_type }}</div>
        <div><span class="text-slate-500">Medio:</span> {{ $payment->payment_method }}</div>
        <div><span class="text-slate-500">Estado:</span> {{ $payment->status }}</div>
        <div><span class="text-slate-500">Fecha efectiva:</span> {{ $payment->effective_date?->format('d/m/Y') }}</div>
        <div><span class="text-slate-500">Registrado por:</span> {{ $payment->recorder?->name }}</div>
    </div>
    <div class="bg-white rounded-xl shadow p-6 mb-6">
        <h2 class="font-semibold text-slate-700 mb-3">Distribución</h2>
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-600"><tr><th class="px-3 py-2 text-left">Cuota</th><th class="px-3 py-2 text-left">Concepto</th><th class="px-3 py-2 text-left">Importe</th></tr></thead>
            <tbody>
                @foreach ($payment->allocations as $a)
                    <tr class="border-t">
                        <td class="px-3 py-2">{{ $a->installment?->installment_number ?? '—' }}</td>
                        <td class="px-3 py-2">{{ $a->allocation_type }}</td>
                        <td class="px-3 py-2">{{ number_format($a->amount,2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="bg-white rounded-xl shadow p-6 mb-6 text-xs text-slate-500">
        Comprobante interno de prueba. No constituye comprobante de pago tributario.
    </div>
    @can('loan_payments.reverse')
        @if ($payment->status === 'posted')
            <div class="bg-white rounded-xl shadow p-6">
                <label class="block text-sm font-medium">Motivo de reversión</label>
                <textarea wire:model="reverse_reason" rows="2" class="mt-1 w-full rounded-lg border-slate-300"></textarea>
                <button wire:click="reverse" class="mt-2 bg-red-700 text-white px-4 py-2 rounded-lg">Revertir pago</button>
            </div>
        @endif
    @endcan
</div>