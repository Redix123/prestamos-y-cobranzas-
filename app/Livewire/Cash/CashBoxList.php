<?php

namespace App\Livewire\Cash;

use App\Models\CashBox;
use App\Services\CashBoxService;
use App\Services\CashSessionService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class CashBoxList extends Component
{
    use WithPagination;

    public string $code = '';
    public string $name = '';
    public string $description = '';
    public ?int $openBoxId = null;
    public string $opening_amount = '';

    public function createBox(CashBoxService $service): void
    {
        abort_unless(Auth::user()?->can('cash_boxes.manage'), 403);
        $this->validate(['code' => 'required|string|max:30|unique:cash_boxes,code', 'name' => 'required|string|max:150']);
        $service->create(['code' => $this->code, 'name' => $this->name, 'description' => $this->description], Auth::id());
        $this->reset(['code','name','description']);
        session()->flash('success', 'Caja creada.');
    }

    public function openSession(int $boxId, CashSessionService $service): void
    {
        abort_unless(Auth::user()?->can('cash_sessions.open'), 403);
        $box = CashBox::findOrFail($boxId);
        $service->open($box, $this->opening_amount ?: '0', Auth::id());
        session()->flash('success', 'Sesión abierta.');
        $this->openBoxId = null;
        $this->opening_amount = '';
    }

    public function render()
    {
        return view('livewire.cash.cash-box-list', [
            'boxes' => CashBox::with('openSession')->paginate(15),
        ])->layout('layouts.admin');
    }
}