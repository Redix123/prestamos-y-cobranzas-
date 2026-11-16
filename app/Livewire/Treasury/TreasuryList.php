<?php

namespace App\Livewire\Treasury;

use App\Models\CashMovement;
use Livewire\Component;
use Livewire\WithPagination;

class TreasuryList extends Component
{
    use WithPagination;

    public function render()
    {
        $movements = CashMovement::with(['session.box', 'recorder'])->orderByDesc('id')->paginate(20);
        return view('livewire.treasury.treasury-list', compact('movements'))
            ->layout('layouts.admin');
    }
}