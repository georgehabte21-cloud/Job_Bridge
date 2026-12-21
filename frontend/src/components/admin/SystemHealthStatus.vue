<template>
  <div
    class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm space-y-4"
  >
    <div
      class="border-b border-slate-100 pb-3 flex justify-between items-center"
    >
      <div>
        <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider">
          System Health
        </h3>
        <p class="text-[10px] text-slate-400 mt-0.5">
          Real-time status metrics across regional production grids
        </p>
      </div>
      <span
        class="bg-emerald-50 text-emerald-700 text-[9px] font-bold px-1.5 py-0.5 rounded border border-emerald-100 uppercase tracking-wide"
        >All Clear</span
      >
    </div>

    <div class="space-y-3.5 text-xs">
      <div
        class="flex items-center justify-between border-b border-slate-50 pb-2"
      >
        <div class="flex items-center space-x-2">
          <svg
            class="w-4 h-4 text-slate-400"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"
            />
          </svg>
          <div>
            <span class="font-bold text-slate-900 block">Core API Gateway</span>
            <span class="text-[10px] text-slate-400 block mt-0.5"
              >Avg latency: 24ms</span
            >
          </div>
        </div>
        <span class="text-emerald-600 font-bold">99.98%</span>
      </div>

      <div
        class="flex items-center justify-between border-b border-slate-50 pb-2"
      >
        <div class="flex items-center space-x-2">
          <svg
            class="w-4 h-4 text-slate-400"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"
            />
          </svg>
          <div>
            <span class="font-bold text-slate-900 block"
              >Elasticsearch Cluster</span
            >
            <span class="text-[10px] text-slate-400 block mt-0.5"
              >Index Sync: Synchronized</span
            >
          </div>
        </div>
        <span class="text-emerald-600 font-bold">Operational</span>
      </div>

      <div class="flex items-center justify-between">
        <div class="flex items-center space-x-2">
          <svg
            class="w-4 h-4 text-slate-400"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M8 4H6a2 2 0 00-2 2v12a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-2m-4-1v8m0 0l3-3m-3 3L9 8m-5 5h2.586a1 1 0 01.707.293l2.414 2.414a1 1 0 00.707.293H15"
            />
          </svg>
          <div>
            <span class="font-bold text-slate-900 block"
              >Notification Dispatcher</span
            >
            <span class="text-[10px] text-slate-400 block mt-0.5"
              >Dead-letter queue: 0</span
            >
          </div>
        </div>
        <span class="text-emerald-600 font-bold">Operational</span>
      </div>
    </div>
  </div>
</template>
