<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller; // Base Laravel controller.
use App\Models\Customer; // Customer statistics.
use App\Models\Prediction; // Prediction statistics.
use Illuminate\Http\JsonResponse; // API response type.
use Illuminate\Support\Facades\DB; // Database aggregation queries.
use App\Actions\GetCustomerRiskAnalyticsAction;

class DashboardController extends Controller
{
    public function __invoke(GetCustomerRiskAnalyticsAction $riskAnalytics): JsonResponse
    {
        $totalCustomers = Customer::count();

        $actualChurned = Customer::where('actual_churn', true)->count();

        $predictedChurn = Prediction::where('predicted_churn', true)->count();

        $averageProbability = Prediction::avg('churn_probability');

        $recentPredictions = Prediction::with('customer:id,customer_id,contract')
            ->latest()
            ->limit(10)
            ->get();

        $churnByContract = Customer::query()
            ->select(
                'contract',
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(actual_churn) as churned')
            )
            ->groupBy('contract')
            ->get();

        return response()->json([
            'overview' => [
                'total_customers' => $totalCustomers,
                'actual_churned' => $actualChurned,
                'actual_churn_rate' => $totalCustomers
                    ? round(($actualChurned / $totalCustomers) * 100, 2)
                    : 0,
                'predicted_churn' => $predictedChurn,
                'average_churn_probability' => round(
                    (float) ($averageProbability ?? 0) * 100,
                    2
                ),
            ],
            'churn_by_contract' => $churnByContract,
            'recent_predictions' => $recentPredictions,
            'risk_analytics' => $riskAnalytics->execute(),
        ]);
    }
}
