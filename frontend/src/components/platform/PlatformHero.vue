<template>
  <section
    class="bg-gradient-to-b from-blue-50/50 via-transparent to-transparent pt-12 pb-16 border-b border-slate-100"
  >
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
        <!-- Left Explainer Context -->
        <div class="lg:col-span-7 space-y-6">
          <span
            class="text-xs font-bold text-blue-600 uppercase tracking-widest block"
            >About CareerBridge</span
          >
          <h1
            class="text-4xl font-extrabold text-slate-900 tracking-tight leading-tight"
          >
            Connecting Talent With <br class="hidden sm:inline" />
            <span class="text-blue-600">Verified Opportunity</span>
          </h1>
          <p class="text-sm text-slate-600 leading-relaxed max-w-xl">
            CareerBridge provides a transparent, purposeful ecosystem where
            architecture professionals discover verified openings, evaluate
            operational corporate health indicators, and secure interview
            timelines directly.
          </p>
          <div class="flex flex-wrap gap-3 pt-2 text-xs font-semibold">
            <button
              class="bg-[#0B2545] hover:bg-slate-800 text-white px-5 py-3 rounded-lg shadow-sm transition-colors"
            >
              Explore Our Platform
            </button>
            <button
              class="border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 px-5 py-3 rounded-lg transition-colors"
            >
              Read Our Core Methodology
            </button>
          </div>
        </div>

        <!-- Right Simulated UI Widget Component Frame Block -->
        <div class="lg:col-span-5">
          <div
            class="bg-white border border-slate-200 p-5 rounded-2xl shadow-xl space-y-4"
          >
            <div
              class="flex items-center justify-between border-b border-slate-100 pb-3"
            >
              <div class="flex items-center space-x-3">
                <div
                  class="w-8 h-8 rounded-lg bg-[#0B2545] text-white flex items-center justify-center font-bold text-xs"
                >
                  BP
                </div>
                <div>
                  <h4 class="text-xs font-bold text-slate-900">
                    Staff Frontend Engineer
                  </h4>
                  <span class="text-[10px] text-slate-400 block mt-0.5"
                    >BluePeak Technologies &bull; Remote OK</span
                  >
                </div>
              </div>
              <span
                class="bg-teal-50 text-teal-700 text-[10px] font-bold px-2 py-0.5 rounded"
                >Verified</span
              >
            </div>

            <div class="space-y-2">
              <div class="flex justify-between text-[11px]">
                <span class="text-slate-400">Target Range</span>
                <span class="text-slate-900 font-bold">$175k - $215k /yr</span>
              </div>
              <div
                class="w-full bg-slate-100 h-1.5 rounded-full overflow-hidden"
              >
                <div class="bg-blue-600 h-1.5 w-4/5 rounded-full"></div>
              </div>
            </div>

            <div
              class="pt-1 flex items-center justify-between text-[10px] font-semibold text-slate-400"
            >
              <span class="flex items-center"
                ><svg
                  class="w-3.5 h-3.5 mr-1 text-slate-400"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke="currentColor"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
                  /></svg
                >Active Processing Stage</span
              >
              <span class="text-blue-600 font-bold"
                >Recruiter Screening Scheduled</span
              >
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>
