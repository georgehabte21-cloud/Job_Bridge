<script setup>
import { computed } from "vue";

const props = defineProps({
  user: {
    type: Object,
    default: null,
  },
});

const userName = computed(() => props.user?.name || "Job Seeker");
</script>

<template>
  <div
    class="bg-gradient-to-r from-[#1d4ed8] to-[#0f2942] rounded-xl p-6 text-white relative overflow-hidden shadow-md flex flex-col sm:flex-row justify-between sm:items-center gap-6"
  >
    <div class="space-y-2 relative z-10">
      <div
        class="flex items-center space-x-2 text-[10px] uppercase tracking-wider font-bold text-blue-300"
      >
        <span>Job Seeker Dashboard</span>
      </div>

      <h2 class="text-2xl font-black tracking-tight flex items-center">
        Welcome back, {{ userName }}
        <span class="ml-2">👋</span>
      </h2>

      <p class="text-xs text-blue-100 max-w-xl leading-relaxed">
        Track your job applications and discover opportunities for your next
        career step.
      </p>
    </div>

    <div class="flex items-center gap-2 shrink-0 z-10 text-xs font-bold">
      <RouterLink
        to="/seeker/jobs"
        class="bg-emerald-600 hover:bg-emerald-500 text-white px-4 py-2.5 rounded-lg shadow-sm transition-colors"
      >
        Find Jobs
      </RouterLink>
    </div>
  </div>
</template>
