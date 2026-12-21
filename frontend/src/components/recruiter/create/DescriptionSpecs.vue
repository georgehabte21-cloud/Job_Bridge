<template>
  <div
    class="bg-white border border-slate-200 rounded-xl p-6 space-y-5 shadow-sm"
  >
    <div class="flex items-center space-x-2 border-b border-slate-100 pb-3">
      <div
        class="w-6 h-6 rounded-md bg-blue-50 text-blue-600 flex items-center justify-center text-xs font-bold"
      >
        2
      </div>
      <h3 class="text-sm font-black text-slate-900 uppercase tracking-wide">
        Card 2: Job Description & Specifications
      </h3>
    </div>

    <div class="space-y-4 text-xs font-medium text-slate-700">
      <div class="space-y-1.5">
        <div class="flex justify-between items-center text-slate-500">
          <label
            >Short Summary / Feed Teaser
            <span class="text-red-500">*</span></label
          >
          <span class="text-[10px] text-slate-400">142 / 250 Characters</span>
        </div>
        <textarea
          rows="3"
          class="w-full bg-slate-50 border border-slate-200 rounded-lg p-2.5 focus:outline-none focus:ring-1 focus:ring-blue-500 text-slate-800 leading-relaxed"
        >
Lead the technical direction of Linear's cross-platform design system infrastructure. Build resilient, accessible component architectures, and empower 120+ product engineers with unified tools.</textarea
        >
      </div>

      <!-- Selected Benefits Grid Checklist Replacement -->
      <div class="space-y-2 border-t border-slate-100 pt-4">
        <label
          class="block text-slate-500 font-bold uppercase tracking-wider text-[10px]"
          >Benefits & Offerings Selected for Listing</label
        >
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-slate-800">
          <label
            class="flex items-center space-x-2 border border-slate-100 rounded-lg p-2.5 bg-slate-50/50 cursor-pointer"
          >
            <input
              type="checkbox"
              checked
              class="rounded border-slate-300 text-blue-600 focus:ring-blue-500"
            />
            <span class="font-bold"
              >Health, Dental & Vision (100% employer paid)</span
            >
          </label>
          <label
            class="flex items-center space-x-2 border border-slate-100 rounded-lg p-2.5 bg-slate-50/50 cursor-pointer"
          >
            <input
              type="checkbox"
              checked
              class="rounded border-slate-300 text-blue-600 focus:ring-blue-500"
            />
            <span class="font-bold">Flexible PTO & Recharge Weeks</span>
          </label>
        </div>
      </div>
    </div>
  </div>
</template>
