<template>
  <div
    class="bg-emerald-600 border border-emerald-700/30 text-white rounded-xl p-5 shadow-sm space-y-4 relative overflow-hidden"
  >
    <!-- Background overlay vector grid trace -->
    <div
      class="absolute inset-0 opacity-10 bg-[radial-gradient(#fff_1px,transparent_1px)] [background-size:12px_16px] pointer-events-none"
    ></div>

    <div class="flex items-center space-x-2 relative z-10">
      <div class="p-1 bg-white/20 rounded-md">
        <svg
          class="w-4 h-4 text-emerald-100"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"
          />
        </svg>
      </div>
      <h3 class="text-xs font-black uppercase tracking-wider text-emerald-50">
        Upcoming Interview &bull; Round 2: Technical Architecture
      </h3>
    </div>

    <!-- Details Quick Specifications Parameter Matrix Row Grid -->
    <div
      class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-1 text-xs relative z-10"
    >
      <div class="space-y-1 border-l-2 border-white/20 pl-3">
        <span
          class="text-emerald-200 block text-[10px] uppercase font-bold tracking-wider"
          >Date & Time</span
        >
        <span class="text-base font-black block tracking-tight leading-tight"
          >Tomorrow, Thursday, Nov 7, 2024</span
        >
        <span class="text-emerald-100 block font-medium mt-1"
          >2:00 PM - 3:00 PM EST
          <span class="text-[10px] opacity-75"
            >(UTC -05:00 Eastern Time)</span
          ></span
        >
      </div>

      <div class="space-y-1 border-l-2 border-white/20 pl-3">
        <span
          class="text-emerald-200 block text-[10px] uppercase font-bold tracking-wider"
          >Meeting Format & Location</span
        >
        <span
          class="text-base font-black block tracking-tight flex items-center"
          ><svg
            class="w-4 h-4 mr-1.5 shrink-0"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"
            /></svg
          >Online Video Call (Google Meet)</span
        >
        <span
          class="text-emerald-100 block font-mono font-medium mt-1 select-all underline opacity-90"
          >://google.com</span
        >
      </div>
    </div>

    <!-- Active Call CTA Trigger Controls Footer -->
    <div
      class="flex flex-wrap items-center gap-2 pt-2 border-t border-white/10 text-xs font-bold relative z-10"
    >
      <button
        class="bg-white text-emerald-800 hover:bg-emerald-50 px-5 py-2.5 rounded-lg shadow-sm transition-all flex items-center space-x-1.5"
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
            stroke-width="2.5"
            d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"
          />
        </svg>
        <span>Join Interview Call</span>
      </button>
      <button
        class="bg-emerald-700/60 hover:bg-emerald-700/80 border border-emerald-500/30 text-white px-4 py-2.5 rounded-lg transition-colors flex items-center space-x-1.5"
      >
        <svg
          class="w-4 h-4 text-emerald-200"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"
          />
        </svg>
        <span>Add to Calendar</span>
      </button>
      <div
        class="ml-auto text-[11px] text-emerald-100 font-medium flex items-center opacity-85"
      >
        <svg
          class="w-4 h-4 mr-1"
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
        Confirmed via CareerBridge Cal
      </div>
    </div>
  </div>
</template>
