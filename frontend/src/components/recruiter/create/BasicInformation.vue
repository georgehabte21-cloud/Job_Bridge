<template>
  <div
    class="bg-white border border-slate-200 rounded-xl p-6 space-y-5 shadow-sm"
  >
    <div class="flex items-center space-x-2 border-b border-slate-100 pb-3">
      <div
        class="w-6 h-6 rounded-md bg-blue-50 text-blue-600 flex items-center justify-center text-xs font-bold"
      >
        1
      </div>
      <h3 class="text-sm font-black text-slate-900 uppercase tracking-wide">
        Card 1: Basic Information
      </h3>
    </div>

    <div
      class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs font-medium text-slate-700"
    >
      <div class="md:col-span-2 space-y-1.5">
        <label class="block text-slate-500"
          >Job Title <span class="text-red-500">*</span></label
        >
        <input
          type="text"
          value="Senior Staff Frontend Engineer (Design Systems)"
          class="w-full bg-slate-50 border border-slate-200 rounded-lg p-2.5 focus:outline-none focus:ring-1 focus:ring-blue-500 text-slate-900 font-semibold"
        />
      </div>

      <div class="space-y-1.5">
        <label class="block text-slate-500">Hiring Organization</label>
        <div
          class="w-full bg-slate-100 border border-slate-200 rounded-lg p-2.5 text-slate-800 font-bold flex items-center justify-between"
        >
          <span>Linear Technologies</span>
          <span
            class="bg-emerald-50 text-emerald-700 text-[9px] font-bold px-1.5 py-0.5 rounded border border-emerald-100 uppercase tracking-wide"
            >Authorized</span
          >
        </div>
      </div>

      <div class="space-y-1.5">
        <label class="block text-slate-500"
          >Job Category <span class="text-red-500">*</span></label
        >
        <select
          class="w-full bg-slate-50 border border-slate-200 rounded-lg p-2.5 focus:outline-none focus:ring-1 focus:ring-blue-500 text-slate-900 font-bold"
        >
          <option>Engineering & Software Development</option>
        </select>
      </div>

      <div class="space-y-2">
        <label class="block text-slate-500">Employment Type</label>
        <div class="flex items-center gap-1.5">
          <button
            class="bg-[#0B2545] text-white px-3 py-2 rounded-lg font-bold text-[11px] shadow-sm"
          >
            Full-time
          </button>
          <button
            class="bg-slate-50 hover:bg-slate-100 border border-slate-200 text-slate-600 px-3 py-2 rounded-lg font-bold text-[11px]"
          >
            Contract
          </button>
        </div>
      </div>

      <div class="space-y-2">
        <label class="block text-slate-500">Work Arrangement</label>
        <div class="flex items-center gap-1.5">
          <button
            class="bg-slate-50 hover:bg-slate-100 border border-slate-200 text-slate-600 px-3 py-2 rounded-lg font-bold text-[11px]"
          >
            Remote
          </button>
          <button
            class="bg-[#0B2545] text-white px-3 py-2 rounded-lg font-bold text-[11px] shadow-sm"
          >
            Hybrid
          </button>
        </div>
      </div>
    </div>
  </div>
</template>
