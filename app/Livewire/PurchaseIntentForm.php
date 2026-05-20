<?php

namespace App\Livewire;

use App\Models\Equipment;
use App\Models\PurchaseIntent;
use Livewire\Attributes\Validate;
use Livewire\Component;

class PurchaseIntentForm extends Component
{
    public Equipment $equipment;
    public bool $showForm = false;
    public bool $submitted = false;

    #[Validate('required|min:3|max:255')]
    public string $buyerName = '';

    #[Validate('required|email|max:255')]
    public string $buyerEmail = '';

    #[Validate('nullable|max:20')]
    public string $buyerPhone = '';

    #[Validate('nullable|max:1000')]
    public string $notes = '';

    public function mount(Equipment $equipment): void
    {
        $this->equipment = $equipment;
    }

    public function openForm(): void
    {
        $this->showForm = true;
        $this->submitted = false;
    }

    public function closeForm(): void
    {
        $this->showForm = false;
        $this->reset(['buyerName', 'buyerEmail', 'buyerPhone', 'notes']);
        $this->resetValidation();
    }

    public function submit(): void
    {
        $this->validate();

        PurchaseIntent::create([
            'equipment_id' => $this->equipment->id,
            'buyer_name'   => $this->buyerName,
            'buyer_email'  => $this->buyerEmail,
            'buyer_phone'  => $this->buyerPhone ?: null,
            'notes'        => $this->notes ?: null,
        ]);

        $this->showForm = false;
        $this->submitted = true;
        $this->reset(['buyerName', 'buyerEmail', 'buyerPhone', 'notes']);
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.purchase-intent-form');
    }
}
