<div>
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">{{ $application->application_number }}</h1>
            <p class="text-sm text-slate-500">{{ $application->customer?->full_name }} · {{ $application->product?->name }} · Estado: {{ $application->status }}</p>
        </div>
    </div>

    @if (session('success')) <div class="mb-4 rounded-lg bg-green-50 border border-green-200 p-3 text-sm text-green-700">{{ session('success') }}</div> @endif

    <div class="flex gap-2 mb-4 border-b">
        @foreach (['summary'=>'Resumen','evaluation'=>'Evaluación','decision'=>'Decisión'] as $k=>$l)
            <button wire:click="$set('tab','{{ $k }}')" class="px-4 py-2 text-sm {{ $tab===$k ? 'border-b-2 border-blue-700 text-blue-700 font-semibold' : 'text-slate-600' }}">{{ $l }}</button>
        @endforeach
    </div>

    @if ($tab === 'summary')
        <div class="bg-white rounded-xl shadow p-6 grid grid-cols-1 md:grid-cols-2 gap-3 text-sm">
            <div><span class="text-slate-500">Cliente:</span> {{ $application->customer?->full_name }}</div>
            <div><span class="text-slate-500">Producto:</span> {{ $application->product?->name }}</div>
            <div><span class="text-slate-500">Monto solicitado:</span> {{ number_format($application->requested_amount,2) }}</div>
            <div><span class="text-slate-500">Cuotas:</span> {{ $application->requested_installments }}</div>
            <div><span class="text-slate-500">Fecha propuesta:</span> {{ $application->proposed_disbursement_date?->format('d/m/Y') }}</div>
            <div><span class="text-slate-500">Motivo:</span> {{ $application->purpose }}</div>
        </div>
        @if ($application->status === 'draft' && auth()->user()->can('loan_applications.update'))
            <div class="mt-4"><a href="{{ route('loan-applications.edit', $application) }}" class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700">Editar</a></div>
        @endif
        @if ($application->status === 'draft' && auth()->user()->can('loan_applications.submit'))
            <form wire:submit.prevent="submit" class="mt-2">
                <button type="submit" class="bg-blue-700 text-white px-4 py-2 rounded-lg">Presentar</button>
            </form>
        @endif
    @elseif ($tab === 'evaluation')
        <div class="bg-white rounded-xl shadow p-6 space-y-4">
            @can('loan_applications.evaluate')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><label class="block text-sm font-medium">Ingresos mensuales declarados</label><input wire:model="declared_monthly_income" type="number" step="0.01" class="mt-1 w-full rounded-lg border-slate-300"></div>
                    <div><label class="block text-sm font-medium">Gastos mensuales declarados</label><input wire:model="declared_monthly_expenses" type="number" step="0.01" class="mt-1 w-full rounded-lg border-slate-300"></div>
                    <div><label class="block text-sm font-medium">Obligaciones existentes</label><input wire:model="existing_monthly_obligations" type="number" step="0.01" class="mt-1 w-full rounded-lg border-slate-300"></div>
                    <div><label class="block text-sm font-medium">Recomendación</label>
                        <select wire:model="recommendation" class="mt-1 w-full rounded-lg border-slate-300">
                            <option value="review">Revisar</option>
                            <option value="approve">Aprobar</option>
                            <option value="reject">Rechazar</option>
                        </select>
                    </div>
                </div>
                <div><label class="block text-sm font-medium">Observaciones</label><textarea wire:model="observations" rows="3" class="mt-1 w-full rounded-lg border-slate-300"></textarea></div>
                <button wire:click="evaluate" class="bg-blue-700 text-white px-4 py-2 rounded-lg">Registrar evaluación</button>
            @endcan
            <div class="mt-6">
                <h3 class="font-semibold text-slate-700 mb-2">Evaluaciones registradas</h3>
                @forelse ($application->evaluations as $e)
                    <div class="border-b py-2 text-sm">
                        <div>Capacidad estimada: {{ number_format($e->estimated_payment_capacity,2) }}</div>
                        <div class="text-xs text-slate-500">{{ $e->evaluator?->name }} · {{ $e->evaluated_at?->format('d/m/Y H:i') }} · {{ $e->recommendation }}</div>
                    </div>
                @empty
                    <p class="text-slate-500 text-sm">Sin evaluaciones.</p>
                @endforelse
            </div>
        </div>
    @elseif ($tab === 'decision')
        <div class="bg-white rounded-xl shadow p-6 space-y-4">
            @can('loan_applications.approve')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><label class="block text-sm font-medium">Monto aprobado</label><input wire:model="approved_amount" type="number" step="0.01" class="mt-1 w-full rounded-lg border-slate-300"></div>
                    <div><label class="block text-sm font-medium">Cuotas aprobadas</label><input wire:model="approved_installments" type="number" min="1" class="mt-1 w-full rounded-lg border-slate-300"></div>
                </div>
                <div><label class="block text-sm font-medium">Motivo</label><textarea wire:model="decision_reason" rows="2" class="mt-1 w-full rounded-lg border-slate-300"></textarea></div>
                <div class="flex gap-2">
                    <button wire:click="approve" class="bg-green-700 text-white px-4 py-2 rounded-lg">Aprobar</button>
                    <button wire:click="reject" class="bg-red-700 text-white px-4 py-2 rounded-lg">Rechazar</button>
                </div>
            @endcan
            @can('loan_applications.cancel')
                <button wire:click="cancel" class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700">Cancelar solicitud</button>
            @endcan
            <div class="mt-6">
                <h3 class="font-semibold text-slate-700 mb-2">Decisiones</h3>
                @forelse ($application->decisions as $d)
                    <div class="border-b py-2 text-sm">
                        <div class="font-medium">{{ $d->decision }} @if($d->approved_amount) · {{ number_format($d->approved_amount,2) }} @endif @if($d->approved_installments) · {{ $d->approved_installments }} cuotas @endif</div>
                        <div class="text-xs text-slate-500">{{ $d->actor?->name }} · {{ $d->decided_at?->format('d/m/Y H:i') }}</div>
                        @if ($d->reason) <div class="text-xs text-slate-600">{{ $d->reason }}</div> @endif
                    </div>
                @empty
                    <p class="text-slate-500 text-sm">Sin decisiones.</p>
                @endforelse
            </div>
            @if ($application->status === 'approved' && auth()->user()->can('loans.view'))
                <div class="mt-4 border-t pt-4">
                    <label class="block text-sm font-medium">Fecha real de desembolso</label>
                    <input wire:model="disbursement_date" type="date" class="mt-1 rounded-lg border-slate-300">
                    <button wire:click="formalize" class="mt-2 bg-blue-700 text-white px-4 py-2 rounded-lg">Formalizar crédito</button>
                </div>
            @endif
        </div>
    @endif
</div>