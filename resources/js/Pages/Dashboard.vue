<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import CurrencySelector from '@/Components/CurrencySelector.vue';
import ConversionTable from '@/Components/ConversionTable.vue';

const props = defineProps({
    selectedCurrencies: {
        type: Array,
        default: () => [],
    },
    supportedCurrencies: {
        type: Object,
        default: () => ({}),
    },
    rates: {
        type: Object,
        default: () => ({}),
    },
    reports: {
        type: Array,
        default: () => [],
    },
    ratesTimestamp: {
        type: String,
        default: '',
    },
});

const selected = ref([...props.selectedCurrencies]);
const isSaving = ref(false);

/**
 * Save the user's currency selection to the server.
 */
function saveCurrencies() {
    isSaving.value = true;

    router.post(route('currencies.store'), {
        currencies: selected.value,
    }, {
        preserveScroll: true,
        onFinish: () => {
            isSaving.value = false;
        },
    });
}

/**
 * Get the CSS class for a report status badge.
 */
function statusClass(status) {
    return {
        pending:    'bg-yellow-100 text-yellow-800',
        processing: 'bg-blue-100 text-blue-800',
        completed:  'bg-green-100 text-green-800',
        failed:     'bg-red-100 text-red-800',
    }[status] || 'bg-gray-100 text-gray-800';
}
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Currency Converter
            </h2>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">

                <!-- Flash Messages -->
                <div
                    v-if="$page.props.flash?.success"
                    class="rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-700"
                >
                    {{ $page.props.flash.success }}
                </div>

                <!-- Section 1: Currency Selector -->
                <div class="overflow-hidden rounded-lg bg-white shadow-sm">
                    <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                        <h3 class="text-lg font-semibold text-gray-800">
                            Select Currencies
                        </h3>
                        <p class="mt-1 text-sm text-gray-500">
                            Choose up to 5 currencies to monitor their exchange rates against USD.
                        </p>
                    </div>
                    <div class="p-6">
                        <CurrencySelector
                            :currencies="supportedCurrencies"
                            :selected="selected"
                            :max="5"
                            @update:selected="selected = $event"
                        />

                        <div class="mt-4 flex items-center gap-3">
                            <button
                                type="button"
                                @click="saveCurrencies"
                                :disabled="isSaving || selected.length === 0"
                                class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition-colors hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
                            >
                                <svg
                                    v-if="isSaving"
                                    class="-ml-1 mr-2 h-4 w-4 animate-spin"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                >
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
                                </svg>
                                {{ isSaving ? 'Saving...' : 'Save Selection' }}
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Section 2: Conversion Rate Table -->
                <ConversionTable
                    :rates="rates"
                    :currency-names="supportedCurrencies"
                    :timestamp="ratesTimestamp"
                />

                <!-- Section 3: Report Requests Summary -->
                <div class="overflow-hidden rounded-lg bg-white shadow-sm">
                    <div class="flex items-center justify-between border-b border-gray-200 bg-gray-50 px-6 py-4">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800">
                                Recent Reports
                            </h3>
                            <p class="mt-1 text-sm text-gray-500">
                                Your submitted historical rate reports.
                            </p>
                        </div>
                        <Link
                            :href="route('reports.index')"
                            class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition-colors hover:bg-indigo-700"
                        >
                            View All / Request New
                        </Link>
                    </div>

                    <div v-if="reports.length > 0">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-gray-100 bg-gray-50/50">
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Currency</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Range</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Interval</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Submitted</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <tr v-for="report in reports" :key="report.id" class="transition-colors hover:bg-gray-50">
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <span class="inline-flex rounded-md bg-indigo-50 px-2.5 py-0.5 text-sm font-semibold text-indigo-700">
                                            {{ report.currency_code }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ report.range_label }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ report.interval_label }}</td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium capitalize"
                                            :class="statusClass(report.status)"
                                        >
                                            {{ report.status }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-500">{{ report.created_at }}</td>
                                    <td class="px-6 py-4 text-right">
                                        <Link
                                            v-if="report.status === 'completed'"
                                            :href="route('reports.show', report.id)"
                                            class="text-sm font-medium text-indigo-600 hover:text-indigo-800"
                                        >
                                            View Report
                                        </Link>
                                        <span v-else class="text-sm text-gray-400">—</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div v-else class="px-6 py-8 text-center text-sm text-gray-500">
                        No reports yet.
                        <Link :href="route('reports.index')" class="text-indigo-600 hover:text-indigo-800">
                            Request your first report
                        </Link>
                    </div>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>
