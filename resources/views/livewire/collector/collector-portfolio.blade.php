<div>
    <h1 class="text-2xl font-bold text-slate-800 mb-6">Mi cartera</h1>
    <div class="bg-white rounded-xl shadow overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="px-4 py-3 text-left">Cliente</th>
                    <th class="px-4 py-3 text-left">Crédito</th>
                    <th class="px-4 py-3 text-left">Estado</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($assignments as $a)
                    <tr class="border-t">
                        <td class="px-4 py-3">{{ $a->loan?->customer?->full_name }}</td>
                        <td class="px-4 py-3 font-mono text-xs">{{ $a->loan?->loan_number }}</td>
                        <td class="px-4 py-3">{{ $a->loan?->status }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>