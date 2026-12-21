
<script setup>
import { computed, onMounted, ref } from "vue";
import categoryService from "@/services/categoryService";

const loading = ref(true);
const error = ref("");

const stats = ref({
  total_categories: 0,
  active_categories: 0,
  inactive_categories: 0,
  classified_active_jobs: 0,
  total_active_jobs: 0,
  top_category: null,
});

const coverage = computed(() => {
  if (!stats.value.total_active_jobs) return 0;

  return Math.round(
    (stats.value.classified_active_jobs /
      stats.value.total_active_jobs) *
      1000,
  ) / 10;
});

const topCategoryShare = computed(() => {
  if (!stats.value.total_active_jobs) return 0;

  return Math.round(
    ((stats.value.top_category?.job_count ?? 0) /
      stats.value.total_active_jobs) *
      1000,
  ) / 10;
});

function formatNumber(value) {
  return new Intl.NumberFormat().format(value ?? 0);
}

async function loadStatistics() {
  loading.value = true;
  error.value = "";

  try {
    const response = await categoryService.getStatistics();
    stats.value = response.data.data ?? response.data;
  } catch (err) {
    error.value =
      err.response?.data?.message ??
      "Unable to load category statistics.";
  } finally {
    loading.value = false;
  }
}

onMounted(loadStatistics);
</script>

<template>
  <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
    <!-- Total categories -->
    <div
      class="flex items-center space-x-4 rounded-xl border border-slate-200 bg-white p-4 shadow-sm"
    >
      <div class="shrink-0 rounded-lg bg-slate-50 p-2.5 text-slate-600">
        <svg
          class="h-5 w-5"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M4 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6z"
          />
        </svg>
      </div>

      <div class="min-w-0">
        <span class="block text-xs font-bold uppercase tracking-wider text-slate-400">
          Total Categories
        </span>

        <span class="mt-0.5 block text-xl font-black text-slate-900">
          {{ loading ? "Loading..." : formatNumber(stats.total_categories) }}
        </span>

        <span class="mt-0.5 block text-[10px] text-slate-400">
          {{ formatNumber(stats.active_categories) }} Active ·
          {{ formatNumber(stats.inactive_categories) }} Inactive
        </span>
      </div>
    </div>

    <!-- Active jobs -->
    <div
      class="flex items-center space-x-4 rounded-xl border border-slate-200 bg-white p-4 shadow-sm"
    >
      <div class="shrink-0 rounded-lg bg-blue-50 p-2.5 text-blue-600">
        <svg
          class="h-5 w-5"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
          />
        </svg>
      </div>

      <div class="min-w-0">
        <span class="block text-xs font-bold uppercase tracking-wider text-slate-400">
          Classified Active Jobs
        </span>

        <span class="mt-0.5 block text-xl font-black text-slate-900">
          {{ loading ? "Loading..." : formatNumber(stats.classified_active_jobs) }}
        </span>

        <span class="mt-0.5 block text-[10px] font-bold text-emerald-600">
          {{ coverage }}% of published jobs categorized
        </span>
      </div>
    </div>

    <!-- Top category -->
    <div
      class="flex items-center space-x-4 rounded-xl border border-slate-200 bg-white p-4 shadow-sm"
    >
      <div class="shrink-0 rounded-lg bg-teal-50 p-2.5 text-teal-600">
        <svg
          class="h-5 w-5"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"
          />
        </svg>
      </div>

      <div class="min-w-0">
        <span class="block text-xs font-bold uppercase tracking-wider text-slate-400">
          Top Category Demand
        </span>

        <span class="mt-0.5 block truncate text-xl font-black text-slate-900">
          {{
            loading
              ? "Loading..."
              : stats.top_category?.name ?? "No published jobs"
          }}
        </span>

        <span class="mt-0.5 block text-[10px] font-bold text-blue-600">
          {{ formatNumber(stats.top_category?.job_count) }} published jobs
          ({{ topCategoryShare }}% share)
        </span>
      </div>
    </div>
  </div>

  <p v-if="error" class="mt-3 text-sm text-red-600">
    {{ error }}
    <button class="ml-2 font-semibold underline" @click="loadStatistics">
      Retry
    </button>
  </p>
</template>
