<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import ReportChart from '@/Components/ReportChart.vue';

const props = defineProps({
    report: Object,
    reportData: Array,
});
</script>

<template>
    <Head :title="`Report: USD / ${report.currency_code}`" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center gap-4">
                <Link
                    :href="route('reports.index')"
                    class="text-gray-400 transition-colors hover:text-gray-600"
                >
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </Link>
                <div>
                    <h2 class="text-xl font-semibold leading-tight text-gray-800">
                        Report: USD / {{ report.currency_code }}
                    </h2>
                    <p class="mt-0.5 text-sm text-gray-500">
                        {{ report.range_label }} · {{ report.interval_label }} · Submitted {{ report.created_at }}
                    </p>
                </div>
            </div>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

                <!-- Chart (Bonus Feature) -->
                <ReportChart
                    v-if="reportData.length > 1"
                    :data="reportData"
                    :currency-code="report.currency_code"
                />

                <!-- Data Table -->
                <div class="overflow-hidden rounded-lg bg-white shadow-sm">
                    <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                        <h3 class="text-lg font-semibold text-gray-800">
                            Historical Rates
                        </h3>
                        <p class="mt-1 text-sm text-gray-500">
                            {{ reportData.length }} data points · Base currency: USD
                        </p>
                    </div>

                    <table class="w-full" v-if="reportData.length > 0">
                        <thead>
                            <tr class="border-b border-gray-200 bg-gray-50/50">
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                    #
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                    Date
                                </th>
                                <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">
                                    Rate (1 USD = {{ report.currency_code }})
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <tr
                                v-for="(row, index) in reportData"
                                :key="row.date"
                                class="transition-colors hover:bg-gray-50"
                            >
                                <td class="px-6 py-3 text-sm text-gray-400">
                                    {{ index + 1 }}
                                </td>
                                <td class="px-6 py-3 text-sm font-medium text-gray-900">
                                    {{ row.date }}
                                </td>
                                <td class="px-6 py-3 text-right font-mono text-sm text-gray-900">
                                    {{ row.rate.toFixed(6) }}
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <div v-else class="px-6 py-12 text-center text-sm text-gray-500">
                        No data points available for this report.
                    </div>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>
