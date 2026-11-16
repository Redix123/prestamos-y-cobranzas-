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
            'credit_products.view',
            'credit_products.create',
            'credit_products.update',
            'credit_products.publish',
            'credit_products.change_status',
            'credit_products.versions.view',
            'loan_simulations.view',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $customerAll = ['customers.view','customers.create','customers.update','customers.change_status','customers.documents.view','customers.documents.upload','customers.documents.remove','customers.history.view'];
        $cpView = ['credit_products.view', 'credit_products.versions.view'];
        $cpManage = ['credit_products.create', 'credit_products.update', 'credit_products.publish', 'credit_products.change_status'];
        $simView = ['loan_simulations.view'];
        $roles = [
            'superadmin' => $permissions,
            'gerente' => array_merge(['dashboard.view','users.view','audit.view'], $customerAll, $cpView, $cpManage, $simView),
            'analista' => array_merge(['dashboard.view'], $customerAll, $cpView, $simView),
            'cajero' => ['dashboard.view'],
            'cobrador' => ['dashboard.view'],
            'auditor' => ['dashboard.view', 'audit.view', 'customers.view', 'customers.history.view', 'credit_products.view', 'credit_products.versions.view', 'loan_simulations.view'],
        ];

        foreach ($roles as $roleName => $rolePermissions) {
            $role = Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
            $role->syncPermissions($rolePermissions);
        }
    }
}