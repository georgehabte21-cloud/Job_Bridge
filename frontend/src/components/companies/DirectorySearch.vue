<script setup>
defineProps({
  search: {
    type: String,
    default: "",
  },
  industry: {
    type: String,
    default: "",
  },
});

defineEmits(["update:search", "update:industry", "search"]);
</script>

<template>
  <section class="border-b border-slate-200 bg-white py-10 shadow-sm">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <div class="mb-6">
        <div
          class="flex items-center space-x-2 text-xs font-semibold uppercase tracking-wider text-blue-600"
        >
          <svg
            class="h-4 w-4"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2.5"
              d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
            />
          </svg>
          <span>Vetted Directory</span>
        </div>

        <h1 class="mt-1 text-3xl font-extrabold tracking-tight text-slate-900">
          Explore Companies
        </h1>

        <p class="mt-1 text-xs text-slate-500">
          Discover employers, explore their industries, and find organizations
          with current job opportunities.
        </p>
      </div>

      <form
        class="max-w-5xl rounded-xl border border-slate-200 bg-slate-50 p-3"
        @submit.prevent="$emit('search')"
      >
        <div class="grid grid-cols-1 items-center gap-3 md:grid-cols-12">
          <div
            class="flex items-center space-x-2 border-b border-slate-200 px-2 pb-2 md:col-span-5 md:border-b-0 md:border-r md:pb-0"
          >
            <svg
              class="h-4 w-4 shrink-0 text-slate-400"
              fill="none"
              viewBox="0 0 24 24"
              stroke="currentColor"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
              />
            </svg>

            <input
              :value="search"
              type="search"
              placeholder="Search company name"
              aria-label="Search company name"
              class="w-full bg-transparent text-xs text-slate-800 focus:outline-none"
              @input="$emit('update:search', $event.target.value)"
            />
          </div>

          <div
            class="flex items-center space-x-2 border-b border-slate-200 px-2 pb-2 md:col-span-4 md:border-b-0 md:border-r md:pb-0"
          >
            <svg
              class="h-4 w-4 shrink-0 text-slate-400"
              fill="none"
              viewBox="0 0 24 24"
              stroke="currentColor"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1"
              />
            </svg>

            <input
              :value="industry"
              type="text"
              placeholder="Industry (e.g. Technology)"
              aria-label="Filter by industry"
              class="w-full bg-transparent text-xs text-slate-700 focus:outline-none"
              @input="$emit('update:industry', $event.target.value)"
            />
          </div>

          <div class="md:col-span-3">
            <button
              type="submit"
              class="flex w-full items-center justify-center space-x-2 rounded-lg bg-[#0B2545] px-4 py-2.5 text-xs font-medium text-white transition-colors hover:bg-slate-800"
            >
              <svg
                class="h-4 w-4"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
                />
              </svg>
              <span>Search Platform</span>
            </button>
          </div>
        </div>
      </form>
    </div>
  </section>
</template>
