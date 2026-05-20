<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Equipment;
use Livewire\Component;
use Livewire\WithPagination;

class EquipmentCatalog extends Component
{
    use WithPagination;

    public string $search = '';
    public string $categoryFilter = '';
    public string $statusFilter = 'available';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingCategoryFilter(): void
    {
        $this->resetPage();
    }

    public function updatingStatusFilter(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $equipment = Equipment::query()
            ->with(['category', 'images'])
            ->when($this->search, fn ($q) => $q->where('name', 'like', "%{$this->search}%")
                ->orWhere('short_description', 'like', "%{$this->search}%"))
            ->when($this->categoryFilter, fn ($q) => $q->where('category_id', $this->categoryFilter))
            ->when($this->statusFilter, fn ($q) => $q->where('status', $this->statusFilter))
            ->latest()
            ->paginate(12);

        return view('livewire.equipment-catalog', [
            'equipment'  => $equipment,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }
}
