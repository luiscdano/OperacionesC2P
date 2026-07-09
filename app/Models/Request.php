<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Request extends Model
{
    protected $fillable = [
        'project_id',
        'discipline_id',
        'requested_by',
        'priority',
        'required_date',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'required_date' => 'date',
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

    public function items(): HasMany
    {
        return $this->hasMany(RequestItem::class);
    }
}
