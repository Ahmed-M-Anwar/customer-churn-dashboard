
<script setup>
import { Head, Link, router } from '@inertiajs/vue3'; // Sets the page title and navigates with Inertia.
import { reactive } from 'vue'; // Holds the current filter values.

const props = defineProps({
    customers: {
        type: Object,
        required: true,
    },
    filters: {
        type: Object,
        default: () => ({}),
    },
});

// Initialize filters from the current URL/query parameters.
const form = reactive({
    search: props.filters.search ?? '',
    contract: props.filters.contract ?? '',
    churn: props.filters.churn ?? '',
});

// Apply search and filters without a full page reload.
const applyFilters = () => {
    router.get('/customers', form, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    });
};

// Clear all filters.
const clearFilters = () => {
    form.search = '';
    form.contract = '';
    form.churn = '';

    applyFilters();
};

// Navigate between pagination links.
const goToPage = (url) => {
    if (!url) return;

    router.visit(url, {
        preserveState: true,
        preserveScroll: true,
    });
};

// Format currency values from the dataset.
const formatCurrency = (value) => {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD',
    }).format(Number(value));
};
</script>

<template>
    <Head title="Customers" />

    <div class="min-w-0 space-y-6 p-4 md:p-6 lg:p-8">
        <!-- Page Header -->
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <p class="text-sm font-medium text-indigo-600 dark:text-indigo-400">
                    CUSTOMER INTELLIGENCE
                </p>

                <h1 class="mt-1 text-2xl font-bold text-slate-900 dark:text-white">
                    Customers
                </h1>

                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                    Browse, search, and analyze your customer dataset.
                </p>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white px-4 py-3 dark:border-slate-800 dark:bg-slate-900">
                <p class="text-xs text-slate-500 dark:text-slate-400">
                    Total Customers
                </p>
                <p class="mt-1 text-xl font-bold text-slate-900 dark:text-white">
                    {{ customers.total.toLocaleString() }}
                </p>
            </div>
        </div>

        <!-- Filters -->
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <form
                class="grid gap-4 md:grid-cols-2 xl:grid-cols-4"
                @submit.prevent="applyFilters"
            >
                <div class="xl:col-span-2">
                    <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                        Search Customer ID
                    </label>

                    <input
                        v-model="form.search"
                        type="search"
                        placeholder="e.g. 7590-VHVEG"
                        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-900 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-700 dark:bg-slate-950 dark:text-white"
                    />
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                        Contract
                    </label>

                    <select
                        v-model="form.contract"
                        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-900 outline-none focus:border-indigo-500 dark:border-slate-700 dark:bg-slate-950 dark:text-white"
                    >
                        <option value="">All Contracts</option>
                        <option value="Month-to-month">Month-to-month</option>
                        <option value="One year">One year</option>
                        <option value="Two year">Two year</option>
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                        Churn Status
                    </label>

                    <select
                        v-model="form.churn"
                        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-900 outline-none focus:border-indigo-500 dark:border-slate-700 dark:bg-slate-950 dark:text-white"
                    >
                        <option value="">All Customers</option>
                        <option value="1">Churned</option>
                        <option value="0">Retained</option>
                    </select>
                </div>

                <div class="flex flex-wrap items-center gap-2 md:col-span-2 xl:col-span-4">
                    <button
                        type="submit"
                        class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700"
                    >
                        Apply Filters
                    </button>

                    <button
                        type="button"
                        @click="clearFilters"
                        class="rounded-lg border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800"
                    >
                        Clear Filters
                    </button>
                </div>
            </form>
        </section>

        <!-- Customers Table -->
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="flex flex-col justify-between gap-2 border-b border-slate-100 p-5 sm:flex-row sm:items-center dark:border-slate-800">
                <div>
                    <h2 class="font-bold text-slate-900 dark:text-white">
                        Customer Directory
                    </h2>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                        Showing {{ customers.from ?? 0 }}–{{ customers.to ?? 0 }}
                        of {{ customers.total.toLocaleString() }} customers
                    </p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500 dark:bg-slate-800/50 dark:text-slate-400">
                        <tr>
                            <th class="whitespace-nowrap px-5 py-4">Customer ID</th>
                            <th class="whitespace-nowrap px-5 py-4">Gender</th>
                            <th class="whitespace-nowrap px-5 py-4">Tenure</th>
                            <th class="whitespace-nowrap px-5 py-4">Contract</th>
                            <th class="whitespace-nowrap px-5 py-4">Internet</th>
                            <th class="whitespace-nowrap px-5 py-4">Monthly Charges</th>
                            <th class="whitespace-nowrap px-5 py-4">Actual Churn</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        <tr
                            v-for="customer in customers.data"
                            :key="customer.id"
                            class="transition hover:bg-slate-50 dark:hover:bg-slate-800/40"
                        >
                            <td class="whitespace-nowrap px-5 py-4 font-semibold text-slate-900 dark:text-white">
                                <Link
                                    :href="`/customers/${customer.id}`"
                                    class="font-medium text-indigo-600 hover:text-indigo-800 dark:text-indigo-400"
                                >
                                    {{ customer.customer_id }}
                                </Link>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-slate-600 dark:text-slate-300">
                                {{ customer.gender }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-slate-600 dark:text-slate-300">
                                {{ customer.tenure }} months
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-slate-600 dark:text-slate-300">
                                {{ customer.contract }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-slate-600 dark:text-slate-300">
                                {{ customer.internet_service }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 font-medium text-slate-700 dark:text-slate-200">
                                {{ formatCurrency(customer.monthly_charges) }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                <span
                                    class="rounded-full px-3 py-1 text-xs font-semibold"
                                    :class="customer.actual_churn
                                        ? 'bg-red-50 text-red-600 dark:bg-red-950 dark:text-red-400'
                                        : 'bg-emerald-50 text-emerald-600 dark:bg-emerald-950 dark:text-emerald-400'"
                                >
                                    {{ customer.actual_churn ? 'Churned' : 'Retained' }}
                                </span>
                            </td>
                        </tr>

                        <tr v-if="customers.data.length === 0">
                            <td colspan="7" class="px-5 py-12 text-center text-slate-500 dark:text-slate-400">
                                No customers found matching your filters.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="flex flex-col justify-between gap-4 border-t border-slate-100 p-5 sm:flex-row sm:items-center dark:border-slate-800">
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Showing {{ customers.from ?? 0 }}–{{ customers.to ?? 0 }}
                    of {{ customers.total.toLocaleString() }} customers
                </p>

                <div class="flex items-center gap-1">
                    <!-- Previous -->
                    <button
                        type="button"
                        :disabled="!customers.prev_page_url"
                        @click="goToPage(customers.prev_page_url)"
                        class="rounded-lg border border-slate-200 px-3 py-2 text-sm disabled:opacity-40 dark:border-slate-700"
                    >
                        Previous
                    </button>

                    <!-- Page Numbers -->
                    <template v-for="link in customers.links.slice(1, -1)" :key="link.label">
                        <button
                            v-if="link.url"
                            type="button"
                            @click="goToPage(link.url)"
                            class="min-w-9 rounded-lg px-3 py-2 text-sm transition"
                            :class="link.active
                                ? 'bg-indigo-600 font-semibold text-white'
                                : 'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800'"
                        >
                            {{ link.label }}
                        </button>

                        <span
                            v-else
                            class="px-2 text-slate-400"
                        >
                            ...
                        </span>
                    </template>

                    <!-- Next -->
                    <button
                        type="button"
                        :disabled="!customers.next_page_url"
                        @click="goToPage(customers.next_page_url)"
                        class="rounded-lg border border-slate-200 px-3 py-2 text-sm disabled:opacity-40 dark:border-slate-700"
                    >
                        Next
                    </button>
                </div>
            </div>

        </section>
    </div>
</template>
