<?php

namespace App\Http\Controllers;

use App\Models\Customer; // Reads customer records from MySQL.
use Illuminate\Http\Request; // Reads search and filter query parameters.
use Inertia\Inertia; // Renders the Vue page with server-side props.
use App\Actions\PredictCustomerChurnAction;
use Illuminate\Support\Facades\Redirect;
use Throwable;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->only([
            'search',
            'contract',
            'churn',
        ]);

        $customers = Customer::query()
            ->select([
                'id',
                'customer_id',
                'gender',
                'tenure',
                'contract',
                'internet_service',
                'monthly_charges',
                'actual_churn',
            ])
            // Search by the original dataset customer ID.
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where('customer_id', 'like', "%{$search}%");
            })
            // Filter by contract type.
            ->when($filters['contract'] ?? null, function ($query, $contract) {
                $query->where('contract', $contract);
            })
            // Filter by actual churn status: 1 = churned, 0 = retained.
            ->when(
                isset($filters['churn']) && in_array((string) $filters['churn'], ['0', '1'], true),
                function ($query) use ($filters) {
                    $query->where('actual_churn', (bool) $filters['churn']);
                }
            )
            ->orderBy('customer_id')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Customers/Index', [
            'customers' => $customers,
            'filters' => $filters,
        ]);
    }

    public function show(Customer $customer)
    {
        $customer->load([
            'predictions' => fn ($query) => $query
                ->with('mlModel:id,name,version,algorithm')
                ->latest()
                ->limit(10),
        ]);

        return Inertia::render('Customers/Show', [
            'customer' => $customer,
        ]);
    }

    public function predict(
        Customer $customer,
        PredictCustomerChurnAction $action
    ) {
        try {
            $action->execute($customer);

            return Redirect::route('customers.show', $customer)
                ->with('success', 'Prediction completed successfully.');
        } catch (Throwable $exception) {
            report($exception);

            return Redirect::back()->withErrors([
                'prediction' => 'Prediction failed. Make sure the ML API is running and try again.',
            ]);
        }
    }
}
