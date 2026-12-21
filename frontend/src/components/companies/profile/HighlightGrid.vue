<script setup>
defineProps({
  company: {
    type: Object,
    required: true,
  },
});
</script>

<template>
  <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
    <div
      class="bg-white border border-slate-200/80 rounded-xl p-4 flex items-center space-x-3.5 shadow-sm"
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
            d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
          />
        </svg>
      </div>
      <div class="min-w-0">
        <span class="text-sm font-extrabold text-slate-900 block">
          {{ company.open_jobs_count ?? 0 }} Jobs
        </span>
        <span class="text-[10px] text-slate-400 font-medium block">
          Open positions
        </span>
      </div>
    </div>

    <div
      class="bg-white border border-slate-200/80 rounded-xl p-4 flex items-center space-x-3.5 shadow-sm"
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
            d="M3 7h18M5 7V5a2 2 0 012-2h10a2 2 0 012 2v2M5 7v12h14V7M9 11h6"
          />
        </svg>
      </div>
      <div class="min-w-0">
        <span class="text-sm font-extrabold text-slate-900 block truncate">
          {{ company.industry || "Not provided" }}
        </span>
        <span class="text-[10px] text-slate-400 font-medium block">
          Industry
        </span>
      </div>
    </div>

    <div
      class="bg-white border border-slate-200/80 rounded-xl p-4 flex items-center space-x-3.5 shadow-sm"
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
            d="M12 21s7-4.5 7-11a7 7 0 10-14 0c0 6.5 7 11 7 11z"
          />
          <circle cx="12" cy="10" r="2" stroke-width="2" />
        </svg>
      </div>
      <div class="min-w-0">
        <span class="text-sm font-extrabold text-slate-900 block truncate">
          {{ company.location || "Not provided" }}
        </span>
        <span class="text-[10px] text-slate-400 font-medium block">
          Location
        </span>
      </div>
    </div>

    <div
      class="bg-white border border-slate-200/80 rounded-xl p-4 flex items-center space-x-3.5 shadow-sm"
    >
      <div class="p-2.5 bg-indigo-50 text-indigo-600 rounded-lg shrink-0">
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
            d="M13 10V3L4 14h7v7l9-11h-7z"
          />
        </svg>
      </div>
      <div class="min-w-0">
        <span class="text-sm font-extrabold text-slate-900 block truncate">
          {{ company.website ? "Available" : "Not provided" }}
        </span>
        <span class="text-[10px] text-slate-400 font-medium block">
          Company website
        </span>
      </div>
    </div>
  </div>
</template>
