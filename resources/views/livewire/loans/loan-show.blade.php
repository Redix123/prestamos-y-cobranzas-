<div>
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">{{ $loan->loan_number }}</h1>
            <p class="text-sm text-slate-500">{{ $loan->customer?->full_name }} · {{ number_format($loan->principal_amount,2) }} · {{ $loan->status }}</p>
        </div>
    </div>
    @if (session('success')) <div class="mb-4 rounded-lg bg-green-50 border border-green-200 p-3 text-sm text-green-700">{{ session('success') }}</div> @endif

    <div class="flex gap-2 mb-4 border-b">
        @foreach (['summary'=>'Resumen','schedule'=>'Cronograma','disbursement'=>'Desembolso','history'=>'Historial'] as $k=>$l)
            <button wire:click="$set('tab','{{ $k }}')" class="px-4 py-2 text-sm {{ $tab===$k ? 'border-b-2 border-blue-700 text-blue-700 font-semibold' : 'text-slate-600' }}">{{ $l }}</button>
        @endforeach
    </div>

    @if ($tab === 'summary')
        <div class="bg-white rounded-xl shadow p-6 grid grid-cols-1 md:grid-cols-2 gap-3 text-sm">
            <div><span class="text-slate-500">Capital:</span> {{ number_format($loan->principal_amount,2) }}</div>
            <div><span class="text-slate-500">TEA:</span> {{ number_format($loan->annual_effective_rate,6) }}%</div>
            <div><span class="text-slate-500">Frecuencia:</span> {{ $loan->frequency }}</div>
            <div><span class="text-slate-500">Amortización:</span> {{ $loan->amortization_method }}</div>
            <div><span class="text-slate-500">Estado:</span> {{ $loan->status }}</div>
            <div><span class="text-slate-500">Vencimiento final:</span> {{ $loan->maturity_date?->format('d/m/Y') }}</div>
        </div>
        @if ($loan->status === 'pending_disbursement' && auth()->user()->can('loans.disburse'))
            <div class="mt-4">
                <button wire:click="recalculate" class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700">Recalcular por fecha real</button>
            </div>
        @endif
    @elseif ($tab === 'schedule')
        @php $sv = $loan->activeSchedule; @endphp
        @if ($sv)
            <div class="bg-white rounded-xl shadow p-6 overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 text-slate-600">
                        <tr>
                            <th class="px-3 py-2 text-left">#</th>
                            <th class="px-3 py-2 text-left">Vencimiento</th>
                            <th class="px-3 py-2 text-left">Días</th>
                            <th class="px-3 py-2 text-left">Saldo inicial</th>
                            <th class="px-3 py-2 text-left">Interés</th>
                            <th class="px-3 py-2 text-left">Capital</th>
                            <th class="px-3 py-2 text-left">Cuota</th>
                            <th class="px-3 py-2 text-left">Saldo final</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($sv->installments as $i)
                            <tr class="border-t">
                                <td class="px-3 py-2">{{ $i->installment_number }}</td>
                                <td class="px-3 py-2">{{ $i->due_date?->format('d/m/Y') }}</td>
                                <td class="px-3 py-2">{{ $i->days_in_period }}</td>
                                <td class="px-3 py-2">{{ number_format($i->opening_principal,2) }}</td>
                                <td class="px-3 py-2">{{ number_format($i->scheduled_interest,2) }}</td>
                                <td class="px-3 py-2">{{ number_format($i->scheduled_principal,2) }}</td>
                                <td class="px-3 py-2 font-semibold">{{ number_format($i->scheduled_total,2) }}</td>
                                <td class="px-3 py-2">{{ number_format($i->closing_principal,2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-3 text-sm text-slate-600">
                    Total capital: {{ number_format($sv->total_principal,2) }} · Interés: {{ number_format($sv->total_interest,2) }} · Total: {{ number_format($sv->total_scheduled,2) }}
                </div>
            </div>
        @else
            <p class="text-slate-500">Sin cronograma.</p>
        @endif
    @elseif ($tab === 'disbursement')
        <div class="bg-white rounded-xl shadow p-6 space-y-4">
            <p class="text-sm text-amber-700 bg-amber-50 border border-amber-200 rounded-lg p-3">
                Registro de desembolso en entorno DEMO. No se realiza transferencia de dinero.
            </p>
            @can('loans.disburse')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><label class="block text-sm font-medium">Monto</label><input wire:model="disb_amount" type="number" step="0.01" class="mt-1 w-full rounded-lg border-slate-300"></div>
                    <div><label class="block text-sm font-medium">Medio</label><input wire:model="disb_method" type="text" class="mt-1 w-full rounded-lg border-slate-300"></div>
                    <div><label class="block text-sm font-medium">Referencia</label><input wire:model="disb_reference" type="text" class="mt-1 w-full rounded-lg border-slate-300"></div>
                    <div><label class="block text-sm font-medium">Evidencia (opcional)</label><input wire:model="disb_evidence" type="file" class="mt-1 w-full"></div>
                    <div><label class="block text-sm font-medium">Sesión de caja (opcional)</label>
                        <select wire:model="cash_session_id" class="mt-1 w-full rounded-lg border-slate-300">
                            <option value="">Ninguna</option>
                            @foreach (\App\Models\CashSession::where('status','open')->get() as $s)
                                <option value="{{ $s->id }}">Sesión #{{ $s->id }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <button wire:click="prepareDisbursement" class="bg-blue-700 text-white px-4 py-2 rounded-lg">Preparar desembolso</button>
            @endcan
            @can('loans.disburse_confirm')
                @if ($selectedDisbursement)
                    <button wire:click="confirmDisbursement" class="bg-green-700 text-white px-4 py-2 rounded-lg">Confirmar desembolso (DEMO)</button>
                @endif
            @endcan
            <div class="mt-6">
                <h3 class="font-semibold text-slate-700 mb-2">Desembolsos</h3>
                @forelse ($loan->disbursements as $d)
                    <div class="border-b py-2 text-sm">
                        <div>{{ number_format($d->amount,2) }} · {{ $d->method }} · {{ $d->status }}</div>
                        <div class="text-xs text-slate-500">{{ $d->recorded_at?->format('d/m/Y H:i') }} @if($d->confirmed_at) · confirmado {{ $d->confirmed_at->format('d/m/Y H:i') }} @endif</div>
                    </div>
                @empty
                    <p class="text-slate-500 text-sm">Sin desembolsos.</p>
                @endforelse
            </div>
        </div>
    @elseif ($tab === 'history')
        <div class="bg-white rounded-xl shadow p-6">
            @forelse ($loan->events as $e)
                <div class="border-b py-2 text-sm">
                    <div class="font-medium">{{ $e->event_type }}</div>
                    <div class="text-xs text-slate-500">{{ $e->actor?->name }} · {{ $e->created_at?->format('d/m/Y H:i') }}</div>
                </div>
            @empty
                <p class="text-slate-500 text-sm">Sin eventos.</p>
            @endforelse
        </div>
    @endif
</div>