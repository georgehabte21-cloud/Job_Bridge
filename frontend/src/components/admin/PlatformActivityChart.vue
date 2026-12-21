<template>
  <div
    class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm space-y-4"
  >
    <div
      class="flex justify-between items-center border-b border-slate-100 pb-3"
    >
      <div>
        <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider">
          Platform Activity
        </h3>
        <p class="text-[10px] text-slate-400 mt-0.5">
          Cross-channel throughput of user signups and applications
        </p>
      </div>
      <div class="flex space-x-1 text-[10px] font-bold text-slate-400">
        <button class="text-blue-600 bg-blue-50 px-2 py-0.5 rounded">
          Daily
        </button>
        <button class="hover:text-slate-700 px-2 py-0.5">Weekly</button>
        <button class="hover:text-slate-700 px-2 py-0.5">Monthly</button>
      </div>
    </div>

    <!-- Pure Vector SVG Cross-Telemetry Area Chart Component -->
    <div class="relative w-full h-48 pt-4">
      <svg
        class="w-full h-full"
        viewBox="0 0 600 160"
        preserveAspectRatio="none"
      >
        <defs>
          <linearGradient id="adminChartGradient" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0%" stop-color="#3b82f6" stop-opacity="0.1" />
            <stop offset="100%" stop-color="#3b82f6" stop-opacity="0" />
          </linearGradient>
        </defs>
        <!-- Horizontal Guide Lines -->
        <line
          x1="0"
          y1="40"
          x2="600"
          y2="40"
          stroke="#f1f5f9"
          stroke-width="1"
        />
        <line
          x1="0"
          y1="80"
          x2="600"
          y2="80"
          stroke="#f1f5f9"
          stroke-width="1"
        />
        <line
          x1="0"
          y1="120"
          x2="600"
          y2="120"
          stroke="#f1f5f9"
          stroke-width="1"
        />

        <!-- Fill Paths -->
        <path
          d="M 0 140 Q 150 60 300 110 T 600 30 L 600 160 L 0 160 Z"
          fill="url(#adminChartGradient)"
        />
        <!-- Trend Curves -->
        <path
          d="M 0 140 Q 150 60 300 110 T 600 30"
          fill="none"
          stroke="#3b82f6"
          stroke-width="2.5"
        />

        <circle
          cx="450"
          cy="70"
          r="4.5"
          fill="#3b82f6"
          stroke="#ffffff"
          stroke-width="2"
        />
      </svg>

      <!-- Accurate Custom Floating Tooltip Asset Overlay -->
      <div
        class="absolute top-4 left-[72%] bg-slate-900 text-white rounded-lg p-2 text-[10px] space-y-0.5 shadow-md"
      >
        <span
          class="font-bold block text-center border-b border-slate-800 pb-0.5 mb-1"
          >Oct 24, 2026</span
        >
        <span class="text-slate-300 block">Applications: 1,120</span>
        <span class="text-slate-300 block">Signups: 148</span>
      </div>
    </div>

    <!-- Timeline Labels -->
    <div
      class="flex justify-between items-center text-[10px] text-slate-400 font-medium px-1"
    >
      <span>Oct 01</span>
      <span>Oct 08</span>
      <span>Oct 15</span>
      <span>Oct 22</span>
      <span>Oct 29</span>
    </div>
  </div>
</template>
