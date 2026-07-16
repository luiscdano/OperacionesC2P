<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AcademicSubject extends Model
{
    protected $fillable = [
        'code',
        'name',
        'area',
        'level',
        'teacher_name',
        'credits',
        'status',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'credits' => 'integer',
        ];
    }

    public function results(): HasMany
    {
        return $this->hasMany(AcademicResult::class);
    }
}
