<script setup>
import { computed } from "vue";
import { Line } from "vue-chartjs";
import {
  Chart as ChartJS,
  Title,
  Tooltip,
  Legend,
  LineElement,
  PointElement,
  CategoryScale,
  LinearScale,
  Filler,
} from "chart.js";

ChartJS.register(
  Title,
  Tooltip,
  Legend,
  LineElement,
  PointElement,
  CategoryScale,
  LinearScale,
  Filler,
);

const props = defineProps({
  activity: {
    type: Object,
    required: true,
  },
  funnel: {
    type: Array,
    required: true,
  },
  period: {
    type: Number,
    default: 7,
  },
});

const emit = defineEmits(["change-period"]);

const chartData = computed(() => ({
  labels: (props.activity?.data || []).map((item) => item.label),
  datasets: [
    {
      label: "Applications",
      data: (props.activity?.data || []).map((item) => item.applications),
      borderColor: "#2563eb",
      backgroundColor: "rgba(37, 99, 235, 0.12)",
      fill: true,
      tension: 0.35,
      pointRadius: 4,
      pointHoverRadius: 6,
    },
  ],
}));

const chartOptions = {
  responsive: true,
  maintainAspectRatio: false,
  plugins: {
    legend: { display: false },
  },
  scales: {
    y: {
      beginAtZero: true,
      ticks: { precision: 0 },
    },
  },
};

const total = computed(() =>
  props.funnel.reduce((sum, item) => sum + item.total, 0),
);

const percentage = (value) =>
  total.value > 0 ? ((value / total.value) * 100).toFixed(1) : "0.0";
</script>

<template>
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div
      class="lg:col-span-8 bg-white border border-slate-200 rounded-xl p-5 shadow-sm space-y-4"
    >
      <div
        class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3 border-b border-slate-100 pb-3"
      >
        <div>
          <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider">
            Application Activity
          </h3>
          <p class="text-[10px] text-slate-400 mt-0.5">
            Actual candidate submissions over time
          </p>
        </div>

        <div class="flex gap-2 text-[10px] font-bold">
          <button
            @click="emit('change-period', 7)"
            :class="
              period === 7 ? 'text-blue-600 bg-blue-50' : 'text-slate-400'
            "
            class="px-3 py-1 rounded"
          >
            Last 7 Days
          </button>

          <button
            @click="emit('change-period', 30)"
            :class="
              period === 30 ? 'text-blue-600 bg-blue-50' : 'text-slate-400'
            "
            class="px-3 py-1 rounded"
          >
            Last 30 Days
          </button>
        </div>
      </div>

      <div class="relative h-64">
        <Line
          v-if="activity?.data?.length"
          :data="chartData"
          :options="chartOptions"
        />

        <div
          v-else
          class="h-full flex items-center justify-center text-sm text-slate-400"
        >
          No application activity for this period.
        </div>
      </div>
    </div>

    <div
      class="lg:col-span-4 bg-white border border-slate-200 rounded-xl p-5 shadow-sm space-y-4"
    >
      <div class="border-b border-slate-100 pb-3">
        <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider">
          Hiring Funnel
        </h3>
        <p class="text-[10px] text-slate-400 mt-0.5">
          Applications grouped by current status
        </p>
      </div>

      <div v-if="total > 0" class="space-y-4">
        <div v-for="item in funnel" :key="item.status" class="space-y-1">
          <div
            class="flex justify-between text-[11px] font-bold text-slate-700"
          >
            <span>{{ item.label }}</span>
            <span class="text-slate-900">
              {{ item.total }} ({{ percentage(item.total) }}%)
            </span>
          </div>

          <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden">
            <div
              class="bg-blue-600 h-full rounded-full transition-all"
              :style="{ width: `${percentage(item.total)}%` }"
            ></div>
          </div>
        </div>
      </div>

      <div v-else class="text-sm text-slate-400 py-8 text-center">
        No applications received yet.
      </div>
    </div>
  </div>
</template>
