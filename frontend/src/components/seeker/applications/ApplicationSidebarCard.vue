<template>
  <div class="space-y-6">
    <!-- Top Employer Summary Segment Card Block -->
    <div
      class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm space-y-4"
    >
      <div class="flex items-center space-x-3">
        <div
          class="w-9 h-9 bg-blue-900 text-white rounded-lg flex items-center justify-center font-black text-sm shrink-0"
        >
          L
        </div>
        <div>
          <h3 class="font-black text-slate-900 text-sm">Linear Technologies</h3>
          <span class="text-[10px] text-slate-400 block font-normal mt-0.5"
            >Productivity & Developer Tools</span
          >
        </div>
      </div>

      <div class="space-y-3 text-xs border-t border-slate-100 pt-3">
        <div class="flex justify-between items-start">
          <span class="text-slate-400 font-normal">Location</span>
          <span class="text-slate-900 font-bold text-right"
            >San Francisco, CA (Hybrid)</span
          >
        </div>
        <div class="flex justify-between items-start">
          <span class="text-slate-400 font-normal">Office Policy</span>
          <span class="text-slate-900 font-bold text-right"
            >2 days in-office / 3 days remote</span
          >
        </div>
        <div class="flex justify-between items-start">
          <span class="text-slate-400 font-normal">Compensation</span>
          <span class="text-slate-900 font-bold text-right"
            >$120k - $145k + Equity</span
          >
        </div>
        <div class="flex justify-between items-start">
          <span class="text-slate-400 font-normal">Department</span>
          <span class="text-slate-900 font-bold text-right"
            >Web Core Engineering</span
          >
        </div>
      </div>

      <div
        class="pt-2 border-t border-slate-100 space-y-2 text-xs font-bold text-slate-700"
      >
        <button
          class="w-full flex items-center justify-between border border-slate-200 hover:bg-slate-50 p-2.5 rounded-lg transition-colors"
        >
          <span class="flex items-center"
            ><svg
              class="w-4 h-4 mr-2 text-slate-400"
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
            >View Full Job Description</span
          >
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
              d="M9 5l7 7-7 7"
            />
          </svg>
        </button>
        <button
          class="w-full flex items-center justify-between border border-slate-200 hover:bg-slate-50 p-2.5 rounded-lg transition-colors"
        >
          <span class="flex items-center"
            ><svg
              class="w-4 h-4 mr-2 text-slate-400"
              fill="none"
              viewBox="0 0 24 24"
              stroke="currentColor"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"
              /></svg
            >Company Overview & Benefits</span
          >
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
              d="M9 5l7 7-7 7"
            />
          </svg>
        </button>
      </div>
    </div>

    <!-- Submitted Materials Documents Card Block -->
    <div
      class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm space-y-3.5"
    >
      <div>
        <h3 class="text-xs font-black text-slate-900 uppercase tracking-wider">
          Submitted Application Materials
        </h3>
        <span class="text-[10px] text-slate-400 font-normal block mt-0.5"
          >Version locked at submission on Oct 14, 2024</span
        >
      </div>

      <div class="space-y-2 text-xs">
        <div
          class="w-full border border-slate-200 p-2.5 rounded-lg font-bold flex items-center justify-between bg-slate-50/40"
        >
          <div class="flex items-center space-x-2.5 min-w-0">
            <span
              class="bg-red-50 text-red-700 text-[10px] font-black px-1.5 py-1 rounded border border-red-100 shadow-inner"
              >PDF</span
            >
            <div class="min-w-0 flex-1">
              <span class="text-slate-800 block truncate"
                >Alex_Rivera_Staff_J...</span
              >
              <span class="text-[10px] text-slate-400 block mt-0.5 font-normal"
                >1.4 MB &bull; ATS Parsed</span
              >
            </div>
          </div>
          <button
            class="p-1.5 hover:bg-slate-100 text-slate-400 rounded-md shrink-0"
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
                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"
              />
            </svg>
          </button>
        </div>

        <div
          class="border border-slate-100 rounded-xl p-3 bg-slate-50/30 space-y-1"
        >
          <span
            class="text-[10px] uppercase font-bold text-slate-400 tracking-wider block"
            >Cover Statement</span
          >
          <p
            class="text-[11px] text-slate-500 font-normal leading-relaxed line-clamp-3"
          >
            "I am deeply inspired by Linear's developer tool design parameters.
            Over the past 4 years, I have architected accessible reactive
            component architectures supporting scalable developer ecosystems
            globally..."
          </p>
          <button
            class="text-blue-600 font-bold text-[11px] hover:underline pt-0.5 block"
          >
            Read full statement (320 words)
          </button>
        </div>

        <a
          href="#"
          class="border border-slate-200 hover:bg-slate-50 p-2.5 rounded-lg flex items-center justify-between text-slate-700 font-bold transition-all"
        >
          <span class="flex items-center"
            ><svg
              class="w-4 h-4 mr-2 text-slate-400"
              fill="none"
              viewBox="0 0 24 24"
              stroke="currentColor"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"
              /></svg
            >Alex Rivera Portfolio / GitHub</span
          >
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
              d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"
            />
          </svg>
        </a>
      </div>
    </div>

    <!-- Application Critical Control Banner Box Block Area -->
    <div
      class="bg-red-50/50 border border-red-100 rounded-xl p-5 space-y-4 shadow-sm"
    >
      <div class="space-y-0.5">
        <h3 class="text-xs font-black text-slate-900 uppercase tracking-wider">
          Application Control
        </h3>
        <p class="text-[11px] text-slate-400 font-normal leading-normal">
          Need to adjust your candidacy parameters or have inquiries for
          recruitment support?
        </p>
      </div>

      <div class="space-y-2 text-xs font-bold">
        <button
          class="w-full bg-white hover:bg-red-50 text-red-600 border border-red-200 px-4 py-2.5 rounded-lg shadow-sm transition-all flex items-center justify-center space-x-1.5"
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
              d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"
            />
          </svg>
          <span>Withdraw My Application</span>
        </button>
        <button
          class="w-full text-slate-500 hover:text-slate-700 text-[11px] font-semibold text-center mt-1 block hover:underline"
        >
          Candidate Dispute Resolution & Help
        </button>
      </div>
    </div>
  </div>
</template>
