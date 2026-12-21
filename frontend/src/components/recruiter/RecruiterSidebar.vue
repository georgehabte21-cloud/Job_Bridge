<template>
  <aside
    class="bg-[#111827] text-slate-00 flex flex-col justify-between p-4 border-r border-slate-800"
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

      <!-- Updated Navigation Link Elements with Exact Saturated Blue Active State Colors -->
      <nav class="space-y-1 text-xs font-semibold">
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
              d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"
            />
          </svg>
          <span>Company Profile</span>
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
              d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"
            />
          </svg>
          <span>Applicants Management</span>
        </a>
      </nav>
    </div>

    <!-- Foot Admin Link -->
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
