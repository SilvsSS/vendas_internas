<?php

namespace App\Livewire\Admin;

use App\Models\PurchaseIntent;
use Livewire\Component;
use Livewire\WithPagination;

class PurchaseIntentList extends Component
{
    use WithPagination;

    public string $statusFilter = '';
    public string $search = '';

    public function updatingStatusFilter(): void
    {
        $this->resetPage();
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updateStatus(int $id, string $status): void
    {
        PurchaseIntent::findOrFail($id)->update(['status' => $status]);
        session()->flash('success', 'Status atualizado.');
    }

    public function render()
    {
        $intents = PurchaseIntent::query()
            ->with('equipment')
            ->when($this->statusFilter, fn ($q) => $q->where('status', $this->statusFilter))
            ->when($this->search, fn ($q) => $q->where('buyer_name', 'like', "%{$this->search}%")
                ->orWhere('buyer_email', 'like', "%{$this->search}%"))
            ->latest()
            ->paginate(20);

        return view('livewire.admin.purchase-intent-list', [
            'intents'  => $intents,
            'statuses' => [
                'new'       => 'Nova',
                'analyzing' => 'Em Análise',
                'approved'  => 'Aprovada',
                'refused'   => 'Recusada',
                'completed' => 'Concluída',
            ],
        ]);
    }
}
