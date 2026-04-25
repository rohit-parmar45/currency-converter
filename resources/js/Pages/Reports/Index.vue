<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    reports: Object,
    validPairs: Object,
});

// Report request form state
const showForm = ref(false);
const form = ref({
    currency_code: '',
    range: '',
    interval: '',
});
const isSubmitting = ref(false);
const errors = ref({});

/**
 * Auto-set the interval when range changes, since each range
 * has exactly one valid interval.
 */
function onRangeChange() {
    form.value.interval = props.validPairs[form.value.range] || '';
}

/**
 * Submit a new report request.
 */
function submitReport() {
    isSubmitting.value = true;
    errors.value = {};

    router.post(route('reports.store'), form.value, {
        preserveScroll: true,
        onSuccess: () => {
            showForm.value = false;
            form.value = { currency_code: '', range: '', interval: '' };
        },
        onError: (errs) => {
            errors.value = errs;
        },
        onFinish: () => {
            isSubmitting.value = false;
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

const rangeLabels = {
    one_year:   'One Year',
    six_months: 'Six Months',
    one_month:  'One Month',
};

const intervalLabels = {
    monthly: 'Monthly',
    weekly:  'Weekly',
    daily:   'Daily',
};
</script>

<template>
    <Head title="Reports" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    Historical Reports
                </h2>
                <button
                    @click="showForm = !showForm"
                    class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition-colors hover:bg-indigo-700"
                >
                    {{ showForm ? 'Cancel' : '+ New Report Request' }}
                </button>
            </div>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

                <!-- Flash Messages -->
                <div
                    v-if="$page.props.flash?.success"
                    class="rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-700"
                >
                    {{ $page.props.flash.success }}
                </div>
                <div
                    v-if="$page.props.flash?.info"
                    class="rounded-lg border border-blue-200 bg-blue-50 p-4 text-sm text-blue-700"
                >
                    {{ $page.props.flash.info }}
                </div>

                <!-- New Report Form -->
                <div
                    v-if="showForm"
                    class="overflow-hidden rounded-lg bg-white shadow-sm"
                >
                    <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                        <h3 class="text-lg font-semibold text-gray-800">
                            Request a New Report
                        </h3>
                        <p class="mt-1 text-sm text-gray-500">
                            Get historical conversion rates between USD and another currency.
                        </p>
                    </div>
                    <form @submit.prevent="submitReport" class="space-y-4 p-6">
                        <!-- Currency Code -->
                        <div>
                            <label for="currency_code" class="block text-sm font-medium text-gray-700">
                                Currency Code
                            </label>
                            <input
                                id="currency_code"
                                v-model="form.currency_code"
                                type="text"
                                maxlength="3"
                                placeholder="e.g. EUR, GBP, JPY"
                                class="mt-1 block w-full rounded-lg border-gray-300 uppercase shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                            />
                            <p v-if="errors.currency_code" class="mt-1 text-sm text-red-600">
                                {{ errors.currency_code }}
                            </p>
                        </div>

                        <!-- Range & Interval -->
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label for="range" class="block text-sm font-medium text-gray-700">
                                    Date Range
                                </label>
                                <select
                                    id="range"
                                    v-model="form.range"
                                    @change="onRangeChange"
                                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                >
                                    <option value="">Select a range</option>
                                    <option v-for="(label, value) in rangeLabels" :key="value" :value="value">
                                        {{ label }}
                                    </option>
                                </select>
                                <p v-if="errors.range" class="mt-1 text-sm text-red-600">
                                    {{ errors.range }}
                                </p>
                            </div>

                            <div>
                                <label for="interval" class="block text-sm font-medium text-gray-700">
                                    Data Interval
                                </label>
                                <input
                                    id="interval"
                                    :value="intervalLabels[form.interval] || '—'"
                                    type="text"
                                    disabled
                                    class="mt-1 block w-full rounded-lg border-gray-300 bg-gray-100 shadow-sm sm:text-sm"
                                />
                                <p class="mt-1 text-xs text-gray-400">
                                    Automatically set based on the selected range.
                                </p>
                                <p v-if="errors.interval" class="mt-1 text-sm text-red-600">
                                    {{ errors.interval }}
                                </p>
                            </div>
                        </div>

                        <!-- Submit -->
                        <div class="flex justify-end">
                            <button
                                type="submit"
                                :disabled="isSubmitting"
                                class="inline-flex items-center rounded-lg bg-indigo-600 px-6 py-2.5 text-sm font-medium text-white shadow-sm transition-colors hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-50"
                            >
                                <svg
                                    v-if="isSubmitting"
                                    class="-ml-1 mr-2 h-4 w-4 animate-spin"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                >
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
                                </svg>
                                {{ isSubmitting ? 'Submitting...' : 'Submit Report Request' }}
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Reports Table -->
                <div class="overflow-hidden rounded-lg bg-white shadow-sm">
                    <table class="w-full" v-if="reports.data && reports.data.length > 0">
                        <thead>
                            <tr class="border-b border-gray-200 bg-gray-50">
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">#</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Currency</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Range</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Interval</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Submitted</th>
                                <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <tr v-for="report in reports.data" :key="report.id" class="transition-colors hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm text-gray-500">{{ report.id }}</td>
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

                    <div v-else class="px-6 py-12 text-center text-sm text-gray-500">
                        No report requests yet. Click "New Report Request" above to get started.
                    </div>

                    <!-- Pagination -->
                    <div
                        v-if="reports.data && reports.links && reports.links.length > 3"
                        class="flex items-center justify-between border-t border-gray-200 px-6 py-3"
                    >
                        <div class="flex gap-1">
                            <Link
                                v-for="link in reports.links"
                                :key="link.label"
                                :href="link.url || '#'"
                                class="inline-flex items-center rounded px-3 py-1 text-sm"
                                :class="{
                                    'bg-indigo-600 text-white': link.active,
                                    'text-gray-500 hover:bg-gray-100': !link.active && link.url,
                                    'text-gray-300 cursor-not-allowed': !link.url,
                                }"
                                v-html="link.label"
                                :preserve-scroll="true"
                            />
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>
