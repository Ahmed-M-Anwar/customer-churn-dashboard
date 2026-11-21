<?php

namespace App\Actions;

use App\Models\Customer; // Customer to predict.
use App\Models\MlModel; // Active ML model configuration.
use App\Models\Prediction; // Stores the prediction result.
use App\Support\ML\CustomerPayloadMapper; // Maps customer data to ML features.
use Illuminate\Support\Facades\DB; // Ensures atomic persistence.
use Illuminate\Support\Facades\Http; // Communicates with FastAPI.
use RuntimeException; // Reports missing model configuration.

class PredictCustomerChurnAction
{
    public function __construct(
        private CustomerPayloadMapper $mapper,
    ) {}

    public function execute(Customer $customer): Prediction
    {
        $mlModel = MlModel::where('is_active', true)->first();

        if (! $mlModel) {
            throw new RuntimeException('No active ML model found.');
        }

        $payload = $this->mapper->map($customer);

        $response = Http::baseUrl(config('services.ml.url'))
            ->timeout(config('services.ml.timeout'))
            ->post('/predict', $payload);

        $response->throw();

        $result = $response->json();

        return DB::transaction(function () use ($customer, $mlModel, $result) {
            return Prediction::create([
                'customer_id' => $customer->id,
                'ml_model_id' => $mlModel->id,
                'churn_probability' => $result['churn_probability'],
                'predicted_churn' => $result['prediction'] === 'Churn',
                'threshold' => $result['threshold'],
            ]);
        });
    }
}
