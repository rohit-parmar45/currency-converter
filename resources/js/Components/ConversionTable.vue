<script setup>
defineProps({
    /** Exchange rates object: { EUR: 0.85, GBP: 0.73, ... } */
    rates: {
        type: Object,
        required: true,
    },
    /** Supported currencies for display names: { EUR: 'Euro', ... } */
    currencyNames: {
        type: Object,
        default: () => ({}),
    },
    /** When the rates were last fetched */
    timestamp: {
        type: String,
        default: '',
    },
});
</script>

<template>
    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-gray-200 bg-gray-50 px-6 py-3">
            <h3 class="text-sm font-semibold text-gray-700">
                Live Conversion Rates (Base: USD)
            </h3>
            <span v-if="timestamp" class="text-xs text-gray-400">
                Last updated: {{ timestamp }}
            </span>
        </div>

        <table class="w-full" v-if="Object.keys(rates).length > 0">
            <thead>
                <tr class="border-b border-gray-100 bg-gray-50/50">
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                        Currency
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                        Name
                    </th>
                    <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">
                        Rate (1 USD =)
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <tr
                    v-for="(rate, code) in rates"
                    :key="code"
                    class="transition-colors hover:bg-gray-50"
                >
                    <td class="whitespace-nowrap px-6 py-4">
                        <span class="inline-flex items-center rounded-md bg-indigo-50 px-2.5 py-0.5 text-sm font-semibold text-indigo-700">
                            {{ code }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">
                        {{ currencyNames[code] || code }}
                    </td>
                    <td class="whitespace-nowrap px-6 py-4 text-right">
                        <span class="text-sm font-mono font-medium text-gray-900">
                            {{ Number(rate).toFixed(4) }}
                        </span>
                    </td>
                </tr>
            </tbody>
        </table>

        <div v-else class="px-6 py-8 text-center text-sm text-gray-500">
            Select currencies above to view their exchange rates.
        </div>
    </div>
</template>
