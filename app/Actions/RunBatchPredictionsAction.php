<?php

namespace App\Actions;

use App\Models\Customer; // Source of customer features.
use App\Models\MlModel; // Active model configuration.
use App\Support\ML\CustomerPayloadMapper; // Converts customers into ML payloads.
use Illuminate\Support\Facades\DB; // Persists each batch atomically.
use Illuminate\Support\Facades\Http; // Sends batch requests to FastAPI.
use RuntimeException; // Reports invalid model or API responses.

class RunBatchPredictionsAction
{
    private const CHUNK_SIZE = 200;

    public function __construct(
        private CustomerPayloadMapper $mapper,
    ) {}

    public function execute(?int $userId = null): array
    {
        $mlModel = MlModel::where('is_active', true)->first();

        if (! $mlModel) {
            throw new RuntimeException('No active ML model found.');
        }

        $summary = [
            'processed' => 0,
            'churn' => 0,
            'active' => 0,
            'batches' => 0,
        ];

        Customer::query()
            ->select([
                'id',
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
            ])
            ->chunkById(self::CHUNK_SIZE, function ($customers) use (
                $mlModel,
                $userId,
                &$summary
            ) {
                $payload = $customers
                    ->map(fn (Customer $customer) => $this->mapper->map($customer))
                    ->values()
                    ->all();

                $response = Http::baseUrl(config('services.ml.url'))
                    ->timeout(config('services.ml.timeout'))
                    ->post('/predict/batch', [
                        'customers' => $payload,
                    ]);

                $response->throw();

                $results = $response->json('predictions');

                if (
                    ! is_array($results) ||
                    count($results) !== $customers->count()
                ) {
                    throw new RuntimeException(
                        'Invalid batch prediction response.'
                    );
                }

                $now = now();

                $records = [];
                $batchChurn = 0;
                $batchActive = 0;

                foreach ($customers as $index => $customer) {
                    $result = $results[$index];

                    if (
                        ! isset($result['churn_probability'], $result['prediction'], $result['threshold']) ||
                        ! in_array($result['prediction'], ['Churn', 'Active'], true)
                    ) {
                        throw new RuntimeException(
                            'Invalid prediction data received from ML API.'
                        );
                    }

                    $isChurn = $result['prediction'] === 'Churn';

                    $records[] = [
                        'customer_id' => $customer->id,
                        'ml_model_id' => $mlModel->id,
                        'user_id' => $userId,
                        'churn_probability' => $result['churn_probability'],
                        'predicted_churn' => $isChurn,
                        'threshold' => $result['threshold'],
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];

                    $isChurn ? $batchChurn++ : $batchActive++;
                }

                DB::transaction(function () use ($records) {
                    DB::table('predictions')->insert($records);
                });

                $summary['processed'] += count($records);
                $summary['churn'] += $batchChurn;
                $summary['active'] += $batchActive;
                $summary['batches']++;
            });

        return $summary;
    }
}
