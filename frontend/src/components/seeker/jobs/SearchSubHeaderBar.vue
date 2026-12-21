<script setup>
import { useJobStore } from "@/stores/jobStore";

const jobStore = useJobStore();
</script>

<template>
  <div
    class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 bg-white border border-slate-200 rounded-xl p-4 shadow-sm text-xs"
  >
    <div>
      <span class="text-base font-black text-slate-900">
        {{ jobStore.pagination.total }} Opportunities
      </span>

      <span class="text-[10px] text-slate-400 block mt-1">
        Page {{ jobStore.pagination.current_page }} of
        {{ jobStore.pagination.last_page }}
      </span>
    </div>

    <div class="text-[11px] text-slate-500">
      Showing published job opportunities
    </div>
  </div>
</template>
