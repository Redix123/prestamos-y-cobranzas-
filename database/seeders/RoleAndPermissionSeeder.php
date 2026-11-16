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
            'loan_applications.view',
            'loan_applications.create',
            'loan_applications.update',
            'loan_applications.submit',
            'loan_applications.evaluate',
            'loan_applications.approve',
            'loan_applications.reject',
            'loan_applications.cancel',
            'loans.view',
            'loans.disburse',
            'loans.disburse_confirm',
            'loans.schedule.view',
            'loans.history.view',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $customerAll = ['customers.view','customers.create','customers.update','customers.change_status','customers.documents.view','customers.documents.upload','customers.documents.remove','customers.history.view'];
        $cpView = ['credit_products.view', 'credit_products.versions.view'];
        $cpManage = ['credit_products.create', 'credit_products.update', 'credit_products.publish', 'credit_products.change_status'];
        $simView = ['loan_simulations.view'];
        $loanAppView = ['loan_applications.view'];
        $loanAppCreate = ['loan_applications.create','loan_applications.update','loan_applications.submit'];
        $loanAppEval = ['loan_applications.evaluate'];
        $loanAppApprove = ['loan_applications.approve','loan_applications.reject','loan_applications.cancel'];
        $loanView = ['loans.view','loans.schedule.view','loans.history.view'];
        $loanDisburse = ['loans.disburse','loans.disburse_confirm'];
        $roles = [
            'superadmin' => $permissions,
            'gerente' => array_merge(['dashboard.view','users.view','audit.view'], $customerAll, $cpView, $cpManage, $simView, $loanAppView, $loanAppApprove, $loanView, $loanDisburse),
            'analista' => array_merge(['dashboard.view'], $customerAll, $cpView, $simView, $loanAppView, $loanAppCreate, $loanAppEval, $loanView),
            'cajero' => array_merge(['dashboard.view'], $loanView, ['loans.disburse']),
            'cobrador' => ['dashboard.view'],
            'auditor' => ['dashboard.view', 'audit.view', 'customers.view', 'customers.history.view', 'credit_products.view', 'credit_products.versions.view', 'loan_simulations.view', 'loan_applications.view', 'loans.view', 'loans.schedule.view', 'loans.history.view'],
        ];

        foreach ($roles as $roleName => $rolePermissions) {
            $role = Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
            $role->syncPermissions($rolePermissions);
        }
    }
}