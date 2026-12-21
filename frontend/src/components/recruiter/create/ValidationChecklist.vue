<template>
  <div
    class="bg-white border border-slate-200 rounded-xl p-5 space-y-6 shadow-sm"
  >
    <div class="space-y-1.5 border-b border-slate-100 pb-3">
      <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider">
        Readiness Checklist
      </h3>
      <p class="text-[11px] text-slate-400 leading-normal">
        Ensure compliance parameters are met before index routing.
      </p>
    </div>

    <!-- Procedural Rule Rows Sequential List Checkboxes Layout -->
    <div class="space-y-3.5 text-xs text-slate-600 font-medium">
      <div class="flex items-start space-x-2.5">
        <div class="text-emerald-600 mt-0.5">
          <svg
            class="w-4 h-4"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2.5"
              d="M5 13l4 4L19 7"
            />
          </svg>
        </div>
        <div>
          <h4 class="font-bold text-slate-900">Basic Information & Category</h4>
          <p class="text-[11px] text-slate-400 mt-0.5">
            Complies with engineering team taxonomy taxonomy mapping rules.
          </p>
        </div>
      </div>

      <div class="flex items-start space-x-2.5">
        <div class="text-emerald-600 mt-0.5">
          <svg
            class="w-4 h-4"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2.5"
              d="M5 13l4 4L19 7"
            />
          </svg>
        </div>
        <div>
          <h4 class="font-bold text-slate-900">Mandated Pay Transparency</h4>
          <p class="text-[11px] text-slate-400 mt-0.5">
            Numerical salary limits fall within legal state range tolerances.
          </p>
        </div>
      </div>

      <div class="flex items-start space-x-2.5">
        <div class="text-slate-300 mt-0.5">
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
              d="M9 12l2 2 4-4"
            />
          </svg>
        </div>
        <div>
          <h4 class="font-bold text-slate-400">
            Pre-Screening Assessment Scopes
          </h4>
          <p class="text-[11px] text-slate-400 mt-0.5">
            Two screening evaluation questions configured successfully.
          </p>
        </div>
      </div>
    </div>

    <!-- Core Submission Active Publishing Control Button area -->
    <div class="pt-2 border-t border-slate-100">
      <button
        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs py-3 rounded-lg shadow-md transition-all flex items-center justify-center space-x-1.5"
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
            stroke-width="2.5"
            d="M5 13l4 4L19 7"
          />
        </svg>
        <span>Publish Vacancy Post Now</span>
      </button>
    </div>
  </div>
</template>
