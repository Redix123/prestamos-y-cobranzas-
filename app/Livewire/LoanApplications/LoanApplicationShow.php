<?php

namespace App\Livewire\LoanApplications;

use App\Models\LoanApplication;
use App\Services\LoanApprovalService;
use App\Services\LoanApplicationService;
use App\Services\LoanEvaluationService;
use App\Services\LoanOriginationService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class LoanApplicationShow extends Component
{
    public LoanApplication $application;
    public string $tab = 'summary';

    // evaluation fields
    public string $declared_monthly_income = '';
    public string $declared_monthly_expenses = '';
    public string $existing_monthly_obligations = '';
    public string $recommendation = 'review';
    public string $observations = '';

    // approval
    public string $approved_amount = '';
    public int $approved_installments = 1;
    public string $decision_reason = '';

    // disbursement prep
    public string $disbursement_date = '';

    public function mount(LoanApplication $application): void
    {
        $this->application = $application->load(['customer', 'product', 'version', 'evaluations.evaluator', 'decisions.actor']);
        $this->approved_amount = (string) $application->requested_amount;
        $this->approved_installments = $application->requested_installments;
        $this->disbursement_date = $application->proposed_disbursement_date?->toDateString() ?? now()->toDateString();
    }

    public function evaluate(LoanEvaluationService $service): void
    {
        abort_unless(Auth::user()?->can('loan_applications.evaluate'), 403);
        $this->validate([
            'declared_monthly_income' => 'required|numeric|min:0',
            'declared_monthly_expenses' => 'required|numeric|min:0',
            'existing_monthly_obligations' => 'required|numeric|min:0',
            'recommendation' => 'required|in:approve,reject,review',
        ]);
        $service->evaluate($this->application, [
            'declared_monthly_income' => $this->declared_monthly_income,
            'declared_monthly_expenses' => $this->declared_monthly_expenses,
            'existing_monthly_obligations' => $this->existing_monthly_obligations,
            'recommendation' => $this->recommendation,
            'observations' => $this->observations,
        ], Auth::id());
        $this->application->refresh()->load('evaluations.evaluator');
        session()->flash('success', 'Evaluación registrada.');
    }

    public function approve(LoanApprovalService $service): void
    {
        abort_unless(Auth::user()?->can('loan_applications.approve'), 403);
        $this->validate([
            'approved_amount' => 'required|numeric|min:0.01',
            'approved_installments' => 'required|integer|min:1',
        ]);
        $service->approve($this->application, [
            'approved_amount' => $this->approved_amount,
            'approved_installments' => $this->approved_installments,
            'reason' => $this->decision_reason,
        ], Auth::id());
        $this->application->refresh()->load('decisions.actor');
        session()->flash('success', 'Solicitud aprobada.');
    }

    public function reject(LoanApprovalService $service): void
    {
        abort_unless(Auth::user()?->can('loan_applications.reject'), 403);
        $this->validate(['decision_reason' => 'required|string']);
        $service->reject($this->application, $this->decision_reason, Auth::id());
        $this->application->refresh()->load('decisions.actor');
        session()->flash('success', 'Solicitud rechazada.');
    }

    public function formalize(LoanOriginationService $service): void
    {
        abort_unless(Auth::user()?->can('loan_applications.approve') || Auth::user()?->can('loans.disburse'), 403);
        $loan = $service->formalize($this->application, $this->disbursement_date, Auth::id());
        session()->flash('success', 'Crédito formalizado.');
        $this->redirectRoute('loans.show', $loan);
    }

    public function cancel(LoanApplicationService $service): void
    {
        abort_unless(Auth::user()?->can('loan_applications.cancel'), 403);
        $this->validate(['decision_reason' => 'required|string']);
        $service->cancel($this->application, $this->decision_reason, Auth::id());
        $this->application->refresh();
        session()->flash('success', 'Solicitud cancelada.');
    }

    public function render()
    {
        return view('livewire.loan-applications.loan-application-show')->layout('layouts.admin');
    }
}