@extends('layouts.admin')

@section('title', 'Usuarios')

@section('content')
<div class="bg-white rounded-xl shadow p-6">
    <h3 class="text-lg font-semibold text-slate-800 mb-4">Usuarios</h3>
    <table class="w-full text-sm">
        <thead>
            <tr class="text-left text-slate-500 border-b">
                <th class="py-2">Nombre</th>
                <th class="py-2">Correo</th>
                <th class="py-2">Roles</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
                <tr class="border-b">
                    <td class="py-2">{{ $user->name }}</td>
                    <td class="py-2">{{ $user->email }}</td>
                    <td class="py-2">{{ $user->getRoleNames()->implode(', ') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="mt-4">{{ $users->links() }}</div>
</div>
@endsection