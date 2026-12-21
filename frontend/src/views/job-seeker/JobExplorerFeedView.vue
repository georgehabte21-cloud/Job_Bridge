
<script setup>
import { computed, onMounted } from "vue";
import { useJobStore } from "@/stores/jobStore";

import SearchHeaderPanel from "@/components/seeker/jobs/SearchHeaderPanel.vue";
import SearchSubHeaderBar from "@/components/seeker/jobs/SearchSubHeaderBar.vue";
import SearchFilterSidebar from "@/components/seeker/jobs/SearchFilterSidebar.vue";
import JobListingItemCard from "@/components/seeker/jobs/JobListingItemCard.vue";
import SavedSearchBannerCTA from "@/components/seeker/jobs/SavedSearchBannerCTA.vue";

const jobStore = useJobStore();

const jobsList = computed(() =>
  jobStore.jobs.map((job) => {
    const company = job.company_name || "Company";
    const salaryMin = job.salary_min;
    const salaryMax = job.salary_max;
    const currency = job.salary_currency || "ETB";

    let salary = "Salary not specified";

    if (salaryMin && salaryMax) {
      salary = `${Number(salaryMin).toLocaleString()} - ${Number(salaryMax).toLocaleString()} ${currency}`;
    } else if (salaryMin) {
      salary = `From ${Number(salaryMin).toLocaleString()} ${currency}`;
    } else if (salaryMax) {
      salary = `Up to ${Number(salaryMax).toLocaleString()} ${currency}`;
    }

    const postedTime = job.published_at
      ? new Date(job.published_at).toLocaleDateString()
      : "Recently published";

    return {
      id: job.id,
      slug: job.slug,
      initial: company.substring(0, 2).toUpperCase(),
      title: job.title,
      company,
      location: job.location || "Location not specified",
      postedTime,
      salary,
      description: job.description || "No description provided.",
      tags: [
        job.category?.name,
        job.employment_type,
        job.workplace_type,
      ].filter(Boolean),
    };
  }),
);

const pagination = computed(() => jobStore.pagination);

async function loadJobs() {
  await jobStore.fetchJobs();
}

async function changePage(page) {
  await jobStore.goToPage(page);
  window.scrollTo({ top: 0, behavior: "smooth" });
}

onMounted(async () => {
  await Promise.allSettled([
    jobStore.fetchCategories(),
    loadJobs(),
  ]);
});
</script>

<template>
  <div class="bg-[#f8fafc] min-h-screen text-slate-800 p-4 md:p-6 space-y-6 max-w-[1600px] mx-auto">

    <SearchHeaderPanel />

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

      <aside class="lg:col-span-3">
        <SearchFilterSidebar />
      </aside>

      <main class="lg:col-span-9 space-y-4">

        <SearchSubHeaderBar />

        <!-- Loading -->
        <div
          v-if="jobStore.loading"
          class="bg-white border rounded-xl p-10 text-center"
        >
          <div class="animate-spin w-8 h-8 border-4 border-blue-600 border-t-transparent rounded-full mx-auto mb-3"></div>
          <p class="text-sm text-slate-500">Loading available jobs...</p>
        </div>

        <!-- Error -->
        <div
          v-else-if="jobStore.error"
          class="bg-red-50 border border-red-200 rounded-xl p-5"
        >
          <p class="text-sm font-semibold text-red-700">
            {{ jobStore.error }}
          </p>

          <button
            @click="loadJobs"
            class="mt-3 bg-red-600 text-white px-4 py-2 rounded-lg text-sm"
          >
            Try Again
          </button>
        </div>

        <!-- Empty -->
        <div
          v-else-if="jobsList.length === 0"
          class="bg-white border border-slate-200 rounded-xl p-10 text-center"
        >
          <h3 class="text-lg font-bold text-slate-800">
            No jobs found
          </h3>
          <p class="text-sm text-slate-500 mt-2">
            Try changing your search or filters.
          </p>

          <button
            @click="jobStore.resetFilters()"
            class="mt-4 text-blue-600 font-semibold text-sm"
          >
            Clear Filters
          </button>
        </div>

        <!-- Real backend jobs -->
        <div v-else class="space-y-4">
          <JobListingItemCard
            v-for="job in jobsList"
            :key="job.id"
            :job="job"
          />
        </div>

        <!-- Real Laravel pagination -->
        <div
          v-if="!jobStore.loading && pagination.total > 0"
          class="bg-white border border-slate-200 rounded-xl p-4 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs font-bold shadow-sm"
        >
          <span class="text-slate-500">
            Showing {{ pagination.from ?? 0 }}-{{ pagination.to ?? 0 }}
            of {{ pagination.total }} jobs
          </span>

          <div class="flex items-center gap-2">
            <button
              @click="changePage(pagination.current_page - 1)"
              :disabled="pagination.current_page <= 1"
              class="px-3 py-2 rounded-lg border disabled:opacity-40"
            >
              Previous
            </button>

            <span class="text-slate-700">
              Page {{ pagination.current_page }} of {{ pagination.last_page }}
            </span>

            <button
              @click="changePage(pagination.current_page + 1)"
              :disabled="pagination.current_page >= pagination.last_page"
              class="px-3 py-2 rounded-lg border disabled:opacity-40"
            >
              Next
            </button>
          </div>
        </div>

        <SavedSearchBannerCTA />

      </main>
    </div>
  </div>
</template>
