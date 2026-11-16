@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-xl shadow p-5">
        <div class="text-sm text-slate-500">Clientes</div>
        <div class="text-2xl font-bold text-slate-800">Próximamente</div>
    </div>
    <div class="bg-white rounded-xl shadow p-5">
        <div class="text-sm text-slate-500">Préstamos activos</div>
        <div class="text-2xl font-bold text-slate-800">Próximamente</div>
    </div>
    <div class="bg-white rounded-xl shadow p-5">
        <div class="text-sm text-slate-500">Recaudación del día</div>
        <div class="text-2xl font-bold text-slate-800">Próximamente</div>
    </div>
</div>

<div class="bg-white rounded-xl shadow p-6">
    <h3 class="text-lg font-semibold text-slate-800 mb-2">Estado del sistema</h3>
    <p class="text-slate-600">Fase 1 completada: autenticación, roles y estructura administrativa. Los módulos financieros se implementarán en fases posteriores.</p>
</div>
@endsection