<template>
  <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div
      class="bg-blue-800 rounded-2xl p-8 md:p-12 text-white flex flex-col md:flex-row md:items-center md:justify-between gap-8"
    >
      <div class="space-y-3 max-w-2xl">
        <div
          class="flex items-center space-x-2 text-xs font-semibold text-teal-400"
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
          <span>For Enterprises & High-Growth Startups</span>
        </div>
        <h2 class="text-3xl font-bold tracking-tight">
          Find the Right People for Your Team
        </h2>
        <p class="text-slate-400 text-sm leading-relaxed">
          Reach an engaged network of pre-vetted professionals ready for their
          next chapter. Post your open roles in minutes or browse active
          candidate profiles.
        </p>

        <!-- Checklist Subtext Rows -->
        <div class="flex flex-wrap gap-x-6 gap-y-2 pt-2 text-xs text-slate-300">
          <span class="flex items-center"
            ><svg
              class="w-3.5 h-3.5 text-teal-400 mr-1.5"
              fill="none"
              viewBox="0 0 24 24"
              stroke="currentColor"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M5 13l4 4L19 7"
              /></svg
            >Fast listing review</span
          >
          <span class="flex items-center"
            ><svg
              class="w-3.5 h-3.5 text-teal-400 mr-1.5"
              fill="none"
              viewBox="0 0 24 24"
              stroke="currentColor"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M5 13l4 4L19 7"
              /></svg
            >Candidate quality assurance</span
          >
          <span class="flex items-center"
            ><svg
              class="w-3.5 h-3.5 text-teal-400 mr-1.5"
              fill="none"
              viewBox="0 0 24 24"
              stroke="currentColor"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M5 13l4 4L19 7"
              /></svg
            >Flexible hiring plans</span
          >
        </div>
      </div>

      <!-- Action Button Controls Side Stack -->
      <div
        class="flex flex-col sm:flex-row md:flex-col gap-3 shrink-0 justify-center"
      >
        <a href="/login"
          class="bg-emerald-600 hover:bg-emerald-700 text-white font-medium text-sm px-6 py-3 rounded-lg transition-colors flex items-center justify-center space-x-2"
        >
          <span>Post a Job</span>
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
              d="M12 4v16m8-8H4"
            />
          </svg>
        </a>
        <button
          class="bg-blue-400 hover:bg-slate-700 text-slate-200 border border-slate-700 font-medium text-sm px-6 py-3 rounded-lg transition-colors"
        >
          Explore Employer Solutions
        </button>
      </div>
    </div>
  </section>
</template>
