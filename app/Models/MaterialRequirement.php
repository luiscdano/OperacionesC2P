<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaterialRequirement extends Model
{
    protected $fillable = [
        'project_id',
        'discipline_id',
        'material_id',
        'required_quantity',
        'ordered_quantity',
        'received_quantity',
        'used_quantity',
        'unit_cost',
        'notes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'required_quantity' => 'decimal:2',
            'ordered_quantity' => 'decimal:2',
            'received_quantity' => 'decimal:2',
            'used_quantity' => 'decimal:2',
            'unit_cost' => 'decimal:2',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function discipline(): BelongsTo
    {
        return $this->belongsTo(Discipline::class);
    }

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }

    public function getPendingQuantityAttribute(): float
    {
        return max((float) $this->required_quantity - (float) $this->received_quantity, 0);
    }
}
