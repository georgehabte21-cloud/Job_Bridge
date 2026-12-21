<template>
  <aside
    class="bg-[#111827] text-slate-300 flex flex-col justify-between p-4 border-r border-slate-800"
  >
    <div class="space-y-6">
      <div
        class="px-2 py-3 flex items-center space-x-2 text-white font-black text-lg tracking-tight"
      >
        <svg
          class="w-5 h-5 text-blue-500"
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
      </div>

      <span
        class="text-[10px] font-bold text-slate-500 uppercase tracking-widest px-2 block"
        >Recruiter Portal</span
      >

      <nav class="space-y-1 text-xs font-semibold">
        <a
          href="#"
          class="flex items-center space-x-3 text-slate-400 hover:text-white px-3 py-2.5 rounded-lg transition-colors"
        >
          <svg
            class="w-4 h-4 shrink-0"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M4 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2V16zM14 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2V16z"
            />
          </svg>
          <span>Dashboard Overview</span>
        </a>
        <a
          href="#"
          class="flex items-center space-x-3 text-slate-400 hover:text-white px-3 py-2.5 rounded-lg transition-colors"
        >
          <svg
            class="w-4 h-4 shrink-0"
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
          <span>Job Management</span>
        </a>
        <a
          href="#"
          class="flex items-center space-x-3 bg-blue-600 text-white px-3 py-2.5 rounded-lg shadow-md transition-colors"
        >
          <svg
            class="w-4 h-4 shrink-0"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"
            />
          </svg>
          <span>Create Job</span>
        </a>
      </nav>
    </div>

    <div
      class="border-t border-slate-800 pt-4 flex items-center space-x-3 text-xs"
    >
      <div
        class="w-8 h-8 rounded-full bg-slate-800 text-white font-bold flex items-center justify-center border border-slate-700 shadow-inner"
      >
        SJ
      </div>
      <div class="min-w-0 flex-1">
        <span class="text-white block font-bold truncate">Sarah Jenkins</span>
        <span class="text-[10px] text-slate-500 block truncate"
          >Linear Technologies</span
        >
      </div>
    </div>
  </aside>
</template>
