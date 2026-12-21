<script setup>
import { ref } from "vue";
import { useJobStore } from "../../stores/jobStore";

const jobStore = useJobStore();

const search = ref("");
const location = ref("");
const categoryId = ref("");

async function searchJobs() {
  // Update the shared filters used by the jobs page.
  jobStore.filters.search = search.value.trim();
  jobStore.filters.location = location.value.trim();
  jobStore.filters.category_id = categoryId.value;

  // Fetch the first page using the selected filters.
  await jobStore.fetchJobs({ page: 1 });

  // Scroll to the jobs section after applying the filters.
  document.getElementById("jobs")?.scrollIntoView({
    behavior: "smooth",
    block: "start",
  });
}
</script>

<template>
  <section class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-20">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
      <div class="lg:col-span-7 space-y-6">
        <span
          class="text-sm font-semibold text-blue-600 tracking-wide uppercase"
        >
          Your next opportunity starts here
        </span>

        <h1
          class="text-5xl font-extrabold text-slate-900 tracking-tight leading-none"
        >
          Find the Work That<br />
          <span class="text-blue-600">Moves You Forward</span>
        </h1>

        <p class="text-lg text-slate-600 max-w-xl">
          Discover vetted career opportunities at industry-leading companies, or
          recruit high-impact talent for your mission-driven team.
        </p>

        <div class="flex items-center space-x-4 pt-2">
          <button
            type="button"
            @click="searchJobs"
            class="bg-teal-600 hover:bg-teal-700 text-white font-medium px-6 py-3 rounded-lg transition-colors"
          >
            Explore Jobs
          </button>

          <RouterLink
            to="/register"
            class="text-slate-700 hover:text-slate-900 font-medium px-4 py-3"
          >
            Create Your Profile
          </RouterLink>
        </div>
      </div>

      <div class="lg:col-span-5 relative">
        <div
          class="w-full aspect-[4/5] rounded-2xl overflow-hidden shadow-2xl border border-slate-100"
        >
          <img
            src="/images/home.jpg"
            alt="CareerBridge Platform Interface Layout"
            class="w-full h-full object-cover object-top"
          />
        </div>
      </div>
    </div>

    <form
      @submit.prevent="searchJobs"
      class="mt-12 bg-white rounded-xl shadow-lg border border-slate-200/80 p-4 max-w-5xl"
    >
      <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-center">
        <div
          class="md:col-span-5 flex items-center space-x-2 px-2 border-r border-slate-100"
        >
          <svg
            class="w-5 h-5 text-slate-400 shrink-0"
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
            aria-label="Search by job title or company"
            class="w-full focus:outline-none text-sm text-slate-800"
          />
        </div>

        <div
          class="md:col-span-4 flex items-center space-x-2 px-2 border-r border-slate-100"
        >
          <svg
            class="w-5 h-5 text-slate-400 shrink-0"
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
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"
            />
          </svg>

          <input
            v-model="location"
            type="text"
            placeholder="City or Remote"
            aria-label="Filter by location"
            class="w-full focus:outline-none text-sm text-slate-800"
          />
        </div>

        <div
          class="md:col-span-3 flex flex-col sm:flex-row items-stretch sm:items-center gap-3 pl-2"
        >
          <select
            v-model="categoryId"
            aria-label="Filter by job category"
            class="min-w-0 flex-1 focus:outline-none text-sm text-slate-600 bg-transparent pr-2"
          >
            <option value="">All Categories</option>
            <option
              v-for="category in jobStore.categories"
              :key="category.id"
              :value="String(category.id)"
            >
              {{ category.name }}
            </option>
          </select>

          <button
            type="submit"
            :disabled="jobStore.loading"
            class="bg-blue-600 hover:bg-blue-700 disabled:opacity-60 disabled:cursor-not-allowed text-white font-medium text-sm px-5 py-2.5 rounded-lg transition-colors"
          >
            {{ jobStore.loading ? "Searching..." : "Search" }}
          </button>
        </div>
      </div>
    </form>
  </section>
</template>
