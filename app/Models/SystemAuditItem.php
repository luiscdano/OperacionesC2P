<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SystemAuditItem extends Model
{
    protected $fillable = [
        'system_audit_id',
        'check_name',
        'result',
        'severity',
        'evidence',
        'corrective_action',
        'resolved_at',
    ];

    protected function casts(): array
    {
        return [
            'resolved_at' => 'date',
        ];
    }

    public function systemAudit(): BelongsTo
    {
        return $this->belongsTo(SystemAudit::class);
    }
}
