<div>
    <h1 class="text-2xl font-bold text-slate-800 mb-6">{{ $customerId ? 'Editar cliente' : 'Nuevo cliente' }}</h1>

    <form wire:submit="save" class="space-y-6">
        <div class="bg-white rounded-xl shadow p-6 space-y-4">
            <h2 class="font-semibold text-slate-700">Tipo de cliente</h2>
            <div class="flex gap-4">
                <label><input type="radio" wire:model.live="customer_type" value="person"> Persona natural</label>
                <label><input type="radio" wire:model.live="customer_type" value="business"> Persona jurídica</label>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow p-6 space-y-4">
            <h2 class="font-semibold text-slate-700">Identificación</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium">Tipo de documento</label>
                    <select wire:model="document_type" class="mt-1 w-full rounded-lg border-slate-300">
                        <option value="DNI">DNI</option>
                        <option value="CE">CE</option>
                        <option value="PASSPORT">Pasaporte</option>
                        <option value="RUC">RUC</option>
                    </select>
                    @error('document_type') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium">Número de documento</label>
                    <input wire:model="document_number" type="text" class="mt-1 w-full rounded-lg border-slate-300">
                    @error('document_number') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow p-6 space-y-4">
            <h2 class="font-semibold text-slate-700">Información del cliente</h2>
            @if ($customer_type === 'person')
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium">Nombres</label>
                        <input wire:model="first_names" type="text" class="mt-1 w-full rounded-lg border-slate-300">
                        @error('first_names') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Apellido paterno</label>
                        <input wire:model="paternal_surname" type="text" class="mt-1 w-full rounded-lg border-slate-300">
                        @error('paternal_surname') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Apellido materno</label>
                        <input wire:model="maternal_surname" type="text" class="mt-1 w-full rounded-lg border-slate-300">
                    </div>
                </div>
            @else
                <div>
                    <label class="block text-sm font-medium">Razón social</label>
                    <input wire:model="business_name" type="text" class="mt-1 w-full rounded-lg border-slate-300">
                    @error('business_name') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                </div>
            @endif
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium">Correo</label>
                    <input wire:model="email" type="email" class="mt-1 w-full rounded-lg border-slate-300">
                    @error('email') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium">Teléfono</label>
                    <input wire:model="phone" type="text" class="mt-1 w-full rounded-lg border-slate-300">
                </div>
                <div>
                    <label class="block text-sm font-medium">Teléfono alternativo</label>
                    <input wire:model="alternative_phone" type="text" class="mt-1 w-full rounded-lg border-slate-300">
                </div>
                <div>
                    <label class="block text-sm font-medium">Ocupación / Actividad económica</label>
                    <input wire:model="economic_activity" type="text" class="mt-1 w-full rounded-lg border-slate-300">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium">Observaciones</label>
                <textarea wire:model="observations" rows="3" class="mt-1 w-full rounded-lg border-slate-300"></textarea>
            </div>
            @if ($customerId)
                <div>
                    <label class="block text-sm font-medium">Estado</label>
                    <select wire:model="status" class="mt-1 rounded-lg border-slate-300">
                        <option value="active">Activo</option>
                        <option value="inactive">Inactivo</option>
                    </select>
                </div>
            @endif
        </div>

        <div class="bg-white rounded-xl shadow p-6 space-y-4">
            <h2 class="font-semibold text-slate-700">Dirección principal</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium">Departamento</label>
                    <input wire:model="department" type="text" class="mt-1 w-full rounded-lg border-slate-300">
                </div>
                <div>
                    <label class="block text-sm font-medium">Provincia</label>
                    <input wire:model="province" type="text" class="mt-1 w-full rounded-lg border-slate-300">
                </div>
                <div>
                    <label class="block text-sm font-medium">Distrito</label>
                    <input wire:model="district" type="text" class="mt-1 w-full rounded-lg border-slate-300">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium">Dirección</label>
                <input wire:model="address_line" type="text" class="mt-1 w-full rounded-lg border-slate-300">
                @error('address_line') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium">Referencia</label>
                <input wire:model="reference" type="text" class="mt-1 w-full rounded-lg border-slate-300">
            </div>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="bg-blue-700 hover:bg-blue-800 text-white font-semibold px-6 py-2.5 rounded-lg">Guardar</button>
            <a href="{{ route('customers.index') }}" class="px-6 py-2.5 rounded-lg border border-slate-300 text-slate-700">Cancelar</a>
        </div>
    </form>
</div>