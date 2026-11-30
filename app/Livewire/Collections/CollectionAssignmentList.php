<?php

namespace App\Livewire\Collections;

use App\Models\CollectionAssignment;
use App\Models\Loan;
use App\Models\User;
use App\Services\CollectionAssignmentService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class CollectionAssignmentList extends Component
{
    use WithPagination;

    public ?int $loan_id = null;
    public ?int $collector_id = null;
    public string $reason = '';

    public function assign(CollectionAssignmentService $service): void
    {
        abort_unless(Auth::user()?->can('collection_assignments.manage'), 403);
        $this->validate(['loan_id' => 'required|exists:loans,id', 'collector_id' => 'required|exists:users,id']);
        $loan = Loan::findOrFail($this->loan_id);
        $service->assign($loan, $this->collector_id, Auth::id(), $this->reason);
        session()->flash('success', 'Asignación registrada.');
        $this->reset(['loan_id','collector_id','reason']);
    }

    public function render()
    {
        $collectors = User::role('cobrador')->get();
        $loans = Loan::where('status', 'active')->get();
        $assignments = CollectionAssignment::with(['loan.customer','collector'])->orderByDesc('id')->paginate(15);
        return view('livewire.collections.collection-assignment-list', compact('collectors','loans','assignments'))
            ->layout('layouts.admin');
    }
}