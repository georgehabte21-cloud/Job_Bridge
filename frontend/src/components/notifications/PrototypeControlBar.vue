<template>
  <div
    class="bg-blue-950 text-white px-4 py-2 flex flex-col sm:flex-row items-center justify-between text-xs gap-2 font-medium border-b border-blue-900"
  >
    <div class="flex items-center gap-2 tracking-wide">
      <span class="h-2 w-2 rounded-full bg-teal-400"></span>
      <span class="font-bold uppercase text-[10px] text-teal-400"
        >Interactive Prototype Control</span
      >
      <span class="text-blue-300 hidden sm:inline">|</span>
      <span class="text-blue-200"
        >Switch user perspective and system UI states:</span
      >
    </div>
    <div class="flex flex-wrap items-center gap-3">
      <div
        class="flex items-center bg-blue-900/60 p-0.5 rounded-lg border border-blue-800"
      >
        <button
          class="bg-teal-500 text-blue-950 px-2.5 py-1 rounded font-bold transition"
        >
          Job Seeker
        </button>
        <button
          class="text-blue-200 px-2.5 py-1 rounded hover:text-white transition"
        >
          Recruiter
        </button>
        <button
          class="text-blue-200 px-2.5 py-1 rounded hover:text-white transition"
        >
          Admin
        </button>
      </div>
      <button
        class="flex items-center gap-1 text-blue-200 hover:text-white bg-blue-900/40 px-2 py-1 rounded border border-blue-800/80"
      >
        <svg
          xmlns="http://w3.org"
          class="h-3 w-3 text-blue-400"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M19 9l-7 7-7-7"
          />
        </svg>
        Dropdown Popover
      </button>
      <button class="text-blue-300 hover:text-white transition">
        Zero State
      </button>
      <button class="text-blue-300 hover:text-white transition">
        Skeleton
      </button>
    </div>
  </div>
</template>
