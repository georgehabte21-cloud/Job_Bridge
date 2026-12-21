<template>
  <div
    class="bg-white border border-slate-200 rounded-xl p-5 space-y-4 shadow-sm"
  >
    <div
      class="flex justify-between items-center border-b border-slate-100 pb-3 bg-slate-50/20 p-2 -mx-5 -mt-5 rounded-t-xl"
    >
      <h3
        class="text-xs font-bold text-slate-900 uppercase tracking-wider flex items-center pl-3"
      >
        <svg
          class="w-4 h-4 mr-2 text-amber-500"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"
          />
        </svg>
        Needs Attention
      </h3>
      <span
        class="text-[10px] font-bold text-amber-700 bg-amber-50 border border-amber-100 px-2 py-0.5 rounded-full mr-3"
        >37 Pending Tickets</span
      >
    </div>

    <!-- Multi-Attribute Grid Layout Tracking Queue Item Records -->
    <div class="space-y-3.5 pt-1 text-xs">
      <!-- Queue Row Item 1 -->
      <div
        class="flex flex-col sm:flex-row justify-between sm:items-center gap-3 border-b border-slate-100 pb-3"
      >
        <div class="space-y-0.5">
          <div class="flex items-center space-x-2">
            <span class="font-bold text-slate-900"
              >Company Verification Requests</span
            >
            <span
              class="bg-red-50 text-red-600 text-[9px] font-bold px-1.5 py-0.2 rounded uppercase"
              >High Priority</span
            >
          </div>
          <p class="text-[11px] text-slate-500 leading-normal">
            14 corporations submitted business licenses, Articles of
            Incorporation, and registered tax IDs awaiting KYC reviews.
          </p>
        </div>
        <button
          class="bg-[#111827] text-white hover:bg-slate-800 text-[11px] font-bold px-4 py-2 rounded-lg shrink-0 self-end sm:self-auto transition-colors"
        >
          Review 14 Organizations &rarr;
        </button>
      </div>

      <!-- Queue Row Item 2 -->
      <div
        class="flex flex-col sm:flex-row justify-between sm:items-center gap-3 border-b border-slate-100 pb-3"
      >
        <div class="space-y-0.5">
          <div class="flex items-center space-x-2">
            <span class="font-bold text-slate-900">Reported Job Postings</span>
            <span
              class="bg-amber-50 text-amber-700 text-[9px] font-bold px-1.5 py-0.2 rounded uppercase"
              >Flagged</span
            >
          </div>
          <p class="text-[11px] text-slate-500 leading-normal">
            8 listings flagged by candidates for suspected deceptive
            compensation structure layout parameters or spam phishing URLs.
          </p>
        </div>
        <button
          class="bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-bold px-4 py-2 rounded-lg shrink-0 self-end sm:self-auto transition-colors"
        >
          Inspect Reports
        </button>
      </div>

      <!-- Queue Row Item 3 -->
      <div
        class="flex flex-col sm:flex-row justify-between sm:items-center gap-3"
      >
        <div class="space-y-0.5">
          <div class="flex items-center space-x-2">
            <span class="font-bold text-slate-900"
              >Security & Access Anomalies</span
            >
            <span
              class="bg-red-100 text-red-700 text-[9px] font-bold px-1.5 py-0.2 rounded uppercase"
              >Immediate Audit</span
            >
          </div>
          <p class="text-[11px] text-slate-500 leading-normal">
            3 locked administrative accounts. Repeated failed credential
            requests from disparate geographical IPs flagged under brute force
            rate-limits.
          </p>
        </div>
        <button
          class="bg-red-50 hover:bg-red-100 text-red-700 text-[11px] font-bold px-4 py-2 rounded-lg shrink-0 self-end sm:self-auto transition-colors"
        >
          Audit Incident Logs
        </button>
      </div>
    </div>
  </div>
</template>
