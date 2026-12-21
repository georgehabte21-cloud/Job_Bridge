<script setup>
import { reactive, onMounted } from "vue";
import { useCompanyStore } from "../../stores/companyStore";

import DirectorySearch from "../companies/DirectorySearch.vue";
import TopEmployers from "../companies/TopEmployers.vue";
import CompanyGridCard from "../companies/CompanyGridCard.vue";
import RecruiterBanner from "../companies/RecruiterBanner.vue";

const companyStore = useCompanyStore();

const filters = reactive({
  search: "",
  industry: "",
  active_hiring: false,
});

async function loadCompanies(page = 1) {
  await companyStore.fetchCompanies({
    search: filters.search,
    industry: filters.industry,
    active_hiring: filters.active_hiring,
    page,
  });
}

function searchCompanies() {
  loadCompanies(1);
}

function toggleActiveHiring() {
  loadCompanies(1);
}

function clearFilters() {
  filters.search = "";
  filters.industry = "";
  filters.active_hiring = false;
  loadCompanies(1);
}

function changePage(page) {
  if (page >= 1 && page <= companyStore.pagination.last_page) {
    loadCompanies(page);
  }
}

function formatCompany(company) {
  const words = (company.name || "Company").trim().split(/\s+/).filter(Boolean);

  const initials = words
    .slice(0, 2)
    .map((word) => word[0])
    .join("")
    .toUpperCase();

  const openJobs = Number(company.open_jobs_count ?? 0);

  return {
    id: company.id,
    initials: initials || "C",
    initialsBg: "bg-blue-950 text-blue-300",
    title: company.name || "Unnamed company",
    market: company.industry || "Industry not specified",
    location: company.location || "Location not specified",
    openings: `${openJobs} Open ${openJobs === 1 ? "Position" : "Positions"}`,
    bio: company.description || "No company description available.",
    size: "Company profile",
    slug: company.slug,
    logo_path: company.logo_path,
  };
}

onMounted(() => {
  loadCompanies();
});
</script>

<template>
  <section id="companies" class="min-h-screen bg-slate-50 pb-16 text-slate-800">
    <DirectorySearch
      v-model:search="filters.search"
      v-model:industry="filters.industry"
      @search="searchCompanies"
    />

    <div class="mx-auto mt-10 max-w-7xl space-y-10 px-4 sm:px-6 lg:px-8">
      <TopEmployers :companies="companyStore.companies" />

      <section class="space-y-6">
        <div
          class="flex flex-col gap-4 border-b border-slate-200 pb-5 sm:flex-row sm:items-end sm:justify-between"
        >
          <div>
            <h2 class="text-2xl font-bold text-slate-900">Explore companies</h2>

            <p class="mt-1 text-sm text-slate-500">
              Discover employers and their current opportunities.
            </p>

            <p class="mt-2 text-sm font-medium text-slate-700">
              {{ companyStore.pagination.total }} companies found
            </p>
          </div>

          <form
            class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row"
            @submit.prevent="searchCompanies"
          >
            <input
              v-model="filters.search"
              type="search"
              placeholder="Search company"
              aria-label="Search companies"
              class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
            />

            <input
              v-model="filters.industry"
              type="text"
              placeholder="Industry"
              aria-label="Filter by industry"
              class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
            />

            <button
              type="submit"
              :disabled="companyStore.loading"
              class="rounded-lg bg-blue-700 px-5 py-2 text-sm font-semibold text-white hover:bg-blue-800 disabled:cursor-not-allowed disabled:opacity-60"
            >
              Search
            </button>
          </form>
        </div>

        <label
          class="flex w-fit cursor-pointer items-center gap-2 text-sm text-slate-600"
        >
          <input
            v-model="filters.active_hiring"
            type="checkbox"
            class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500"
            @change="toggleActiveHiring"
          />
          Active hiring only
        </label>

        <div
          v-if="companyStore.loading"
          class="rounded-xl bg-white p-10 text-center text-slate-500"
          role="status"
        >
          Loading companies...
        </div>

        <div
          v-else-if="companyStore.error"
          class="rounded-xl border border-red-200 bg-red-50 p-5 text-sm text-red-700"
          role="alert"
        >
          <p>{{ companyStore.error }}</p>

          <button
            type="button"
            class="mt-3 font-semibold underline"
            @click="loadCompanies(companyStore.pagination.current_page)"
          >
            Try again
          </button>
        </div>

        <div
          v-else-if="companyStore.companies.length === 0"
          class="rounded-xl border border-slate-200 bg-white p-10 text-center"
        >
          <h3 class="font-semibold text-slate-900">No companies found</h3>

          <p class="mt-2 text-sm text-slate-500">
            Try changing your search or filters.
          </p>

          <button
            type="button"
            class="mt-4 text-sm font-semibold text-blue-700 hover:underline"
            @click="clearFilters"
          >
            Clear filters
          </button>
        </div>

        <div
          v-else
          class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3"
        >
          <CompanyGridCard
            v-for="company in companyStore.companies"
            :key="company.id"
            :company="formatCompany(company)"
          />
        </div>

        <div
          v-if="
            !companyStore.loading &&
            !companyStore.error &&
            companyStore.pagination.last_page > 1
          "
          class="flex flex-wrap items-center justify-center gap-3 pt-4"
        >
          <button
            type="button"
            :disabled="companyStore.pagination.current_page <= 1"
            class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm disabled:cursor-not-allowed disabled:opacity-40"
            @click="changePage(companyStore.pagination.current_page - 1)"
          >
            Previous
          </button>

          <span class="text-sm text-slate-600">
            Page {{ companyStore.pagination.current_page }} of
            {{ companyStore.pagination.last_page }}
          </span>

          <button
            type="button"
            :disabled="
              companyStore.pagination.current_page >=
              companyStore.pagination.last_page
            "
            class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm disabled:cursor-not-allowed disabled:opacity-40"
            @click="changePage(companyStore.pagination.current_page + 1)"
          >
            Next
          </button>
        </div>
      </section>

      <RecruiterBanner />
    </div>
  </section>
</template>
