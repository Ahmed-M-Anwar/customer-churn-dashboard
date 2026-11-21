
<script setup>
// Vue reactive utilities for dashboard state and lifecycle.
import { ref, computed, onMounted } from 'vue';

// Inertia page title management.
import { Head } from '@inertiajs/vue3';

// Dashboard API response.
const dashboard = ref(null);

// Loading and error states.
const loading = ref(true);
const error = ref(null);

// Fetch dashboard statistics from Laravel.
const fetchDashboard = async () => {
    loading.value = true;
    error.value = null;

    try {
        const response = await fetch('/api/dashboard', {
            headers: {
                Accept: 'application/json',
            },
        });

        if (!response.ok) {
            throw new Error(`Request failed: ${response.status}`);
        }

        dashboard.value = await response.json();
    } catch (exception) {
        error.value = exception.message || 'Failed to load dashboard.';
    } finally {
        loading.value = false;
    }
};

// Contract statistics with calculated churn rates.
const contracts = computed(() => {
    return (dashboard.value?.churn_by_contract ?? []).map((item) => {
        const total = Number(item.total);
        const churned = Number(item.churned);

        return {
            ...item,
            total,
            churned,
            churnRate: total ? (churned / total) * 100 : 0,
        };
    });
});

// Format dates for the recent predictions table.
const formatDate = (date) => {
    if (!date) return '-';

    return new Intl.DateTimeFormat('en-US', {
        dateStyle: 'medium',
        timeStyle: 'short',
    }).format(new Date(date));
};

// Convert probability into a percentage.
const formatProbability = (probability) => {
    return `${(Number(probability) * 100).toFixed(2)}%`;
};

// Load data when the page is mounted.
onMounted(fetchDashboard);
</script>

