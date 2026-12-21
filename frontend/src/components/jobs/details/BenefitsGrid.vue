<template>
  <div class="space-y-4">
    <div>
      <span
        class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block"
        >Total Rewards</span
      >
      <h2 class="text-lg font-bold text-slate-900 mt-0.5">
        Benefits & What We Offer
      </h2>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <!-- Reward Block 1 -->
      <div
        class="bg-white border border-slate-200 rounded-xl p-5 flex items-start space-x-4 shadow-sm"
      >
        <div
          class="w-9 h-9 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0"
        >
          <svg
            class="w-4 h-4"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
            />
          </svg>
        </div>
        <div>
          <h4 class="text-xs font-bold text-slate-900">
            Competitive Salary & Equity
          </h4>
          <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">
            Benchmark-calibrated local pay, with clear performance bonus steps
            and options metrics.
          </p>
        </div>
      </div>

      <!-- Reward Block 2 -->
      <div
        class="bg-white border border-slate-200 rounded-xl p-5 flex items-start space-x-4 shadow-sm"
      >
        <div
          class="w-9 h-9 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center shrink-0"
        >
          <svg
            class="w-4 h-4"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"
            />
          </svg>
        </div>
        <div>
          <h4 class="text-xs font-bold text-slate-900">Health & Wellness</h4>
          <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">
            Comprehensive medical coverage for employees and dependents, plus
            workspace allowances.
          </p>
        </div>
      </div>
    </div>
  </div>
</template>
