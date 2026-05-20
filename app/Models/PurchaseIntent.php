<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PurchaseIntent extends Model
{
    use HasFactory;

    protected $fillable = [
        'equipment_id',
        'buyer_name',
        'buyer_email',
        'buyer_phone',
        'notes',
        'status',
    ];

    public function equipment(): BelongsTo
    {
        return $this->belongsTo(Equipment::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'new'       => 'Nova',
            'analyzing' => 'Em Análise',
            'approved'  => 'Aprovada',
            'refused'   => 'Recusada',
            'completed' => 'Concluída',
            default     => $this->status,
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'new'       => 'blue',
            'analyzing' => 'amber',
            'approved'  => 'green',
            'refused'   => 'red',
            'completed' => 'gray',
            default     => 'gray',
        };
    }
}
