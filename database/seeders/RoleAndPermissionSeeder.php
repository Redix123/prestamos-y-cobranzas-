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
            'loan_payments.view',
            'loan_payments.create',
            'loan_payments.reverse',
            'loan_payments.receipts.view',
            'loan_balances.view',
            'loan_delinquency.view',
            'cash_boxes.view',
            'cash_boxes.manage',
            'cash_sessions.open',
            'cash_sessions.close',
            'cash_movements.view',
            'cash_movements.adjust',
            'cash_counts.create',
            'treasury.view',
            'treasury.reconcile',
            'collection_assignments.view',
            'collection_assignments.manage',
            'collection_actions.create',
            'collection_actions.view',
            'collection_promises.manage',
            'collector_dashboard.view',
            'collector_payments.create',
            'collector_settlements.create',
            'collector_settlements.view',
            'collector_settlements.approve',
            'reports.view',
            'reports.portfolio',
            'reports.payments',
            'reports.delinquency',
            'reports.disbursements',
            'reports.treasury',
            'reports.collectors',
            'reports.audit',
            'reports.export',
            'dashboard.financial.view',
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
        $payView = ['loan_payments.view','loan_payments.receipts.view','loan_balances.view'];
        $payCreate = ['loan_payments.create'];
        $payReverse = ['loan_payments.reverse'];
        $delinqView = ['loan_delinquency.view'];
        $cashView = ['cash_boxes.view','cash_movements.view','cash_counts.create'];
        $cashManage = ['cash_boxes.manage','cash_sessions.open','cash_sessions.close','cash_movements.adjust'];
        $treasuryView = ['treasury.view','treasury.reconcile'];
        $collView = ['collection_assignments.view','collection_actions.view','collector_dashboard.view','collector_settlements.view'];
        $collManage = ['collection_assignments.manage','collection_actions.create','collection_promises.manage','collector_payments.create','collector_settlements.create','collector_settlements.approve'];
        $reportView = ['reports.view','reports.portfolio','reports.payments','reports.delinquency','reports.disbursements','reports.treasury','reports.collectors','reports.audit','reports.export','dashboard.financial.view'];
        $roles = [
            'superadmin' => $permissions,
            'gerente' => array_merge(['dashboard.view','users.view','audit.view'], $customerAll, $cpView, $cpManage, $simView, $loanAppView, $loanAppApprove, $loanView, $loanDisburse, $payView, $payCreate, $payReverse, $delinqView, $cashView, $cashManage, $treasuryView, $collView, $collManage, $reportView),
            'analista' => array_merge(['dashboard.view'], $customerAll, $cpView, $simView, $loanAppView, $loanAppCreate, $loanAppEval, $loanView, $payView, ['reports.view','reports.portfolio','reports.payments','reports.delinquency','dashboard.financial.view']),
            'cajero' => array_merge(['dashboard.view'], $loanView, ['loans.disburse'], $payView, $payCreate, $cashView, ['cash_sessions.open','cash_sessions.close','cash_counts.create'], ['collector_settlements.approve'], ['reports.view','reports.treasury']),
            'cobrador' => array_merge(['dashboard.view'], ['collection_actions.view','collector_dashboard.view','collector_settlements.view'], ['collection_actions.create','collection_promises.manage','collector_payments.create','collector_settlements.create']),
            'auditor' => ['dashboard.view', 'audit.view', 'customers.view', 'customers.history.view', 'credit_products.view', 'credit_products.versions.view', 'loan_simulations.view', 'loan_applications.view', 'loans.view', 'loans.schedule.view', 'loans.history.view', 'loan_payments.view', 'loan_payments.receipts.view', 'loan_balances.view', 'loan_delinquency.view', 'cash_boxes.view', 'cash_movements.view', 'treasury.view', 'collection_assignments.view', 'collection_actions.view', 'collector_dashboard.view', 'collector_settlements.view', 'reports.view', 'reports.portfolio', 'reports.payments', 'reports.delinquency', 'reports.disbursements', 'reports.treasury', 'reports.collectors', 'reports.audit', 'reports.export', 'dashboard.financial.view'],
        ];

        foreach ($roles as $roleName => $rolePermissions) {
            $role = Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
            $role->syncPermissions($rolePermissions);
        }
    }
}