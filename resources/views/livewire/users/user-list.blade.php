<div>
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Gestión de usuarios</h1>
            <p class="text-sm text-slate-500">Administración de cuentas y roles del sistema</p>
        </div>
        @can('users.create')
            <button wire:click="openCreate" class="bg-blue-700 hover:bg-blue-800 text-white font-semibold px-4 py-2 rounded-lg">
                + Nuevo usuario
            </button>
        @endcan
    </div>

    @if (session('success'))
        <div class="mb-4 rounded-lg bg-green-50 border border-green-200 p-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if ($showForm)
        <div class="bg-white rounded-xl shadow p-6 mb-6 max-w-2xl">
            <h2 class="text-lg font-semibold text-slate-800 mb-4">
                {{ $editingUserId ? 'Editar usuario' : 'Nuevo usuario' }}
            </h2>
            <form wire:submit="save" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Nombre completo</label>
                        <input wire:model="name" type="text" class="mt-1 w-full rounded-lg border-slate-300">
                        @error('name') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Correo electrónico</label>
                        <input wire:model="email" type="email" class="mt-1 w-full rounded-lg border-slate-300">
                        @error('email') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">
                            Contraseña {{ $editingUserId ? '(opcional si no cambia)' : '' }}
                        </label>
                        <input wire:model="password" type="password" class="mt-1 w-full rounded-lg border-slate-300">
                        @error('password') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Confirmar contraseña</label>
                        <input wire:model="password_confirmation" type="password" class="mt-1 w-full rounded-lg border-slate-300">
                    </div>
                    @can('users.manage_roles')
                        <div>
                            <label class="block text-sm font-medium text-slate-700">Rol asignado</label>
                            <select wire:model="selectedRole" class="mt-1 w-full rounded-lg border-slate-300">
                                @foreach ($roles as $r)
                                    <option value="{{ $r }}">{{ $r }}</option>
                                @endforeach
                            </select>
                            @error('selectedRole') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                        </div>
                    @endcan
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="bg-blue-700 hover:bg-blue-800 text-white font-semibold px-5 py-2 rounded-lg">
                        Guardar
                    </button>
                    <button type="button" wire:click="cancelForm" class="px-5 py-2 rounded-lg border border-slate-300 text-slate-700">
                        Cancelar
                    </button>
                </div>
            </form>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow p-4 mb-4 flex flex-col md:flex-row gap-3">
        <input wire:model.live.debounce.300ms="search" type="text" placeholder="Buscar por nombre o correo..." class="flex-1 rounded-lg border-slate-300">
        <select wire:model.live="roleFilter" class="rounded-lg border-slate-300">
            <option value="">Todos los roles</option>
            @foreach ($roles as $r)
                <option value="{{ $r }}">{{ $r }}</option>
            @endforeach
        </select>
    </div>

    <div class="bg-white rounded-xl shadow overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="px-4 py-3 text-left">ID</th>
                    <th class="px-4 py-3 text-left">Nombre</th>
                    <th class="px-4 py-3 text-left">Correo</th>
                    <th class="px-4 py-3 text-left">Rol</th>
                    <th class="px-4 py-3 text-left">Registrado</th>
                    <th class="px-4 py-3 text-left">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr class="border-t">
                        <td class="px-4 py-3 text-slate-500">{{ $user->id }}</td>
                        <td class="px-4 py-3 font-medium">{{ $user->name }}</td>
                        <td class="px-4 py-3">{{ $user->email }}</td>
                        <td class="px-4 py-3">
                            @foreach ($user->getRoleNames() as $roleName)
                                <span class="px-2 py-1 rounded-full text-xs bg-blue-50 text-blue-700 font-medium">{{ $roleName }}</span>
                            @endforeach
                        </td>
                        <td class="px-4 py-3 text-xs text-slate-500">{{ $user->created_at?->format('d/m/Y') }}</td>
                        <td class="px-4 py-3">
                            @can('users.update')
                                <button wire:click="openEdit({{ $user->id }})" class="text-blue-700 hover:underline">Editar</button>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-slate-500">No hay usuarios registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $users->links() }}</div>
</div>