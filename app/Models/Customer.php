<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model; // Base Eloquent model.
use Illuminate\Database\Eloquent\Relations\HasMany; // One-to-many relationship.

class Customer extends Model
{
    protected $fillable = [
        'customer_id',
        'gender',
        'senior_citizen',
        'partner',
        'dependents',
        'tenure',
        'phone_service',
        'multiple_lines',
        'internet_service',
        'online_security',
        'online_backup',
        'device_protection',
        'tech_support',
        'streaming_tv',
        'streaming_movies',
        'contract',
        'paperless_billing',
        'payment_method',
        'monthly_charges',
        'total_charges',
        'actual_churn',
    ];

    protected function casts(): array
    {
        return [
            'senior_citizen' => 'boolean',
            'partner' => 'boolean',
            'dependents' => 'boolean',
            'phone_service' => 'boolean',
            'paperless_billing' => 'boolean',
            'actual_churn' => 'boolean',
            'monthly_charges' => 'decimal:2',
            'total_charges' => 'decimal:2',
        ];
    }

    public function predictions(): HasMany
    {
        return $this->hasMany(Prediction::class);
    }
}
