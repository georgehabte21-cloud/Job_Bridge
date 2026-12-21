<template>
  <div class="space-y-4">
    <div>
      <span
        class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block"
        >Hiring Roadmap</span
      >
      <h2 class="text-lg font-bold text-slate-900 mt-0.5">
        Application Process
      </h2>
    </div>

    <!-- Step Grid Procedural Sequential List Workflow -->
    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
      <div
        class="bg-white border border-slate-200 rounded-xl p-4 space-y-2 relative shadow-sm"
      >
        <div class="flex items-center justify-between">
          <span
            class="bg-blue-50 text-blue-700 text-[9px] font-black px-1.5 py-0.5 rounded uppercase tracking-wide"
            >Stage 1</span
          >
          <span class="text-[10px] text-slate-400 font-medium">1-3 Days</span>
        </div>
        <h4 class="text-xs font-bold text-slate-900">CV & Portfolio</h4>
        <p class="text-[11px] text-slate-500 leading-relaxed">
          Review of GitHub history, code samples, and background alignment.
        </p>
      </div>

      <div
        class="bg-white border border-slate-200 rounded-xl p-4 space-y-2 relative shadow-sm"
      >
        <div class="flex items-center justify-between">
          <span
            class="bg-slate-100 text-slate-700 text-[9px] font-black px-1.5 py-0.5 rounded uppercase tracking-wide"
            >Stage 2</span
          >
          <span class="text-[10px] text-slate-400 font-medium">30 Mins</span>
        </div>
        <h4 class="text-xs font-bold text-slate-900">Tech Screen</h4>
        <p class="text-[11px] text-slate-500 leading-relaxed">
          Conversational technical discussion with a senior engineer.
        </p>
      </div>

      <div
        class="bg-white border border-slate-200 rounded-xl p-4 space-y-2 relative shadow-sm"
      >
        <div class="flex items-center justify-between">
          <span
            class="bg-slate-100 text-slate-700 text-[9px] font-black px-1.5 py-0.5 rounded uppercase tracking-wide"
            >Stage 3</span
          >
          <span class="text-[10px] text-slate-400 font-medium">60 Mins</span>
        </div>
        <h4 class="text-xs font-bold text-slate-900">Practical Coding</h4>
        <p class="text-[11px] text-slate-500 leading-relaxed">
          Paired implementation session testing real-world APIs and UI
          components.
        </p>
      </div>

      <div
        class="bg-white border border-slate-200 rounded-xl p-4 space-y-2 relative shadow-sm"
      >
        <div class="flex items-center justify-between">
          <span
            class="bg-slate-100 text-slate-700 text-[9px] font-black px-1.5 py-0.5 rounded uppercase tracking-wide"
            >Stage 4</span
          >
          <span class="text-[10px] text-slate-400 font-medium">Final</span>
        </div>
        <h4 class="text-xs font-bold text-slate-900">Offer & Welcome</h4>
        <p class="text-[11px] text-slate-500 leading-relaxed">
          Formal compensation package discussion and onboarding coordination.
        </p>
      </div>
    </div>
  </div>
</template>
