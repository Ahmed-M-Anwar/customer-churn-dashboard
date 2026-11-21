<?php

namespace App\Actions;

use App\Models\MlModel; // Active ML model.
use App\Models\Prediction; // Historical customer predictions.
use Illuminate\Support\Facades\DB; // Builds aggregate analytics.
use RuntimeException; // Reports missing active model.

class GetCustomerRiskAnalyticsAction
{
    public function execute(): array
    {
        $mlModel = MlModel::query()
            ->where('is_active', true)
            ->first();

        if (! $mlModel) {
            throw new RuntimeException('No active ML model found.');
        }

        // Get the latest prediction ID for each customer.
        $latestPredictionIds = Prediction::query()
            ->selectRaw('MAX(id) as id')
            ->where('ml_model_id', $mlModel->id)
            ->groupBy('customer_id');

        // Build a query containing only the latest prediction per customer.
        $latestPredictions = Prediction::query()
            ->joinSub(
                $latestPredictionIds,
                'latest_per_customer',
                fn ($join) => $join->on(
                    'predictions.id',
                    '=',
                    'latest_per_customer.id'
                )
            )
            ->select([
                'predictions.customer_id',
                'predictions.churn_probability',
                'predictions.predicted_churn',
            ]);

        // Calculate all metrics in one database query.
        $stats = DB::query()
            ->fromSub($latestPredictions, 'latest_predictions')
            ->selectRaw('COUNT(*) as total_customers')
            ->selectRaw('SUM(CASE WHEN churn_probability < 0.30 THEN 1 ELSE 0 END) as low_risk')
            ->selectRaw('SUM(CASE WHEN churn_probability >= 0.30 AND churn_probability < 0.60 THEN 1 ELSE 0 END) as medium_risk')
            ->selectRaw('SUM(CASE WHEN churn_probability >= 0.60 THEN 1 ELSE 0 END) as high_risk')
            ->selectRaw('SUM(CASE WHEN predicted_churn = 1 THEN 1 ELSE 0 END) as predicted_churn')
            ->selectRaw('AVG(churn_probability) as average_probability')
            ->first();

        $total = (int) $stats->total_customers;

        return [
            'total_customers' => $total,

            'predicted_churn' => (int) $stats->predicted_churn,

            'average_churn_probability' => round(
                (float) ($stats->average_probability ?? 0) * 100,
                2
            ),

            'risk_segments' => [
                $this->segment(
                    'low',
                    'Low Risk',
                    (int) $stats->low_risk,
                    $total,
                    0,
                    30
                ),

                $this->segment(
                    'medium',
                    'Medium Risk',
                    (int) $stats->medium_risk,
                    $total,
                    30,
                    60
                ),

                $this->segment(
                    'high',
                    'High Risk',
                    (int) $stats->high_risk,
                    $total,
                    60,
                    100
                ),
            ],
        ];
    }

    private function segment(
        string $key,
        string $label,
        int $customers,
        int $total,
        int $min,
        int $max
    ): array {
        return [
            'key' => $key,
            'label' => $label,
            'min_probability' => $min,
            'max_probability' => $max,
            'customers' => $customers,
            'percentage' => $total > 0
                ? round(($customers / $total) * 100, 2)
                : 0,
        ];
    }
}
