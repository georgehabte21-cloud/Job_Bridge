<template>
  <div
    class="fixed bottom-6 left-1/2 -translate-x-1/2 max-w-2xl w-full px-4 z-50 animate-bounce"
  >
    <div
      class="bg-slate-900 text-white rounded-xl shadow-2xl p-4 border border-slate-800 flex items-center justify-between gap-4"
    >
      <div class="flex items-center space-x-3 text-xs">
        <div class="p-2 bg-blue-500/20 text-blue-400 rounded-lg shrink-0">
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
              d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"
            />
          </svg>
        </div>
        <div>
          <h4 class="font-bold tracking-tight">
            Unsaved Configuration Changes
          </h4>
          <p class="text-slate-400 text-[11px] mt-0.5">
            You have pending modifications in Job Publishing & Moderation
            policy.
          </p>
        </div>
      </div>
      <div class="flex items-center gap-2 text-[11px] font-bold shrink-0">
        <button
          class="text-slate-400 hover:text-white px-3 py-2 transition-colors"
        >
          Revert All
        </button>
        <button
          class="bg-emerald-600 hover:bg-emerald-500 text-white px-4 py-2 rounded-lg shadow-md transition-all flex items-center space-x-1"
        >
          <svg
            class="w-3.5 h-3.5"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2.5"
              d="M5 13l4 4L19 7"
            />
          </svg>
          <span>Save All Changes</span>
        </button>
      </div>
    </div>
  </div>
</template>
