<?php

namespace App\Livewire\Users;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Role;

class UserList extends Component
{
    use WithPagination;

    public string $search = '';
    public string $roleFilter = '';

    public bool $showForm = false;
    public ?int $editingUserId = null;
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';
    public string $selectedRole = 'analista';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingRoleFilter(): void
    {
        $this->resetPage();
    }

    public function openCreate(): void
    {
        abort_unless(Auth::user()?->can('users.create'), 403);
        $this->reset(['editingUserId', 'name', 'email', 'password', 'password_confirmation']);
        $this->selectedRole = 'analista';
        $this->showForm = true;
    }

    public function openEdit(int $id): void
    {
        abort_unless(Auth::user()?->can('users.update'), 403);
        $user = User::with('roles')->findOrFail($id);
        $this->editingUserId = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->password = '';
        $this->password_confirmation = '';
        $this->selectedRole = $user->roles->first()?->name ?? 'analista';
        $this->showForm = true;
    }

    public function cancelForm(): void
    {
        $this->reset(['showForm', 'editingUserId', 'name', 'email', 'password', 'password_confirmation']);
    }

    public function save(): void
    {
        if ($this->editingUserId) {
            abort_unless(Auth::user()?->can('users.update'), 403);
        } else {
            abort_unless(Auth::user()?->can('users.create'), 403);
        }

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,'.($this->editingUserId ?? 'NULL')],
            'selectedRole' => ['required', 'string', 'exists:roles,name'],
        ];

        if (!$this->editingUserId || $this->password !== '') {
            $rules['password'] = ['required', 'string', 'min:8', 'confirmed'];
        }

        $this->validate($rules);

        if ($this->editingUserId) {
            $user = User::findOrFail($this->editingUserId);
            $data = [
                'name' => $this->name,
                'email' => $this->email,
            ];
            if ($this->password !== '') {
                $data['password'] = Hash::make($this->password);
            }
            $user->update($data);

            if (Auth::user()?->can('users.manage_roles')) {
                $user->syncRoles([$this->selectedRole]);
            }
            session()->flash('success', 'Usuario actualizado correctamente.');
        } else {
            $user = User::create([
                'name' => $this->name,
                'email' => $this->email,
                'password' => Hash::make($this->password),
            ]);

            if (Auth::user()?->can('users.manage_roles')) {
                $user->syncRoles([$this->selectedRole]);
            }
            session()->flash('success', 'Usuario creado correctamente.');
        }

        $this->cancelForm();
    }

    public function render()
    {
        $users = User::query()
            ->with('roles')
            ->when($this->search, function ($q) {
                $s = $this->search;
                $q->where(fn ($q2) => $q2->where('name', 'like', "%{$s}%")->orWhere('email', 'like', "%{$s}%"));
            })
            ->when($this->roleFilter, fn ($q) => $q->role($this->roleFilter))
            ->orderByDesc('id')
            ->paginate(15);

        $roles = Role::orderBy('name')->pluck('name');

        return view('livewire.users.user-list', compact('users', 'roles'))
            ->layout('layouts.admin');
    }
}