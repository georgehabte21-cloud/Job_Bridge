<script setup>
defineProps({
  statistics: {
    type: Object,
    required: true,
  },
  loading: {
    type: Boolean,
    default: false,
  },
});
</script>

<template>
  <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
    <!-- Total Applications -->
    <div
      class="bg-white border border-slate-200 rounded-xl p-4 shadow-sm flex items-center space-x-3.5 min-w-0"
    >
      <div class="p-2.5 bg-blue-50 text-blue-600 rounded-lg shrink-0">
        <svg
          class="w-5 h-5"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2"
          />
        </svg>
      </div>

      <div class="min-w-0 flex-1">
        <span class="text-2xl font-black text-slate-900 block leading-tight">
          {{ loading ? "..." : statistics.total_applications }}
        </span>
        <span
          class="text-[10px] text-blue-600 font-bold block mt-0.5 uppercase tracking-wide truncate"
        >
          Total Applications
        </span>
      </div>
    </div>

    <!-- Pending Applications -->
    <div
      class="bg-white border border-slate-200 rounded-xl p-4 shadow-sm flex items-center space-x-3.5 min-w-0"
    >
      <div class="p-2.5 bg-purple-50 text-purple-600 rounded-lg shrink-0">
        <svg
          class="w-5 h-5"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
          />
        </svg>
      </div>

      <div class="min-w-0 flex-1">
        <span class="text-2xl font-black text-slate-900 block leading-tight">
          {{ loading ? "..." : statistics.pending_applications }}
        </span>
        <span
          class="text-[10px] text-purple-600 font-bold block mt-0.5 uppercase tracking-wide truncate"
        >
          Pending Applications
        </span>
      </div>
    </div>

    <!-- Shortlisted Applications -->
    <div
      class="bg-white border border-slate-200 rounded-xl p-4 shadow-sm flex items-center space-x-3.5 min-w-0"
    >
      <div class="p-2.5 bg-teal-50 text-teal-600 rounded-lg shrink-0">
        <svg
          class="w-5 h-5"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M5 13l4 4L19 7"
          />
        </svg>
      </div>

      <div class="min-w-0 flex-1">
        <span class="text-2xl font-black text-slate-900 block leading-tight">
          {{ loading ? "..." : statistics.shortlisted_applications }}
        </span>
        <span
          class="text-[10px] text-teal-600 font-bold block mt-0.5 uppercase tracking-wide truncate"
        >
          Shortlisted Applications
        </span>
      </div>
    </div>

    <!-- Rejected Applications -->
    <div
      class="bg-white border border-slate-200 rounded-xl p-4 shadow-sm flex items-center space-x-3.5 min-w-0"
    >
      <div class="p-2.5 bg-amber-50 text-amber-600 rounded-lg shrink-0">
        <svg
          class="w-5 h-5"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M6 18L18 6M6 6l12 12"
          />
        </svg>
      </div>

      <div class="min-w-0 flex-1">
        <span class="text-2xl font-black text-slate-900 block leading-tight">
          {{ loading ? "..." : statistics.rejected_applications }}
        </span>
        <span
          class="text-[10px] text-amber-700 font-bold block mt-0.5 uppercase tracking-wide truncate"
        >
          Rejected Applications
        </span>
      </div>
    </div>
  </div>
</template>
a