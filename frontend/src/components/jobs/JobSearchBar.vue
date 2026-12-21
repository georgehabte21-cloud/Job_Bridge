<script setup>
import { computed, onMounted, ref, watch } from "vue";
import { useJobStore } from "../../stores/jobStore";

const jobStore = useJobStore();

const search = ref(jobStore.filters.search);
const location = ref(jobStore.filters.location);

const categories = computed(() => jobStore.categories);

onMounted(() => {
  jobStore.fetchCategories();
});

watch(
  () => jobStore.filters.search,
  (value) => {
    search.value = value;
  },
);

watch(
  () => jobStore.filters.location,
  (value) => {
    location.value = value;
  },
);

async function submitSearch() {
  jobStore.filters.search = search.value.trim();
  jobStore.filters.location = location.value.trim();
  await jobStore.applyFilters();
}
</script>

<template>
  <section class="bg-white border-b border-slate-200 py-8 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="mb-4">
        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">
          Find Your Next Opportunity
        </h1>
        <p class="text-slate-500 text-sm mt-1">
          Explore vetted roles matching your expertise and workplace
          preferences.
        </p>
      </div>

      <form
        class="bg-slate-50 rounded-xl border border-slate-200/80 p-3 max-w-6xl"
        @submit.prevent="submitSearch"
      >
        <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-center">
          <div
            class="md:col-span-4 flex items-center space-x-2 px-2 border-b md:border-b-0 md:border-r border-slate-200 pb-2 md:pb-0"
          >
            <svg
              class="w-4 h-4 text-slate-400"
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
              v-model="search"
              type="search"
              placeholder="Job title or company"
              class="w-full bg-transparent focus:outline-none text-xs text-slate-800"
            />
          </div>

          <div
            class="md:col-span-3 flex items-center space-x-2 px-2 border-b md:border-b-0 md:border-r border-slate-200 pb-2 md:pb-0"
          >
            <svg
              class="w-4 h-4 text-slate-400"
              fill="none"
              viewBox="0 0 24 24"
              stroke="currentColor"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"
              />
            </svg>
            <input
              v-model="location"
              type="text"
              placeholder="Location"
              class="w-full bg-transparent focus:outline-none text-xs text-slate-800"
            />
          </div>

          <div
            class="md:col-span-3 flex items-center space-x-2 px-2 pb-2 md:pb-0"
          >
            <svg
              class="w-4 h-4 text-slate-400"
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

            <select
              v-model="jobStore.filters.category_id"
              class="w-full bg-transparent focus:outline-none text-xs text-slate-700"
            >
              <option value="">All categories</option>
              <option
                v-for="category in categories"
                :key="category.id"
                :value="String(category.id)"
              >
                {{ category.name }}
              </option>
            </select>
          </div>

          <div class="md:col-span-2">
            <button
              type="submit"
              :disabled="jobStore.loading"
              class="w-full bg-blue-600 hover:bg-blue-700 disabled:opacity-60 text-white font-medium text-xs py-2.5 px-4 rounded-lg flex items-center justify-center space-x-2 transition-colors shadow-sm"
            >
              <span>{{
                jobStore.loading ? "Searching..." : "Search Jobs"
              }}</span>
            </button>
          </div>
        </div>
      </form>
    </div>
  </section>
</template>
