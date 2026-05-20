<?php

namespace App\Livewire\Admin;

use App\Models\Category;
use App\Models\Equipment;
use App\Models\EquipmentImage;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class EquipmentManager extends Component
{
    use WithPagination, WithFileUploads;

    public string $search = '';
    public bool $showForm = false;
    public ?int $editingId = null;

    public string $name = '';
    public string $shortDescription = '';
    public string $description = '';
    public string $characteristics = '';
    public string $price = '';
    public string $status = 'available';
    public string $categoryId = '';
    public $mainImage = null;
    public array $additionalImages = [];
    public array $existingImages = [];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function openCreate(): void
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function openEdit(int $id): void
    {
        $equipment = Equipment::with('images')->findOrFail($id);
        $this->editingId        = $id;
        $this->name             = $equipment->name;
        $this->shortDescription = $equipment->short_description;
        $this->description      = $equipment->description;
        $this->characteristics  = $equipment->characteristics ?? '';
        $this->price            = (string) $equipment->price;
        $this->status           = $equipment->status;
        $this->categoryId       = (string) ($equipment->category_id ?? '');
        $this->mainImage        = null;
        $this->additionalImages = [];
        $this->existingImages   = $equipment->images
            ->map(fn ($img) => ['id' => $img->id, 'url' => asset('storage/' . $img->image_path)])
            ->toArray();
        $this->showForm = true;
    }

    public function closeForm(): void
    {
        $this->showForm = false;
        $this->resetForm();
    }

    public function deleteImage(int $imageId): void
    {
        $image = EquipmentImage::findOrFail($imageId);
        Storage::disk('public')->delete($image->image_path);
        $image->delete();

        $this->existingImages = array_values(
            array_filter($this->existingImages, fn ($img) => $img['id'] !== $imageId)
        );
    }

    public function save(): void
    {
        $this->validate([
            'name'               => 'required|min:2|max:255',
            'shortDescription'   => 'required|min:10|max:500',
            'description'        => 'required|min:10',
            'characteristics'    => 'nullable|max:2000',
            'price'              => 'required|numeric|min:0',
            'status'             => 'required|in:available,reserved,sold,inactive',
            'categoryId'         => 'required|exists:categories,id',
            'mainImage'          => 'nullable|image|max:5120',
            'additionalImages.*' => 'nullable|image|max:5120',
        ]);

        $data = [
            'name'              => $this->name,
            'short_description' => $this->shortDescription,
            'description'       => $this->description,
            'characteristics'   => $this->characteristics ?: null,
            'price'             => $this->price,
            'status'            => $this->status,
            'category_id'       => $this->categoryId ?: null,
        ];

        if ($this->mainImage) {
            $data['main_image'] = $this->mainImage->store('equipment/images', 'public');
        }

        if ($this->editingId) {
            $equipment = Equipment::findOrFail($this->editingId);
            if ($equipment->name !== $this->name) {
                $data['slug'] = $this->uniqueSlug(Str::slug($this->name), $this->editingId);
            }
            $equipment->update($data);
            session()->flash('success', 'Equipamento atualizado com sucesso!');
        } else {
            $data['slug'] = $this->uniqueSlug(Str::slug($this->name));
            $equipment = Equipment::create($data);
            session()->flash('success', 'Equipamento cadastrado com sucesso!');
        }

        $nextOrder = EquipmentImage::where('equipment_id', $equipment->id)->max('order') ?? -1;
        foreach ($this->additionalImages as $index => $image) {
            $path = $image->store('equipment/images', 'public');
            EquipmentImage::create([
                'equipment_id' => $equipment->id,
                'image_path'   => $path,
                'order'        => $nextOrder + $index + 1,
            ]);
        }

        $this->showForm = false;
        $this->resetForm();
    }

    public function deactivate(int $id): void
    {
        Equipment::findOrFail($id)->update(['status' => 'inactive']);
        session()->flash('success', 'Equipamento desativado.');
    }

    private function uniqueSlug(string $base, ?int $excludeId = null): string
    {
        $slug  = $base;
        $count = 1;

        while (
            Equipment::where('slug', $slug)
                ->when($excludeId, fn ($q) => $q->where('id', '!=', $excludeId))
                ->exists()
        ) {
            $slug = $base . '-' . $count++;
        }

        return $slug;
    }

    private function resetForm(): void
    {
        $this->reset([
            'name', 'shortDescription', 'description', 'characteristics',
            'price', 'categoryId', 'mainImage', 'additionalImages', 'existingImages', 'editingId',
        ]);
        $this->status = 'available';
        $this->resetValidation();
    }

    public function render()
    {
        $equipment = Equipment::query()
            ->with('category')
            ->when($this->search, fn ($q) => $q->where('name', 'like', "%{$this->search}%"))
            ->latest()
            ->paginate(15);

        return view('livewire.admin.equipment-manager', [
            'equipment'  => $equipment,
            'categories' => Category::orderBy('name')->get(),
            'statuses'   => [
                'available' => 'Disponível',
                'reserved'  => 'Reservado',
                'sold'      => 'Vendido',
                'inactive'  => 'Inativo',
            ],
        ]);
    }
}
