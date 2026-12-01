<?php

use App\Http\Controllers\SettingController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', \App\Livewire\Dashboard::class)
        ->middleware('permission:dashboard.financial.view')
        ->name('dashboard');

    Route::get('/users', \App\Livewire\Users\UserList::class)
        ->middleware('permission:users.view')
        ->name('users.index');

    Route::get('/settings', [SettingController::class, 'index'])
        ->middleware('permission:settings.view')
        ->name('settings.index');

    // Customers
    Route::get('/customers', \App\Livewire\Customers\CustomerList::class)
        ->middleware('permission:customers.view')
        ->name('customers.index');
    Route::get('/customers/create', \App\Livewire\Customers\CustomerForm::class)
        ->middleware('permission:customers.create')
        ->name('customers.create');
    Route::get('/customers/{customer}', \App\Livewire\Customers\CustomerShow::class)
        ->middleware('permission:customers.view')
        ->name('customers.show');
    Route::get('/customers/{customer}/edit', \App\Livewire\Customers\CustomerForm::class)
        ->middleware('permission:customers.update')
        ->name('customers.edit');

    Route::get('/customers/{customer}/documents/{document}/download', [\App\Http\Controllers\CustomerDocumentController::class, 'download'])
        ->middleware('permission:customers.documents.view')
        ->name('customers.documents.download');

    // Credit products
    Route::get('/credit-products', \App\Livewire\CreditProducts\CreditProductList::class)
        ->middleware('permission:credit_products.view')
        ->name('credit-products.index');
    Route::get('/credit-products/create', \App\Livewire\CreditProducts\CreditProductForm::class)
        ->middleware('permission:credit_products.create')
        ->name('credit-products.create');
    Route::get('/credit-products/{product}', \App\Livewire\CreditProducts\CreditProductShow::class)
        ->middleware('permission:credit_products.view')
        ->name('credit-products.show');
    Route::get('/credit-products/{product}/edit', \App\Livewire\CreditProducts\CreditProductForm::class)
        ->middleware('permission:credit_products.update')
        ->name('credit-products.edit');
    Route::get('/credit-products/{product}/versions/create', \App\Livewire\CreditProducts\CreditProductVersionForm::class)
        ->middleware('permission:credit_products.create')
        ->name('credit-products.versions.create');
    Route::get('/credit-products/{product}/versions/{version}/edit', \App\Livewire\CreditProducts\CreditProductVersionForm::class)
        ->middleware('permission:credit_products.update')
        ->name('credit-products.versions.edit');

    Route::get('/loan-simulator', \App\Livewire\LoanSimulator\Simulator::class)
        ->middleware('permission:loan_simulations.view')
        ->name('loan-simulator.index');

    // Loan applications
    Route::get('/loan-applications', \App\Livewire\LoanApplications\LoanApplicationList::class)
        ->middleware('permission:loan_applications.view')
        ->name('loan-applications.index');
    Route::get('/loan-applications/create', \App\Livewire\LoanApplications\LoanApplicationForm::class)
        ->middleware('permission:loan_applications.create')
        ->name('loan-applications.create');
    Route::get('/loan-applications/{application}', \App\Livewire\LoanApplications\LoanApplicationShow::class)
        ->middleware('permission:loan_applications.view')
        ->name('loan-applications.show');
    Route::get('/loan-applications/{application}/edit', \App\Livewire\LoanApplications\LoanApplicationForm::class)
        ->middleware('permission:loan_applications.update')
        ->name('loan-applications.edit');

    // Loans
    Route::get('/loans', \App\Livewire\Loans\LoanList::class)
        ->middleware('permission:loans.view')
        ->name('loans.index');
    Route::get('/loans/{loan}', \App\Livewire\Loans\LoanShow::class)
        ->middleware('permission:loans.view')
        ->name('loans.show');

    // Payments
    Route::get('/loan-payments', \App\Livewire\LoanPayments\LoanPaymentList::class)
        ->middleware('permission:loan_payments.view')
        ->name('loan-payments.index');
    Route::get('/loan-payments/create', \App\Livewire\LoanPayments\LoanPaymentForm::class)
        ->middleware('permission:loan_payments.create')
        ->name('loan-payments.create');
    Route::get('/loan-payments/{payment}', \App\Livewire\LoanPayments\LoanPaymentShow::class)
        ->middleware('permission:loan_payments.view')
        ->name('loan-payments.show');

    // Delinquency
    Route::get('/delinquency', \App\Livewire\Delinquency\DelinquencyList::class)
        ->middleware('permission:loan_delinquency.view')
        ->name('delinquency.index');

    // Cash
    Route::get('/cash-boxes', \App\Livewire\Cash\CashBoxList::class)
        ->middleware('permission:cash_boxes.view')
        ->name('cash-boxes.index');
    Route::get('/cash-sessions/{session}', \App\Livewire\Cash\CashSessionShow::class)
        ->middleware('permission:cash_movements.view')
        ->name('cash-sessions.show');

    // Treasury
    Route::get('/treasury', \App\Livewire\Treasury\TreasuryList::class)
        ->middleware('permission:treasury.view')
        ->name('treasury.index');

    // Reports
    Route::get('/reports', \App\Livewire\Reports\ReportsIndex::class)
        ->middleware('permission:reports.view')
        ->name('reports.index');
    Route::get('/reports/portfolio.csv', [\App\Http\Controllers\ReportController::class, 'portfolioCsv'])
        ->middleware('permission:reports.portfolio')
        ->name('reports.portfolio.csv');
    Route::get('/reports/treasury.csv', [\App\Http\Controllers\ReportController::class, 'treasuryCsv'])
        ->middleware('permission:reports.treasury')
        ->name('reports.treasury.csv');

    // Collections (admin)
    Route::get('/collection-assignments', \App\Livewire\Collections\CollectionAssignmentList::class)
        ->middleware('permission:collection_assignments.view')
        ->name('collection-assignments.index');
    Route::get('/collector-settlements', \App\Livewire\Collections\CollectorSettlementReview::class)
        ->middleware('permission:collector_settlements.approve')
        ->name('collector-settlements.index');

    // Collector (mobile)
    Route::get('/collector', \App\Livewire\Collector\CollectorDashboard::class)
        ->middleware('permission:collector_dashboard.view')
        ->name('collector.dashboard');
    Route::get('/collector/portfolio', \App\Livewire\Collector\CollectorPortfolio::class)
        ->middleware('permission:collector_dashboard.view')
        ->name('collector.portfolio');
    Route::get('/collector/actions', \App\Livewire\Collector\CollectorActions::class)
        ->middleware('permission:collection_actions.create')
        ->name('collector.actions');
    Route::get('/collector/settlements', \App\Livewire\Collector\CollectorSettlements::class)
        ->middleware('permission:collector_settlements.create')
        ->name('collector.settlements');
});

// Logout is handled by Fortify (POST /logout, named 'logout').