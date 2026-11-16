<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'dashboard.view',
            'users.view',
            'users.create',
            'users.update',
            'users.manage_roles',
            'settings.view',
            'settings.update',
            'audit.view',
            'customers.view',
            'customers.create',
            'customers.update',
            'customers.change_status',
            'customers.documents.view',
            'customers.documents.upload',
            'customers.documents.remove',
            'customers.history.view',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $customerAll = ['customers.view','customers.create','customers.update','customers.change_status','customers.documents.view','customers.documents.upload','customers.documents.remove','customers.history.view'];
        $roles = [
            'superadmin' => $permissions,
            'gerente' => array_merge(['dashboard.view','users.view','audit.view'], $customerAll),
            'analista' => array_merge(['dashboard.view'], $customerAll),
            'cajero' => ['dashboard.view'],
            'cobrador' => ['dashboard.view'],
            'auditor' => ['dashboard.view', 'audit.view', 'customers.view', 'customers.history.view'],
        ];

        foreach ($roles as $roleName => $rolePermissions) {
            $role = Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
            $role->syncPermissions($rolePermissions);
        }
    }
}