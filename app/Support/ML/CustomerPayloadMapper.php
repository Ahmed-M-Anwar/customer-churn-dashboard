<?php

namespace App\Support\ML;

use App\Models\Customer; // Provides the customer features used by the ML model.

class CustomerPayloadMapper
{
    public function map(Customer $customer): array
    {
        return [
            'gender' => $customer->gender,
            'SeniorCitizen' => (int) $customer->senior_citizen,
            'Partner' => $customer->partner ? 'Yes' : 'No',
            'Dependents' => $customer->dependents ? 'Yes' : 'No',
            'tenure' => (int) $customer->tenure,
            'PhoneService' => $customer->phone_service ? 'Yes' : 'No',
            'MultipleLines' => $customer->multiple_lines,
            'InternetService' => $customer->internet_service,
            'OnlineSecurity' => $customer->online_security,
            'OnlineBackup' => $customer->online_backup,
            'DeviceProtection' => $customer->device_protection,
            'TechSupport' => $customer->tech_support,
            'StreamingTV' => $customer->streaming_tv,
            'StreamingMovies' => $customer->streaming_movies,
            'Contract' => $customer->contract,
            'PaperlessBilling' => $customer->paperless_billing ? 'Yes' : 'No',
            'PaymentMethod' => $customer->payment_method,
            'MonthlyCharges' => (float) $customer->monthly_charges,
            'TotalCharges' => (float) $customer->total_charges,
        ];
    }
}
