<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SystemAudit extends Model
{
    protected $fillable = [
        'title',
        'area',
        'severity',
        'status',
        'audited_by',
        'audited_at',
        'due_date',
        'summary',
        'recommendations',
    ];

    protected function casts(): array
    {
        return [
            'audited_at' => 'date',
            'due_date' => 'date',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(SystemAuditItem::class);
    }
}
