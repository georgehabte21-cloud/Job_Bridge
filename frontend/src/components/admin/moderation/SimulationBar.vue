<template>
  <div
    class="bg-white border border-slate-200 px-4 py-2 rounded-xl flex flex-wrap items-center gap-1.5 text-[11px] font-bold text-slate-400 shadow-sm"
  >
    <span
      class="uppercase tracking-widest text-[9px] font-black text-slate-400 mr-2 flex items-center"
    >
      <svg
        class="w-3.5 h-3.5 mr-1 text-slate-300"
        fill="none"
        viewBox="0 0 24 24"
        stroke="currentColor"
      >
        <path
          stroke-linecap="round"
          stroke-linejoin="round"
          stroke-width="2"
          d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
        />
        <path
          stroke-linecap="round"
          stroke-linejoin="round"
          stroke-width="2"
          d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"
        />
      </svg>
      View Simulation Mode:
    </span>
    <button class="bg-[#111827] text-white px-2.5 py-1 rounded shadow-sm">
      Default (Company Verification)
    </button>
    <button class="hover:text-slate-700 px-2.5 py-1 transition-colors">
      Job Postings Tab
    </button>
    <button class="hover:text-slate-700 px-2.5 py-1 transition-colors">
      Reported Content Tab
    </button>
    <button class="hover:text-slate-700 px-2.5 py-1 transition-colors">
      Review Drawer Open
    </button>
    <button class="hover:text-slate-700 px-2.5 py-1 transition-colors">
      Moderation Decision Modal
    </button>
  </div>
</template>
