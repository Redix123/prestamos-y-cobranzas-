<?php

namespace App\Livewire\Collector;

use App\Models\CollectionAssignment;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CollectorPortfolio extends Component
{
    public function render()
    {
        $user = Auth::user();
        $assignments = CollectionAssignment::where('collector_id', $user->id)->where('status', 'active')
            ->with(['loan.customer', 'loan.activeSchedule.installments'])->get();
        return view('livewire.collector.collector-portfolio', compact('assignments'))
            ->layout('layouts.admin');
    }
}