<template>
  <div
    class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm space-y-4"
  >
    <div
      class="flex justify-between items-center border-b border-slate-100 pb-2.5"
    >
      <h3 class="text-xs font-black text-slate-900 uppercase tracking-wider">
        Interview Panel
      </h3>
      <span
        class="text-[11px] font-bold text-blue-600 hover:underline cursor-pointer flex items-center"
        ><svg
          class="w-3.5 h-3.5 mr-1"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
          /></svg
        >Preparation Checklist</span
      >
    </div>

    <!-- Interviewers Card Matrix Nodes Grid layout -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
      <div
        class="p-3 border border-slate-100 rounded-xl flex items-center justify-between text-xs font-semibold"
      >
        <div class="flex items-center space-x-3">
          <div
            class="w-8 h-8 rounded-full bg-[#0f2942] text-white font-bold flex items-center justify-center"
          >
            SJ
          </div>
          <div>
            <h4 class="text-slate-900 font-bold block leading-none">
              Sarah Jenkins
            </h4>
            <span class="text-[10px] text-slate-400 font-normal block mt-1"
              >Staff Recruiting Partner</span
            >
          </div>
        </div>
        <button class="p-1.5 hover:bg-slate-50 text-slate-400 rounded-md">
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
              d="M8 12h.01M12 12h.01M16 12h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
            />
          </svg>
        </button>
      </div>

      <div
        class="p-3 border border-slate-100 rounded-xl flex items-center justify-between text-xs font-semibold"
      >
        <div class="flex items-center space-x-3">
          <div
            class="w-8 h-8 rounded-full bg-emerald-950 text-emerald-400 font-bold flex items-center justify-center"
          >
            DC
          </div>
          <div>
            <h4 class="text-slate-900 font-bold block leading-none">
              David Chen
            </h4>
            <span class="text-[10px] text-slate-400 font-normal block mt-1"
              >Principal Tech Lead</span
            >
          </div>
        </div>
        <button class="p-1.5 hover:bg-slate-50 text-slate-400 rounded-md">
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
              d="M8 12h.01M12 12h.01M16 12h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
            />
          </svg>
        </button>
      </div>
    </div>

    <!-- Technical Expectation Guidelines Notice box layout widget -->
    <div
      class="bg-slate-50 border border-slate-200/60 rounded-xl p-4 text-xs space-y-2"
    >
      <h4 class="font-bold text-slate-900 flex items-center">
        <svg
          class="w-4 h-4 mr-1.5 text-blue-600"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
          />
        </svg>
        Live Paired Coding Expectations:
      </h4>
      <p class="text-slate-500 font-normal leading-relaxed pl-5">
        Please have your local development environment ready with Node.js and
        your preferred editor for a 30-minute live paired coding review focusing
        on TypeScript and React architecture.
      </p>
      <a
        href="#"
        class="inline-flex items-center text-blue-600 font-bold text-[11px] pl-5 hover:underline"
      >
        <span>Linear Technical Interview Guidelines PDF &rarr;</span>
      </a>
    </div>
  </div>
</template>
