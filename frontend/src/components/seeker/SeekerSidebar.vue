<template>
  <!-- Removed flex-1, added w-64 and shrink-0 to fix the layout width issue -->
  <aside
    class="bg-[#0f2942] text-slate-300 flex flex-col justify-between p-4 w-64 shrink-0 h-[calc(100vh-64px)] sticky top-16"
  >
    <div class="space-y-6">
      <nav class="space-y-1 text-xs font-bold">
        <a
          href="#"
          class="flex items-center space-x-3 bg-blue-600/90 text-white px-3 py-2.5 rounded-lg shadow-md transition-all"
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
              d="M4 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2V6z"
            />
          </svg>
          <span>Overview</span>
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
              d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
            />
          </svg>
          <span>My Profile & Resume</span>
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
              d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
            />
          </svg>
          <span>Find Jobs</span>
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
              d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"
            />
          </svg>
          <span>Saved Jobs</span>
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
              d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"
            />
          </svg>
          <span>My Applications</span>
        </a>
      </nav>
    </div>

    <!-- Admin Account Integration Summary Footer Card Layout -->
    <div
      class="border-t border-slate-800 pt-4 flex items-center justify-between text-xs"
    >
      <div class="flex items-center space-x-2.5 min-w-0">
        <div
          class="w-8 h-8 rounded-full bg-blue-600 text-white font-bold flex items-center justify-center shrink-0 shadow-inner"
        >
          AR
        </div>
        <div class="min-w-0 flex-1">
          <span class="text-white block font-black truncate">Alex Rivera</span>
          <span class="text-[10px] text-slate-500 block truncate"
            >Job Seeker</span
          >
        </div>
      </div>
      <button class="text-slate-500 hover:text-slate-300 p-1.5 rounded-md">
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
            d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"
          />
        </svg>
      </button>
    </div>
  </aside>
</template>
