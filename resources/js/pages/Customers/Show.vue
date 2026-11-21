<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';

interface Prediction {
    id: number;
    churn_probability: number;
    predicted_churn: boolean;
    threshold: number;
    created_at: string;
    ml_model?: {
        name: string;
        version: string;
        algorithm: string | null;
    };
}

interface Customer {
    id: number;
    customer_id: string;
    gender: string;
    senior_citizen: boolean;
    partner: boolean;
    dependents: boolean;
    tenure: number;
    phone_service: boolean;
    multiple_lines: string;
    internet_service: string;
    online_security: string;
    online_backup: string;
    device_protection: string;
    tech_support: string;
    streaming_tv: string;
    streaming_movies: string;
    contract: string;
    paperless_billing: boolean;
    payment_method: string;
    monthly_charges: number;
    total_charges: number;
    actual_churn: boolean;
    predictions: Prediction[];
}

const props = defineProps<{
    customer: Customer;
    errors: {
        prediction?: string;
    };
}>();

const processing = ref(false);

function runPrediction() {
    processing.value = true;

    router.post(
        `/customers/${props.customer.id}/predict`,
        {},
        {
            preserveScroll: true,
            onFinish: () => {
                processing.value = false;
            },
        },
    );
}

function formatDate(date: string) {
    return new Date(date).toLocaleString();
}

function formatPercentage(value: number) {
    return `${(value * 100).toFixed(2)}%`;
}
</script>

<template>
    <Head :title="`Customer ${customer.customer_id}`" />

    <div class="space-y-6 p-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <a href="/customers" class="text-sm text-indigo-600 hover:underline">
                    ← Back to Customers
                </a>

                <h1 class="mt-2 text-2xl font-bold text-slate-900 dark:text-white">
                    {{ customer.customer_id }}
                </h1>

                <p class="mt-1 text-sm text-slate-500">
                    Customer details and churn prediction
                </p>
            </div>

            <button
                type="button"
                @click="runPrediction"
                :disabled="processing"
                class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-50"
            >
                {{ processing ? 'Running Prediction...' : 'Run Prediction' }}
            </button>
        </div>

        <div
            v-if="errors.prediction"
            class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700"
        >
            {{ errors.prediction }}
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-xl border border-slate-200 bg-white p-5 dark:border-slate-700 dark:bg-slate-900">
                <p class="text-sm text-slate-500">Tenure</p>
                <p class="mt-2 text-2xl font-bold">{{ customer.tenure }} months</p>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-5 dark:border-slate-700 dark:bg-slate-900">
                <p class="text-sm text-slate-500">Monthly Charges</p>
                <p class="mt-2 text-2xl font-bold">${{ Number(customer.monthly_charges).toFixed(2) }}</p>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-5 dark:border-slate-700 dark:bg-slate-900">
                <p class="text-sm text-slate-500">Total Charges</p>
                <p class="mt-2 text-2xl font-bold">${{ Number(customer.total_charges).toFixed(2) }}</p>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-5 dark:border-slate-700 dark:bg-slate-900">
                <p class="text-sm text-slate-500">Actual Churn</p>
                <p
                    class="mt-2 text-xl font-bold"
                    :class="customer.actual_churn ? 'text-red-600' : 'text-emerald-600'"
                >
                    {{ customer.actual_churn ? 'Churned' : 'Active' }}
                </p>
            </div>
        </div>

        <section class="rounded-xl border border-slate-200 bg-white p-6 dark:border-slate-700 dark:bg-slate-900">
            <h2 class="mb-5 text-lg font-semibold">Customer Information</h2>

            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <p class="text-sm text-slate-500">Gender</p>
                    <p class="mt-1 font-medium">{{ customer.gender }}</p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Senior Citizen</p>
                    <p class="mt-1 font-medium">{{ customer.senior_citizen ? 'Yes' : 'No' }}</p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Partner</p>
                    <p class="mt-1 font-medium">{{ customer.partner ? 'Yes' : 'No' }}</p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Dependents</p>
                    <p class="mt-1 font-medium">{{ customer.dependents ? 'Yes' : 'No' }}</p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Phone Service</p>
                    <p class="mt-1 font-medium">{{ customer.phone_service ? 'Yes' : 'No' }}</p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Multiple Lines</p>
                    <p class="mt-1 font-medium">{{ customer.multiple_lines }}</p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Internet Service</p>
                    <p class="mt-1 font-medium">{{ customer.internet_service }}</p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Online Security</p>
                    <p class="mt-1 font-medium">{{ customer.online_security }}</p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Online Backup</p>
                    <p class="mt-1 font-medium">{{ customer.online_backup }}</p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Device Protection</p>
                    <p class="mt-1 font-medium">{{ customer.device_protection }}</p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Tech Support</p>
                    <p class="mt-1 font-medium">{{ customer.tech_support }}</p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Streaming TV</p>
                    <p class="mt-1 font-medium">{{ customer.streaming_tv }}</p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Streaming Movies</p>
                    <p class="mt-1 font-medium">{{ customer.streaming_movies }}</p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Contract</p>
                    <p class="mt-1 font-medium">{{ customer.contract }}</p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Paperless Billing</p>
                    <p class="mt-1 font-medium">{{ customer.paperless_billing ? 'Yes' : 'No' }}</p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Payment Method</p>
                    <p class="mt-1 font-medium">{{ customer.payment_method }}</p>
                </div>
            </div>
        </section>

        <section class="rounded-xl border border-slate-200 bg-white p-6 dark:border-slate-700 dark:bg-slate-900">
            <h2 class="mb-5 text-lg font-semibold">Prediction History</h2>

            <div v-if="customer.predictions.length" class="space-y-4">
                <div
                    v-for="prediction in customer.predictions"
                    :key="prediction.id"
                    class="flex flex-wrap items-center justify-between gap-4 rounded-lg border border-slate-200 p-4 dark:border-slate-700"
                >
                    <div>
                        <p class="font-semibold">
                            {{ prediction.predicted_churn ? 'Predicted Churn' : 'Predicted Active' }}
                        </p>

                        <p class="mt-1 text-sm text-slate-500">
                            {{ formatDate(prediction.created_at) }}
                        </p>

                        <p v-if="prediction.ml_model" class="mt-1 text-xs text-slate-500">
                            {{ prediction.ml_model.name }} · v{{ prediction.ml_model.version }}
                        </p>
                    </div>

                    <div class="text-right">
                        <p class="text-xl font-bold">
                            {{ formatPercentage(prediction.churn_probability) }}
                        </p>
                        <p class="text-xs text-slate-500">Churn Probability</p>
                    </div>
                </div>
            </div>

            <p v-else class="text-sm text-slate-500">
                No predictions yet. Run your first prediction.
            </p>
        </section>
    </div>
</template>
