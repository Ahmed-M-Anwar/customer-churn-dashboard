<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model; // Base Eloquent model.
use Illuminate\Database\Eloquent\Relations\BelongsTo; // Many-to-one relationship.

class Prediction extends Model
{
    protected $fillable = [
        'customer_id',
        'ml_model_id',
        'user_id',
        'churn_probability',
        'predicted_churn',
        'threshold',
    ];

    protected function casts(): array
    {
        return [
            'churn_probability' => 'float',
            'predicted_churn' => 'boolean',
            'threshold' => 'float',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function mlModel(): BelongsTo
    {
        return $this->belongsTo(MlModel::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