<template>
    <Head title="Customer Intelligence Dashboard" />

    <div class="w-full min-w-0 space-y-8 bg-slate-50 p-4 md:p-6 lg:p-8 dark:bg-slate-950">

        <!-- Page Header -->
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <p class="text-sm font-medium text-indigo-600 dark:text-indigo-400">
                    CUSTOMER INTELLIGENCE
                </p>

                <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 dark:text-white">
                    Dashboard Overview
                </h1>

                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                    Monitor customer retention and churn predictions.
                </p>
            </div>

            <button
                @click="fetchDashboard"
                :disabled="loading"
                class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700 disabled:opacity-50"
            >
                {{ loading ? 'Loading...' : 'Refresh Data' }}
            </button>
        </div>

        <!-- Error State -->
        <div
            v-if="error"
            class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700 dark:border-red-900 dark:bg-red-950 dark:text-red-300"
        >
            {{ error }}
        </div>

        <!-- Loading State -->
        <div
            v-else-if="loading && !dashboard"
            class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4"
        >
            <div
                v-for="item in 4"
                :key="item"
                class="h-32 animate-pulse rounded-2xl bg-slate-200 dark:bg-slate-800"
            />
        </div>

        <template v-else-if="dashboard">

            <!-- KPI Cards -->
            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <p class="text-sm text-slate-500 dark:text-slate-400">
                        Total Customers
                    </p>

                    <p class="mt-3 text-3xl font-bold text-slate-900 dark:text-white">
                        {{ dashboard.overview.total_customers.toLocaleString() }}
                    </p>

                    <p class="mt-2 text-xs text-slate-400">
                        Customers in dataset
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <p class="text-sm text-slate-500 dark:text-slate-400">
                        Actual Churn Rate
                    </p>

                    <p class="mt-3 text-3xl font-bold text-red-500">
                        {{ dashboard.overview.actual_churn_rate }}%
                    </p>

                    <p class="mt-2 text-xs text-slate-400">
                        {{ dashboard.overview.actual_churned.toLocaleString() }} customers churned
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <p class="text-sm text-slate-500 dark:text-slate-400">
                        Predicted Churn
                    </p>

                    <p class="mt-3 text-3xl font-bold text-amber-500">
                        {{ dashboard.overview.predicted_churn.toLocaleString() }}
                    </p>

                    <p class="mt-2 text-xs text-slate-400">
                        Positive predictions recorded
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <p class="text-sm text-slate-500 dark:text-slate-400">
                        Average Churn Probability
                    </p>

                    <p class="mt-3 text-3xl font-bold text-indigo-600 dark:text-indigo-400">
                        {{ dashboard.overview.average_churn_probability }}%
                    </p>

                    <p class="mt-2 text-xs text-slate-400">
                        Across recorded predictions
                    </p>
                </div>

            </div>

            <section
                v-if="dashboard?.risk_analytics"
                class="rounded-xl border border-slate-200 bg-white p-6 dark:border-slate-700 dark:bg-slate-900"
            >
                <div class="mb-6">
                    <h2 class="text-lg font-semibold text-slate-900 dark:text-white">
                        Customer Risk Segments
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Latest prediction for each customer
                    </p>
                </div>

                <div class="grid gap-4 md:grid-cols-3">
                    <div
                        v-for="segment in dashboard.risk_analytics.risk_segments"
                        :key="segment.key"
                        class="rounded-xl border border-slate-200 p-5 dark:border-slate-700"
                    >
                        <p class="text-sm font-medium text-slate-500">
                            {{ segment.label }}
                        </p>

                        <p class="mt-3 text-3xl font-bold text-slate-900 dark:text-white">
                            {{ segment.customers.toLocaleString() }}
                        </p>

                        <p class="mt-1 text-sm text-slate-500">
                            {{ segment.percentage }}% of customers
                        </p>

                        <div class="mt-4 h-2 overflow-hidden rounded-full bg-slate-100 dark:bg-slate-800">
                            <div
                                class="h-full rounded-full"
                                :class="{
                                    'bg-emerald-500': segment.key === 'low',
                                    'bg-amber-500': segment.key === 'medium',
                                    'bg-red-500': segment.key === 'high',
                                }"
                                :style="{ width: `${segment.percentage}%` }"
                            />
                        </div>

                        <p class="mt-3 text-xs text-slate-500">
                            {{ segment.min_probability }}% –
                            {{ segment.max_probability }}%
                            churn probability
                        </p>
                    </div>
                </div>
            </section>

            <!-- Analytics -->
            <div class="grid gap-6 xl:grid-cols-2">

                <!-- Contract Analysis -->
                <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <div class="mb-6">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">
                            Churn by Contract
                        </h2>

                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                            Actual customer churn across contract types
                        </p>
                    </div>

                    <div class="space-y-6">
                        <div
                            v-for="contract in contracts"
                            :key="contract.contract"
                        >
                            <div class="mb-2 flex items-center justify-between gap-3">
                                <span class="text-sm font-medium text-slate-700 dark:text-slate-200">
                                    {{ contract.contract }}
                                </span>

                                <span class="text-sm font-semibold text-red-500">
                                    {{ contract.churnRate.toFixed(2) }}%
                                </span>
                            </div>

                            <div class="h-3 overflow-hidden rounded-full bg-slate-100 dark:bg-slate-800">
                                <div
                                    class="h-full rounded-full bg-red-500 transition-all duration-700"
                                    :style="{ width: `${contract.churnRate}%` }"
                                />
                            </div>

                            <div class="mt-2 flex justify-between text-xs text-slate-400">
                                <span>{{ contract.churned.toLocaleString() }} churned</span>
                                <span>{{ contract.total.toLocaleString() }} customers</span>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Dataset Summary -->
                <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <div class="mb-6">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">
                            Customer Retention
                        </h2>

                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                            Actual churn versus retained customers
                        </p>
                    </div>

                    <div class="mb-5">
                        <div class="mb-2 flex justify-between text-sm">
                            <span class="font-medium text-slate-600 dark:text-slate-300">
                                Churned Customers
                            </span>

                            <span class="font-bold text-red-500">
                                {{ dashboard.overview.actual_churn_rate }}%
                            </span>
                        </div>

                        <div class="flex h-5 overflow-hidden rounded-full bg-slate-100 dark:bg-slate-800">
                            <div
                                class="bg-red-500"
                                :style="{ width: `${dashboard.overview.actual_churn_rate}%` }"
                            />

                            <div class="flex-1 bg-emerald-500" />
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="rounded-xl bg-red-50 p-4 dark:bg-red-950/30">
                            <p class="text-xs text-red-600 dark:text-red-400">
                                Churned
                            </p>

                            <p class="mt-2 text-2xl font-bold text-red-600 dark:text-red-400">
                                {{ dashboard.overview.actual_churned.toLocaleString() }}
                            </p>
                        </div>

                        <div class="rounded-xl bg-emerald-50 p-4 dark:bg-emerald-950/30">
                            <p class="text-xs text-emerald-600 dark:text-emerald-400">
                                Retained
                            </p>

                            <p class="mt-2 text-2xl font-bold text-emerald-600 dark:text-emerald-400">
                                {{ (dashboard.overview.total_customers - dashboard.overview.actual_churned).toLocaleString() }}
                            </p>
                        </div>
                    </div>
                </section>

            </div>

            <!-- Recent Predictions -->
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">

                <div class="flex items-center justify-between border-b border-slate-100 p-6 dark:border-slate-800">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">
                            Recent Predictions
                        </h2>

                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                            Latest customer churn predictions
                        </p>
                    </div>

                    <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-600 dark:bg-indigo-950 dark:text-indigo-400">
                        {{ dashboard.recent_predictions.length }} Records
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase text-slate-500 dark:bg-slate-800/50 dark:text-slate-400">
                            <tr>
                                <th class="px-6 py-4">Customer ID</th>
                                <th class="px-6 py-4">Contract</th>
                                <th class="px-6 py-4">Probability</th>
                                <th class="px-6 py-4">Prediction</th>
                                <th class="px-6 py-4">Date</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                            <tr
                                v-for="prediction in dashboard.recent_predictions"
                                :key="prediction.id"
                                class="transition hover:bg-slate-50 dark:hover:bg-slate-800/40"
                            >
                                <td class="whitespace-nowrap px-6 py-4 font-medium text-slate-900 dark:text-white">
                                    {{ prediction.customer?.customer_id ?? '-' }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-slate-600 dark:text-slate-300">
                                    {{ prediction.customer?.contract ?? '-' }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 font-semibold text-slate-700 dark:text-slate-200">
                                    {{ formatProbability(prediction.churn_probability) }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4">
                                    <span
                                        :class="prediction.predicted_churn
                                            ? 'bg-red-50 text-red-600 dark:bg-red-950 dark:text-red-400'
                                            : 'bg-emerald-50 text-emerald-600 dark:bg-emerald-950 dark:text-emerald-400'"
                                        class="rounded-full px-3 py-1 text-xs font-semibold"
                                    >
                                        {{ prediction.predicted_churn ? 'Churn' : 'Retained' }}
                                    </span>
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-slate-500 dark:text-slate-400">
                                    {{ formatDate(prediction.created_at) }}
                                </td>
                            </tr>

                            <tr v-if="!dashboard.recent_predictions.length">
                                <td colspan="5" class="px-6 py-10 text-center text-slate-400">
                                    No predictions recorded yet.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

        </template>
    </div>
</template>
