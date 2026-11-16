<div>
    <h1 class="text-2xl font-bold text-slate-800 mb-6">{{ $productId ? 'Editar producto' : 'Nuevo producto crediticio' }}</h1>
    <form wire:submit="save" class="bg-white rounded-xl shadow p-6 space-y-4 max-w-2xl">
        <div>
            <label class="block text-sm font-medium">Código</label>
            <input wire:model="code" type="text" class="mt-1 w-full rounded-lg border-slate-300">
            @error('code') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
        </div>
        <div>
            <label class="block text-sm font-medium">Nombre</label>
            <input wire:model="name" type="text" class="mt-1 w-full rounded-lg border-slate-300">
            @error('name') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
        </div>
        <div>
            <label class="block text-sm font-medium">Descripción</label>
            <textarea wire:model="description" rows="3" class="mt-1 w-full rounded-lg border-slate-300"></textarea>
        </div>
        <div>
            <label class="block text-sm font-medium">Estado</label>
            <select wire:model="status" class="mt-1 rounded-lg border-slate-300">
                <option value="draft">Borrador</option>
                <option value="active">Activo</option>
                <option value="inactive">Inactivo</option>
            </select>
        </div>
        <div class="flex gap-3">
            <button type="submit" class="bg-blue-700 text-white font-semibold px-6 py-2.5 rounded-lg">Guardar</button>
            <a href="{{ route('credit-products.index') }}" class="px-6 py-2.5 rounded-lg border border-slate-300 text-slate-700">Cancelar</a>
        </div>
    </form>
</div>