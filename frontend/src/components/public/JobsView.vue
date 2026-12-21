<script setup>
import { computed, onMounted } from "vue";
import { useJobStore } from "../../stores/jobStore";

import JobSearchBar from "../jobs/JobSearchBar.vue";
import SidebarFilters from "../jobs/SidebarFilters.vue";
import ActiveFilters from "../jobs/ActiveFilters.vue";
import JobListCard from "../jobs/JobListCard.vue";
import JobPagination from "../jobs/JobPagination.vue";

const jobStore = useJobStore();

function formatSalary(amount, currency = "USD") {
  if (amount === null || amount === undefined || amount === "") {
    return "";
  }

  const number = Number(amount);

  if (!Number.isFinite(number)) {
    return "";
  }

  try {
    return new Intl.NumberFormat("en-US", {
      style: "currency",
      currency: currency || "USD",
      maximumFractionDigits: 0,
    }).format(number);
  } catch {
    return `${number.toLocaleString()} ${currency}`;
  }
}

function formatPostedTime(value) {
  if (!value) return "Recently published";

  const date = new Date(value);

  if (Number.isNaN(date.getTime())) {
    return "Recently published";
  }

  const days = Math.max(
    0,
    Math.floor((Date.now() - date.getTime()) / 86400000),
  );

  if (days === 0) return "Today";
  if (days === 1) return "1 day ago";
  if (days < 30) return `${days} days ago`;

  const months = Math.floor(days / 30);

  if (months === 1) return "1 month ago";
  if (months < 12) return `${months} months ago`;

  const years = Math.floor(days / 365);
  return years === 1 ? "1 year ago" : `${years} years ago`;
}

const jobsList = computed(() =>
  jobStore.jobs.map((job) => {
    const company = job.company_name || "Company";
    const salaryMin = formatSalary(job.salary_min, job.salary_currency);
    const salaryMax = formatSalary(job.salary_max, job.salary_currency);

    let salary = "Salary not specified";

    if (salaryMin && salaryMax) {
      salary = `${salaryMin} - ${salaryMax}`;
    } else if (salaryMin) {
      salary = `From ${salaryMin}`;
    } else if (salaryMax) {
      salary = `Up to ${salaryMax}`;
    }

    const tags = [
      job.category?.name,
      job.employment_type,
      job.workplace_type,
    ].filter(Boolean);

    return {
      ...job,
      company,
      initials: company
        .split(/\s+/)
        .filter(Boolean)
        .slice(0, 2)
        .map((word) => word[0])
        .join("")
        .toUpperCase(),
      initialsBg: "bg-blue-950 text-blue-300",
      postedTime: formatPostedTime(job.published_at),
      salary,
      equity: "",
      description: job.description || "No description provided.",
      location: job.location || "Location not specified",
      tags,
    };
  }),
);

onMounted(() => {
  jobStore.fetchCategories();
  jobStore.fetchJobs({ page: 1 });
});
</script>

<template>
  <section id="jobs">
    <div class="bg-slate-50 min-h-screen text-slate-800 pb-16">
      <!-- Top Search Header Module Layout Block -->
      <JobSearchBar />

      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
          <!-- Left Filter Rail Panel Column (3 Cols wide) -->
          <aside class="lg:col-span-3 space-y-6">
            <SidebarFilters />
          </aside>

          <!-- Right Listings Results Flow Panel Column (9 Cols wide) -->
          <main class="lg:col-span-9 space-y-4">
            <!-- Meta Header Control Row -->
            <div
              class="bg-white border border-slate-200 rounded-xl p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4"
            >
              <div>
                <h2 class="text-lg font-bold text-slate-900">
                  {{ jobStore.pagination.total }}
                  {{ jobStore.pagination.total === 1 ? "job" : "jobs" }} found
                </h2>
                <ActiveFilters />
              </div>

              <div class="flex items-center space-x-3 self-end sm:self-auto">
                <label class="text-xs font-medium text-slate-500 shrink-0"
                  >Sort By</label
                >
                <select
                  class="bg-slate-50 border border-slate-200 text-xs font-medium rounded-lg px-3 py-2 text-slate-700 focus:outline-none focus:ring-1 focus:ring-blue-500"
                >
                  <option>Most Relevant</option>
                  <option>Most Recent</option>
                </select>
              </div>
            </div>

            <!-- Feed Iteration Output Layout Array List -->
            <!-- Loading state -->
            <div
              v-if="jobStore.loading"
              class="bg-white border border-slate-200 rounded-xl p-8 text-center text-sm text-slate-500"
            >
              Loading jobs...
            </div>

            <!-- Error state -->
            <div
              v-else-if="jobStore.error"
              class="bg-white border border-red-200 rounded-xl p-8 text-center"
            >
              <p class="text-sm text-red-600">
                {{ jobStore.error }}
              </p>

              <button
                type="button"
                @click="jobStore.fetchJobs()"
                class="mt-4 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg"
              >
                Try Again
              </button>
            </div>

            <!-- Empty state -->
            <div
              v-else-if="jobsList.length === 0"
              class="bg-white border border-slate-200 rounded-xl p-8 text-center"
            >
              <h3 class="text-base font-bold text-slate-900">
                No jobs available yet
              </h3>

              <p class="text-sm text-slate-500 mt-2">
                There are no published jobs matching your search. Please check
                back later.
              </p>
            </div>

            <!-- Actual jobs from PostgreSQL -->
            <div v-else class="space-y-4">
              <JobListCard v-for="job in jobsList" :key="job.id" :job="job" />
            </div>

            <!-- Component Grid Pagination Footer Controller Element -->
            <JobPagination />

            <!-- Bottom Inline Saved Search CTA Component Banner -->
            <div
              class="bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-100 rounded-xl p-6 flex flex-col md:flex-row justify-between items-center gap-6"
            >
              <div class="flex items-start space-x-4">
                <div
                  class="p-3 bg-white border border-blue-200 text-blue-600 rounded-xl shadow-sm shrink-0"
                >
                  <svg
                    class="w-6 h-6"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                  >
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.381-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"
                    />
                  </svg>
                </div>
                <div>
                  <h4 class="font-bold text-slate-900 text-sm">
                    Never miss your ideal position
                  </h4>
                  <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">
                    Save searches and receive instant job alerts tailored to
                    your preferences. Sign in or Create an account for free.
                  </p>
                </div>
              </div>
              <div class="flex items-center space-x-3 shrink-0">
                <RouterLink
                  to="/login"
                  class="text-xs font-semibold text-slate-600 hover:text-slate-900 px-4 py-2.5"
                >
                  Sign In
                </RouterLink>
                <RouterLink
                  to="/register"
                  class="bg-blue-600 hover:bg-blue-700 text-white font-medium text-xs px-5 py-2.5 rounded-lg shadow-sm transition-colors"
                >
                  Create Free Account
                </RouterLink>
              </div>
            </div>
          </main>
        </div>
      </div>
    </div>
  </section>
</template>
