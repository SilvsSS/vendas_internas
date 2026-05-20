<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Equipment extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'short_description',
        'description',
        'characteristics',
        'price',
        'status',
        'main_image',
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(EquipmentImage::class)->orderBy('order');
    }

    public function purchaseIntents(): HasMany
    {
        return $this->hasMany(PurchaseIntent::class);
    }

    public function isAvailable(): bool
    {
        return $this->status === 'available';
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'available' => 'Disponível',
            'reserved'  => 'Reservado',
            'sold'      => 'Vendido',
            'inactive'  => 'Inativo',
            default     => $this->status,
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'available' => 'green',
            'reserved'  => 'amber',
            'sold'      => 'red',
            'inactive'  => 'gray',
            default     => 'gray',
        };
    }

    public function getMainImageUrlAttribute(): ?string
    {
        return $this->main_image
            ? asset('storage/' . $this->main_image)
            : null;
    }
}
