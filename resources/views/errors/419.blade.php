@extends('layouts.guest')

@section('title', 'Sesión expirada')

@section('content')
<div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-8 text-center">
    <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-amber-100 text-2xl">⏳</div>
    <h1 class="text-2xl font-bold text-slate-800">Sesión expirada</h1>
    <p class="mt-2 text-sm text-slate-600">
        Tu sesión o el token de seguridad de esta página ya no son válidos (error 419).
        Esto ocurre cuando la página estuvo abierta demasiado tiempo o cambió la sesión del navegador.
    </p>
    <p class="mt-2 text-sm text-slate-500">
        Vuelve a iniciar sesión para continuar. No se guardó ningún cambio pendiente.
    </p>
    <div class="mt-6 flex flex-col gap-2">
        <a href="{{ route('login') }}"
           class="w-full rounded-lg bg-blue-700 px-5 py-2.5 font-semibold text-white hover:bg-blue-800">
            Ir a iniciar sesión
        </a>
        <button type="button" onclick="window.location.reload()"
                class="w-full rounded-lg border border-slate-300 px-5 py-2.5 text-slate-700 hover:bg-slate-50">
            Recargar página
        </button>
    </div>
</div>
@endsection
