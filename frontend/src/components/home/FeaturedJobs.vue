<script setup>
import { onMounted, ref } from "vue";
import { RouterLink } from "vue-router";
import { getPublicJobs } from "../../services/jobService";

const jobs = ref([]);
const loading = ref(false);
const error = ref("");

onMounted(fetchFeaturedJobs);

async function fetchFeaturedJobs() {
  loading.value = true;
  error.value = "";

  try {
    const response = await getPublicJobs({ page: 1 });
    const results = Array.isArray(response.data) ? response.data : [];

    // Show at most four real, publicly available jobs.
    jobs.value = results.slice(0, 4);
  } catch (err) {
    error.value =
      err.response?.data?.message ||
      "Unable to load featured jobs. Please try again.";
  } finally {
    loading.value = false;
  }
}

function formatSalary(job) {
  const min = job.salary_min;
  const max = job.salary_max;

  if (min == null && max == null) {
    return "Salary not specified";
  }

  const currency = job.salary_currency || "ETB";
  const formatAmount = (amount) =>
    new Intl.NumberFormat("en", {
      maximumFractionDigits: 0,
    }).format(Number(amount));

  if (min != null && max != null) {
    return `${currency} ${formatAmount(min)} - ${formatAmount(max)}`;
  }

  if (min != null) {
    return `From ${currency} ${formatAmount(min)}`;
  }

  return `Up to ${currency} ${formatAmount(max)}`;
}

function formatLabel(value) {
  if (!value) return "";
  return value
    .replaceAll("_", " ")
    .replace(/\b\w/g, (letter) => letter.toUpperCase());
}
</script>

<template>
  <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="flex justify-between items-end mb-8 gap-4">
      <div>
        <span
          class="text-xs font-bold text-slate-400 uppercase tracking-widest"
        >
          Vetted Openings
        </span>

        <h2 class="text-3xl font-bold text-slate-900 mt-1">
          Featured Opportunities
        </h2>

        <p class="text-sm text-slate-500 mt-2">
          Explore the latest published opportunities from approved companies.
        </p>
      </div>

      <RouterLink
        to="/jobs"
        class="shrink-0 text-sm font-semibold text-blue-600 hover:text-blue-700"
      >
        View All Jobs →
      </RouterLink>
    </div>

    <div
      v-if="loading"
      class="grid grid-cols-1 md:grid-cols-2 gap-6"
      aria-live="polite"
    >
      <div
        v-for="item in 4"
        :key="item"
        class="bg-white p-6 rounded-xl border border-slate-200 animate-pulse"
      >
        <div class="h-4 w-32 bg-slate-200 rounded mb-5"></div>
        <div class="h-6 w-3/4 bg-slate-200 rounded mb-4"></div>
        <div class="h-4 w-1/2 bg-slate-100 rounded"></div>
      </div>
    </div>

    <div
      v-else-if="error"
      class="bg-white border border-red-200 rounded-xl p-6 text-center"
      role="alert"
    >
      <p class="text-sm text-red-600">{{ error }}</p>
      <button
        type="button"
        @click="fetchFeaturedJobs"
        class="mt-3 text-sm font-semibold text-blue-600 hover:text-blue-700"
      >
        Try again
      </button>
    </div>

    <div
      v-else-if="jobs.length === 0"
      class="bg-white border border-slate-200 rounded-xl p-8 text-center"
    >
      <h3 class="font-semibold text-slate-800">No featured jobs yet</h3>
      <p class="text-sm text-slate-500 mt-2">
        New opportunities will appear here when companies publish them.
      </p>
      <RouterLink
        to="/jobs"
        class="inline-block mt-4 text-sm font-semibold text-blue-600 hover:text-blue-700"
      >
        Browse jobs
      </RouterLink>
    </div>

    <div v-else class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <article
        v-for="job in jobs"
        :key="job.id"
        class="bg-white p-6 rounded-xl border border-slate-200 hover:shadow-md transition-shadow flex flex-col justify-between"
      >
        <div>
          <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <span
              class="text-xs font-medium text-slate-500 bg-slate-100 px-2.5 py-1 rounded"
            >
              {{ job.company_name || "Company" }}
            </span>

            <span class="text-sm font-bold text-slate-900">
              {{ formatSalary(job) }}
            </span>
          </div>

          <h3 class="text-xl font-bold text-slate-900 mb-3">
            {{ job.title }}
          </h3>

          <div class="flex flex-wrap gap-2 text-xs text-slate-500 mb-6">
            <span
              v-if="job.employment_type"
              class="border border-slate-200 px-2 py-1 rounded"
            >
              {{ formatLabel(job.employment_type) }}
            </span>

            <span
              v-if="job.workplace_type"
              class="border border-slate-200 px-2 py-1 rounded"
            >
              {{ formatLabel(job.workplace_type) }}
            </span>

            <span
              v-if="job.location"
              class="border border-slate-200 px-2 py-1 rounded"
            >
              {{ job.location }}
            </span>

            <span
              v-if="job.category?.name"
              class="border border-teal-100 bg-teal-50 text-teal-700 px-2 py-1 rounded"
            >
              {{ job.category.name }}
            </span>
          </div>
        </div>

        <RouterLink
          :to="{ name: 'JobDetail', params: { slug: job.slug } }"
          class="inline-flex items-center gap-2 text-sm font-semibold text-blue-600 hover:text-blue-700"
        >
          View Details
          <span aria-hidden="true">→</span>
        </RouterLink>
      </article>
    </div>
  </section>
</template>
