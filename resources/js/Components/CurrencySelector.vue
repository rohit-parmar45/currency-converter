<script setup>
import { ref, computed } from 'vue';

const props = defineProps({
    /** All available currencies: { code: name } */
    currencies: {
        type: Object,
        required: true,
    },
    /** Currently selected currency codes */
    selected: {
        type: Array,
        default: () => [],
    },
    /** Maximum number of currencies allowed */
    max: {
        type: Number,
        default: 5,
    },
});

const emit = defineEmits(['update:selected']);

const searchQuery = ref('');
const isOpen = ref(false);

/** Filter currencies based on the search input */
const filteredCurrencies = computed(() => {
    const query = searchQuery.value.toLowerCase().trim();

    if (!query) {
        return Object.entries(props.currencies);
    }

    return Object.entries(props.currencies).filter(
        ([code, name]) =>
            code.toLowerCase().includes(query) ||
            name.toLowerCase().includes(query)
    );
});

/** Whether the max selection limit has been reached */
const isMaxReached = computed(() => props.selected.length >= props.max);

/** Toggle a currency's selection state */
function toggleCurrency(code) {
    const current = [...props.selected];
    const index = current.indexOf(code);

    if (index > -1) {
        current.splice(index, 1);
    } else if (!isMaxReached.value) {
        current.push(code);
    }

    emit('update:selected', current);
}

/** Check if a currency is currently selected */
function isSelected(code) {
    return props.selected.includes(code);
}
</script>

<template>
    <div class="relative">
        <!-- Selected currencies pills -->
        <div class="mb-3 flex flex-wrap gap-2" v-if="selected.length > 0">
            <span
                v-for="code in selected"
                :key="code"
                class="inline-flex items-center gap-1 rounded-full bg-indigo-100 px-3 py-1 text-sm font-medium text-indigo-700"
            >
                {{ code }}
                <button
                    type="button"
                    @click="toggleCurrency(code)"
                    class="ml-1 inline-flex h-4 w-4 items-center justify-center rounded-full text-indigo-400 hover:bg-indigo-200 hover:text-indigo-600"
                >
                    <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 20 20">
                        <path
                            fill-rule="evenodd"
                            d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                            clip-rule="evenodd"
                        />
                    </svg>
                </button>
            </span>
        </div>

        <!-- Selection counter -->
        <p class="mb-2 text-sm text-gray-500">
            {{ selected.length }} / {{ max }} currencies selected
        </p>

        <!-- Search & dropdown toggle -->
        <div class="relative">
            <input
                type="text"
                v-model="searchQuery"
                @focus="isOpen = true"
                placeholder="Search currencies..."
                class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500"
            />
            <button
                type="button"
                @click="isOpen = !isOpen"
                class="absolute inset-y-0 right-0 flex items-center px-3 text-gray-400"
            >
                <svg
                    class="h-5 w-5 transition-transform"
                    :class="{ 'rotate-180': isOpen }"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>
        </div>

        <!-- Dropdown list -->
        <div
            v-if="isOpen"
            class="absolute z-10 mt-1 max-h-60 w-full overflow-y-auto rounded-lg border border-gray-200 bg-white shadow-lg"
        >
            <div
                v-if="filteredCurrencies.length === 0"
                class="px-4 py-3 text-sm text-gray-500"
            >
                No currencies found.
            </div>
            <label
                v-for="[code, name] in filteredCurrencies"
                :key="code"
                class="flex cursor-pointer items-center gap-3 px-4 py-2.5 transition-colors hover:bg-gray-50"
                :class="{
                    'bg-indigo-50': isSelected(code),
                    'opacity-50 cursor-not-allowed': isMaxReached && !isSelected(code),
                }"
            >
                <input
                    type="checkbox"
                    :checked="isSelected(code)"
                    :disabled="isMaxReached && !isSelected(code)"
                    @change="toggleCurrency(code)"
                    class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                />
                <span class="text-sm">
                    <span class="font-medium text-gray-900">{{ code }}</span>
                    <span class="ml-1 text-gray-500">— {{ name }}</span>
                </span>
            </label>
        </div>

        <!-- Click-outside overlay to close dropdown -->
        <div
            v-if="isOpen"
            class="fixed inset-0 z-0"
            @click="isOpen = false"
        ></div>
    </div>
</template>
