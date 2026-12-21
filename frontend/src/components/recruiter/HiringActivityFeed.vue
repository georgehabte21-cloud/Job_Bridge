<script setup>
defineProps({
  applicants: {
    type: Array,
    default: () => [],
  },
});
</script>

<template>
  <div
    class="bg-white border border-slate-200 rounded-xl p-5 space-y-4 shadow-sm"
  >
    <div
      class="flex justify-between items-center border-b border-slate-100 pb-3"
    >
      <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider">
        Recent Application Activity
      </h3>
    </div>

    <div v-if="applicants.length" class="space-y-4 text-xs">
      <div
        v-for="application in applicants"
        :key="application.id"
        class="flex items-start space-x-3"
      >
        <div
          class="p-1.5 bg-blue-50 text-blue-600 rounded-full mt-0.5 shrink-0"
        >
          <svg
            class="w-3.5 h-3.5"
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
          <p class="text-slate-700 leading-relaxed">
            <span class="font-bold text-slate-900">
              {{ application.applicant?.name || "A candidate" }}
            </span>
            submitted an application for
            <span class="font-bold text-slate-900">
              {{ application.jobListing?.title || "a job" }}.
            </span>
          </p>

          <span class="text-[10px] text-slate-400 block mt-1">
            {{
              application.applied_at
                ? new Date(application.applied_at).toLocaleString()
                : "Date unavailable"
            }}
          </span>
        </div>
      </div>
    </div>

    <div v-else class="py-8 text-center text-sm text-slate-400">
      No recent hiring activity.
    </div>
  </div>
</template>
