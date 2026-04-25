<script setup>
import { computed } from 'vue';
import { Line } from 'vue-chartjs';
import {
    Chart as ChartJS,
    CategoryScale,
    LinearScale,
    PointElement,
    LineElement,
    Title,
    Tooltip,
    Legend,
    Filler,
} from 'chart.js';

// Register Chart.js components
ChartJS.register(
    CategoryScale,
    LinearScale,
    PointElement,
    LineElement,
    Title,
    Tooltip,
    Legend,
    Filler
);

const props = defineProps({
    /** Array of { date: 'YYYY-MM-DD', rate: number } */
    data: {
        type: Array,
        required: true,
    },
    /** Currency code for display in the chart title */
    currencyCode: {
        type: String,
        required: true,
    },
});

const chartData = computed(() => ({
    labels: props.data.map((d) => d.date),
    datasets: [
        {
            label: `USD → ${props.currencyCode}`,
            data: props.data.map((d) => d.rate),
            borderColor: '#4f46e5',
            backgroundColor: 'rgba(79, 70, 229, 0.1)',
            borderWidth: 2,
            pointBackgroundColor: '#4f46e5',
            pointBorderColor: '#fff',
            pointBorderWidth: 2,
            pointRadius: 4,
            pointHoverRadius: 6,
            tension: 0.3,
            fill: true,
        },
    ],
}));

const chartOptions = computed(() => ({
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: {
            display: true,
            position: 'top',
            labels: {
                usePointStyle: true,
                font: { size: 13 },
            },
        },
        tooltip: {
            backgroundColor: 'rgba(0, 0, 0, 0.8)',
            padding: 12,
            titleFont: { size: 13 },
            bodyFont: { size: 12 },
            callbacks: {
                label: (context) =>
                    `Rate: ${context.parsed.y.toFixed(6)}`,
            },
        },
    },
    scales: {
        x: {
            grid: { display: false },
            ticks: {
                font: { size: 11 },
                maxRotation: 45,
            },
        },
        y: {
            grid: { color: 'rgba(0, 0, 0, 0.06)' },
            ticks: {
                font: { size: 11 },
                callback: (value) => value.toFixed(4),
            },
        },
    },
}));
</script>

<template>
    <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
        <h3 class="mb-4 text-sm font-semibold text-gray-700">
            Historical Rate Chart — USD / {{ currencyCode }}
        </h3>
        <div class="h-80">
            <Line :data="chartData" :options="chartOptions" />
        </div>
    </div>
</template>
