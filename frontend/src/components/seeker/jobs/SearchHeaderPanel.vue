<script setup>
import { useJobStore } from "@/stores/jobStore";

const jobStore = useJobStore();

function searchJobs() {
  jobStore.applyFilters();
}

function searchPopular(term) {
  jobStore.filters.search = term;
  jobStore.applyFilters();
}
</script>

<template>
  <div
    class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm space-y-5"
  >
    <div class="border-b border-slate-100 pb-3">
      <div
        class="flex items-center space-x-2 text-[10px] font-bold text-slate-400 uppercase tracking-widest"
      >
        <span>Overview</span>
        <span>•</span>
        <span>Find Jobs</span>
      </div>

      <h1 class="text-2xl font-black text-slate-900 tracking-tight mt-1">
        Find Your Next Opportunity
      </h1>

      <p class="text-xs text-slate-500 mt-1">
        Search real job opportunities from registered employers.
      </p>
    </div>

    <form
      @submit.prevent="searchJobs"
      class="bg-slate-50 border border-slate-200 rounded-xl p-2.5"
    >
      <div
        class="grid grid-cols-1 md:grid-cols-12 gap-2.5 items-center text-xs"
      >
        <div class="md:col-span-5 bg-white border rounded-lg px-3 py-3">
          <input
            v-model="jobStore.filters.search"
            type="search"
            placeholder="Job title or keyword"
            class="w-full outline-none text-slate-900 bg-transparent"
          />
        </div>

        <div class="md:col-span-4 bg-white border rounded-lg px-3 py-3">
          <input
            v-model="jobStore.filters.location"
            type="text"
            placeholder="Location"
            class="w-full outline-none text-slate-900 bg-transparent"
          />
        </div>

        <div class="md:col-span-2 bg-white border rounded-lg px-2 py-3">
          <select
            v-model="jobStore.filters.category_id"
            class="w-full outline-none bg-transparent text-slate-600"
          >
            <option value="">All categories</option>
            <option
              v-for="category in jobStore.categories"
              :key="category.id"
              :value="category.id"
            >
              {{ category.name }}
            </option>
          </select>
        </div>

        <div class="md:col-span-1">
          <button
            type="submit"
            :disabled="jobStore.loading"
            class="w-full bg-blue-600 hover:bg-blue-700 disabled:opacity-50 text-white font-bold py-3 rounded-lg"
          >
            Search
          </button>
        </div>
      </div>
    </form>

    <div class="flex flex-wrap items-center gap-2 text-[11px] text-slate-500">
      <span class="font-bold uppercase text-[9px]"> Popular Searches: </span>

      <button
        v-for="term in ['Developer', 'Software Engineer', 'Designer']"
        :key="term"
        @click="searchPopular(term)"
        class="bg-slate-50 border px-2 py-1 rounded hover:bg-slate-100"
      >
        {{ term }}
      </button>
    </div>
  </div>
</template>
