<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model; // Base Eloquent model.
use Illuminate\Database\Eloquent\Relations\HasMany; // One-to-many relationship.

class MlModel extends Model
{
    protected $fillable = [
        'name',
        'version',
        'algorithm',
        'threshold',
        'metrics',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'threshold' => 'decimal:4',
            'metrics' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function predictions(): HasMany
    {
        return $this->hasMany(Prediction::class);
    }
}
