<script setup>
import { computed } from "vue";
import { useJobStore } from "../../stores/jobStore";

const jobStore = useJobStore();

const pageNumbers = computed(() => {
  const current = jobStore.pagination.current_page;
  const last = jobStore.pagination.last_page;

  if (last <= 7) {
    return Array.from({ length: last }, (_, index) => index + 1);
  }

  const pages = new Set([1, last, current, current - 1, current + 1]);

  if (current <= 3) {
    pages.add(2);
    pages.add(3);
  }

  if (current >= last - 2) {
    pages.add(last - 1);
    pages.add(last - 2);
  }

  return [...pages]
    .filter((page) => page >= 1 && page <= last)
    .sort((a, b) => a - b);
});

const showingFrom = computed(() => jobStore.pagination.from ?? 0);
const showingTo = computed(() => jobStore.pagination.to ?? 0);
const total = computed(() => jobStore.pagination.total);
</script>

<template>
  <div
    v-if="total > 0"
    class="bg-white border border-slate-200 rounded-xl p-4 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs font-medium text-slate-500"
  >
    <span>Showing {{ showingFrom }}–{{ showingTo }} of {{ total }} jobs</span>

    <div class="flex items-center space-x-1">
      <button
        type="button"
        :disabled="jobStore.pagination.current_page <= 1 || jobStore.loading"
        class="w-8 h-8 rounded-lg border border-slate-200 hover:bg-slate-50 disabled:opacity-40 flex items-center justify-center"
        aria-label="Previous page"
        @click="jobStore.goToPage(jobStore.pagination.current_page - 1)"
      >
        ‹
      </button>

      <template v-for="(page, index) in pageNumbers" :key="page">
        <span
          v-if="index > 0 && page - pageNumbers[index - 1] > 1"
          class="px-1 text-slate-300"
        >
          ...
        </span>

        <button
          type="button"
          :disabled="jobStore.loading"
          :class="[
            'w-8 h-8 rounded-lg flex items-center justify-center',
            page === jobStore.pagination.current_page
              ? 'bg-blue-600 text-white font-bold'
              : 'border border-transparent hover:border-slate-200 hover:bg-slate-50',
          ]"
          @click="jobStore.goToPage(page)"
        >
          {{ page }}
        </button>
      </template>

      <button
        type="button"
        :disabled="
          jobStore.pagination.current_page >= jobStore.pagination.last_page ||
          jobStore.loading
        "
        class="w-8 h-8 rounded-lg border border-slate-200 hover:bg-slate-50 disabled:opacity-40 flex items-center justify-center"
        aria-label="Next page"
        @click="jobStore.goToPage(jobStore.pagination.current_page + 1)"
      >
        ›
      </button>
    </div>
  </div>
</template>
