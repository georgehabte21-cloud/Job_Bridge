<template>
  <div
    class="bg-white border border-slate-200 rounded-xl p-6 space-y-5 shadow-sm"
  >
    <div class="flex items-center space-x-2 border-b border-slate-100 pb-3">
      <div
        class="w-6 h-6 rounded-md bg-blue-50 text-blue-600 flex items-center justify-center text-xs font-bold"
      >
        3
      </div>
      <h3 class="text-sm font-black text-slate-900 uppercase tracking-wide">
        Card 3: Location & Compensation
      </h3>
    </div>

    <div
      class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs font-medium text-slate-700"
    >
      <div class="space-y-1.5">
        <label class="block text-slate-500">Country / Jurisdiction</label>
        <select
          class="w-full bg-slate-50 border border-slate-200 rounded-lg p-2.5 text-slate-900 font-bold focus:outline-none"
        >
          <option>United States</option>
        </select>
      </div>

      <div class="space-y-1.5">
        <label class="block text-slate-500">Primary Office / Hub</label>
        <select
          class="w-full bg-slate-50 border border-slate-200 rounded-lg p-2.5 text-slate-900 font-bold focus:outline-none"
        >
          <option>San Francisco, CA (SF/Bay Area)</option>
        </select>
      </div>

      <!-- Financial Slider Layout Frame Blocks -->
      <div class="md:col-span-2 space-y-3 border-t border-slate-100 pt-4">
        <div class="flex justify-between items-center">
          <label
            class="block text-slate-500 font-bold uppercase tracking-wider text-[10px]"
            >Annual Base Salary Structure (USD)</label
          >
          <span
            class="text-[10px] text-teal-600 bg-teal-50 px-1.5 py-0.5 rounded font-bold uppercase"
            >Pay Transparency Compliant</span
          >
        </div>

        <div class="grid grid-cols-2 gap-4">
          <div class="space-y-1">
            <span class="text-[11px] text-slate-400 block">Minimum Base</span>
            <span class="text-sm font-black text-slate-900 block"
              >$185,000 / yr</span
            >
          </div>
          <div class="space-y-1 text-right">
            <span class="text-[11px] text-slate-400 block">Maximum Base</span>
            <span class="text-sm font-black text-slate-900 block"
              >$225,000 / yr</span
            >
          </div>
        </div>

        <div class="w-full bg-slate-100 h-2 rounded-full relative mt-1">
          <div
            class="absolute left-1/4 right-1/4 bg-blue-600 h-full rounded-full"
          ></div>
          <div
            class="absolute left-1/4 top-1/2 -translate-y-1/2 w-4 h-4 bg-white border-2 border-blue-600 rounded-full shadow cursor-pointer"
          ></div>
          <div
            class="absolute right-1/4 top-1/2 -translate-y-1/2 w-4 h-4 bg-white border-2 border-blue-600 rounded-full shadow cursor-pointer"
          ></div>
        </div>
      </div>
    </div>
  </div>
</template>
