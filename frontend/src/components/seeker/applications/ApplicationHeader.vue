<template>
  <div
    class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm space-y-4"
  >
    <!-- Navigation Back Link Controls Ribbon row -->
    <div
      class="flex items-center justify-between text-xs font-bold text-slate-400"
    >
      <a
        href="#"
        class="flex items-center space-x-1.5 hover:text-slate-900 transition-colors"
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
            d="M10 19l-7-7 7-7"
          />
        </svg>
        <span>Back to Applications</span>
      </a>
      <div class="flex items-center space-x-3 text-[11px]">
        <span class="font-normal font-mono text-slate-400"
          >Application Lifecycle Portal</span
        >
        <span class="text-slate-200">|</span>
        <button class="hover:text-slate-700 flex items-center space-x-1">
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
              d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"
            /></svg
          ><span>Print Details</span>
        </button>
        <button class="hover:text-slate-700 flex items-center space-x-1">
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
              d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
            /></svg
          ><span>Export Application PDF</span>
        </button>
      </div>
    </div>

    <!-- Core Vacancy Title Branding Block Row -->
    <div
      class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 pt-2 border-t border-slate-100"
    >
      <div class="flex items-start space-x-4">
        <div
          class="w-12 h-12 bg-[#0f2942] text-white font-black text-base rounded-lg flex items-center justify-center shrink-0 shadow-inner"
        >
          L
        </div>
        <div class="space-y-1">
          <div class="flex flex-wrap items-center gap-x-2 gap-y-0.5">
            <h1
              class="text-xl font-black text-slate-900 tracking-tight leading-none"
            >
              Junior Full-Stack Developer
            </h1>
            <span class="text-[10px] text-slate-400 font-mono"
              >Req ID: #APP-88421</span
            >
          </div>
          <p
            class="text-xs font-semibold text-slate-500 flex items-center flex-wrap gap-x-2"
          >
            <span class="text-slate-900 font-bold">Linear Technologies</span>
            <span class="text-slate-300">&bull;</span>
            <span>San Francisco, CA (Hybrid / Remote-Friendly)</span>
          </p>
          <div
            class="flex flex-wrap gap-x-3 gap-y-1 text-[11px] text-slate-400 font-medium pt-1"
          >
            <span class="flex items-center"
              ><svg
                class="w-3.5 h-3.5 mr-1 text-slate-300"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
                /></svg
              >Applied Oct 14, 2024 (3 weeks ago)</span
            >
            <span>&bull;</span>
            <span>Full-time &bull; Web Core Engineering</span>
            <span>&bull;</span>
            <span class="text-slate-700 font-bold"
              >$120,000 - $145,000 USD</span
            >
          </div>
        </div>
      </div>

      <div class="flex flex-col items-end gap-2 shrink-0 self-end sm:self-auto">
        <span
          class="bg-emerald-50 text-emerald-700 text-[10px] font-bold px-2.5 py-1 rounded border border-emerald-100 uppercase tracking-wider flex items-center shadow-sm"
        >
          <span
            class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse mr-1.5"
          ></span>
          Interview Scheduled
        </span>
        <button
          class="text-blue-600 hover:text-blue-700 text-xs font-bold flex items-center space-x-0.5"
        >
          <span>View Job Posting</span>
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
              d="M9 5l7 7-7 7"
            />
          </svg>
        </button>
      </div>
    </div>
  </div>
</template>
