<template>
  <section
    class="bg-[#0B2545] rounded-2xl p-8 md:p-10 text-white flex flex-col md:flex-row md:items-center md:justify-between gap-6 shadow-md"
  >
    <div class="space-y-2 max-w-2xl">
      <div
        class="flex items-center space-x-2 text-xs font-semibold text-teal-400 uppercase tracking-wider"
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
            stroke-width="2"
            d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
          />
        </svg>
        <span>Recruiter Suite Platform Upgrade</span>
      </div>
      <h2 class="text-2xl font-bold tracking-tight">
        Ready to Find Your Next Great Hire?
      </h2>
      <p class="text-slate-300 text-xs leading-relaxed">
        Establish your organization’s talent hub, broadcast active vacancies
        directly to qualified domain specialists, and streamline candidate
        discovery workflows with integrated screening tools.
      </p>
    </div>

    <!-- Actions Split Row Container -->
    <div class="flex items-center space-x-3 shrink-0">
      <button
        class="bg-teal-600 hover:bg-teal-500 text-white font-bold text-xs px-5 py-3 rounded-lg shadow-sm transition-colors flex items-center space-x-1.5"
      >
        <span>Join as an Employer</span>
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
            d="M14 5l7 7m0 0l-7 7m7-7H3"
          />
        </svg>
      </button>
      <button
        class="bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 font-semibold text-xs px-5 py-3 rounded-lg transition-colors"
      >
        Learn More
      </button>
    </div>
  </section>
</template>
