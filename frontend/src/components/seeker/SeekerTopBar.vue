<template>
  <header
    class="bg-white border-b border-slate-200 h-16 flex items-center justify-between px-6 sticky top-0 z-50 shadow-sm"
  >
    <div class="flex items-center space-x-6">
      <a
        href="#"
        class="flex items-center space-x-2 text-[#0f2942] font-black text-lg tracking-tight"
      >
        <svg
          class="w-5 h-5 text-blue-600"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2.5"
            d="M13 10V3L4 14h7v7l9-11h-7z"
          />
        </svg>
        <span>CareerBridge</span>
      </a>
      <span
        class="text-[10px] font-bold text-slate-400 uppercase tracking-widest border border-slate-200/80 px-2 py-0.5 bg-slate-50 rounded"
        >Job Seeker</span
      >
    </div>

    <!-- Inline Filter Context Operations Center Toggles -->
    <div
      class="hidden xl:flex items-center space-x-1 text-[11px] font-bold text-slate-400 bg-slate-100 border border-slate-200 rounded-lg p-1"
    >
      <span
        class="text-[9px] uppercase tracking-widest px-2 font-black text-slate-400"
        >Dashboard Preview Mode:</span
      >
      <button class="bg-[#0f2942] text-white px-2.5 py-1 rounded shadow-sm">
        Default (Active)
      </button>
      <button class="hover:text-slate-700 px-2.5 py-1">Empty State</button>
      <button class="hover:text-slate-700 px-2.5 py-1">Loading Skeleton</button>
    </div>

    <div class="flex items-center space-x-4 text-xs font-semibold">
      <div
        class="hidden md:flex items-center bg-slate-50 border border-slate-200 px-3 py-1.5 rounded-lg w-64 text-slate-400"
      >
        <svg
          class="w-4 h-4 mr-2"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
          />
        </svg>
        <span class="text-[11px]">Search jobs, companies, skills...</span>
      </div>
      <span
        class="inline-flex items-center text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full border border-emerald-100 text-[11px]"
      >
        <span
          class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse mr-1.5"
        ></span>
        Actively Looking
      </span>
      <button
        class="p-2 border border-slate-200 hover:bg-slate-50 text-slate-400 rounded-lg shadow-sm"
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
            d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"
          />
        </svg>
      </button>
    </div>
  </header>
</template>
