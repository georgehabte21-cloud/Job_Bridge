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
            d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"
          />
        </svg>
        <span>CareerBridge</span>
      </div>

      <span
        class="text-[10px] font-bold text-slate-500 uppercase tracking-widest px-2 block"
        >System Admin</span
      >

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
          <span>System Overview</span>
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
          <span>User & Recruiter Management</span>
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
              d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"
            />
          </svg>
          <span>Company Moderation</span>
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
              d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10a2 2 0 01-2 2h-2a2 2 0 01-2-2zm9-13v13a2 2 0 01-2 2h-2a2 2 0 01-2-2V6a2 2 0 012-2h2a2 2 0 012 2z"
            />
          </svg>
          <span>Audit Logs & Reports</span>
        </a>
      </nav>
    </div>

    <!-- Cluster Performance Sidebar Footer Card -->
    <div
      class="border-t border-slate-800 pt-4 text-[11px] text-slate-500 space-y-2"
    >
      <div class="flex justify-between items-center px-1">
        <span>US-East-Cluster</span>
        <span class="text-emerald-500 font-bold">Stable</span>
      </div>
      <div class="w-full bg-slate-800 h-1.5 rounded-full overflow-hidden">
        <div class="bg-emerald-500 h-full w-[94%]"></div>
      </div>
    </div>
  </aside>
</template>
