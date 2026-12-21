<script setup>
import { computed, watch } from "vue";
import { useRoute, RouterLink } from "vue-router";
import { useJobStore } from "../../stores/jobStore";

import JobHeader from "../../components/jobs/details/JobHeader.vue";
import CoreMetaGrid from "../../components/jobs/details/CoreMetaGrid.vue";
import JobDescription from "../../components/jobs/details/JobDescription.vue";
import JobOverviewCard from "../../components/jobs/details/JobOverviewCard.vue";

const route = useRoute();
const jobStore = useJobStore();

const job = computed(() => jobStore.selectedJob);
const loading = computed(() => jobStore.detailLoading);
const error = computed(() => jobStore.detailError);

watch(
  () => route.params.slug,
  (slug) => {
    if (typeof slug === "string" && slug.length > 0) {
      jobStore.fetchJobBySlug(slug);
    }
  },
  { immediate: true },
);

const formattedSalary = computed(() => {
  if (!job.value) return "Not specified";

  const { salary_min, salary_max, salary_currency } = job.value;
  const currency = salary_currency || "ETB";

  const formatAmount = (amount) =>
    Number(amount).toLocaleString("en-US", {
      maximumFractionDigits: 2,
    });

  if (salary_min != null && salary_max != null) {
    return `${currency} ${formatAmount(salary_min)} – ${formatAmount(salary_max)}`;
  }

  if (salary_min != null) {
    return `From ${currency} ${formatAmount(salary_min)}`;
  }

  if (salary_max != null) {
    return `Up to ${currency} ${formatAmount(salary_max)}`;
  }

  return "Not specified";
});
</script>

<template>
  <div class="min-h-screen bg-slate-50 pb-20 text-slate-800">
    <div class="mx-auto max-w-7xl px-4 pt-8 sm:px-6 lg:px-8">
      <nav
        class="mb-6 flex flex-wrap items-center justify-between gap-3 text-xs font-medium text-slate-500"
      >
        <div class="flex items-center gap-2">
          <RouterLink to="/home" class="hover:text-blue-600"> Home </RouterLink>
          <span>/</span>
          <RouterLink to="/jobs" class="hover:text-blue-600">
            Find Jobs
          </RouterLink>
          <template v-if="job">
            <span>/</span>
            <span class="text-slate-900">{{ job.title }}</span>
          </template>
        </div>

        <RouterLink to="/jobs" class="hover:text-slate-900">
          ← Back to Search Results
        </RouterLink>
      </nav>

      <div
        v-if="loading"
        class="rounded-xl border border-slate-200 bg-white p-10 text-center"
        role="status"
      >
        <p class="font-semibold text-slate-700">Loading job details...</p>
        <p class="mt-2 text-sm text-slate-500">
          Please wait while we retrieve the latest information.
        </p>
      </div>

      <div
        v-else-if="error || !job"
        class="rounded-xl border border-slate-200 bg-white p-10 text-center"
        role="alert"
      >
        <h1 class="text-xl font-bold text-slate-900">
          Job details unavailable
        </h1>
        <p class="mt-3 text-sm text-slate-600">
          {{ error || "We couldn't find this job." }}
        </p>
        <RouterLink
          to="/jobs"
          class="mt-6 inline-flex rounded-lg bg-[#0B2545] px-5 py-3 text-sm font-semibold text-white hover:bg-slate-800"
        >
          Browse Available Jobs
        </RouterLink>
      </div>

      <div v-else class="grid grid-cols-1 items-start gap-8 lg:grid-cols-12">
        <main class="space-y-8 lg:col-span-8">
          <JobHeader :job="job" :formatted-salary="formattedSalary" />

          <CoreMetaGrid :job="job" />

          <JobDescription :job="job" />

          <div
            class="flex flex-col items-start justify-between gap-4 rounded-xl bg-[#0B2545] p-8 text-white sm:flex-row sm:items-center"
          >
            <div>
              <h2 class="text-xl font-bold tracking-tight">
                Ready to take the next step?
              </h2>
              <p class="mt-2 text-sm text-slate-300">
                Review the requirements before applying for this position.
              </p>
            </div>

            <p class="shrink-0 text-xs text-slate-300">
              Application functionality is coming soon.
            </p>
          </div>
        </main>

        <aside class="space-y-6 lg:sticky lg:top-20 lg:col-span-4">
          <JobOverviewCard :job="job" :formatted-salary="formattedSalary" />
        </aside>
      </div>
    </div>
  </div>
</template>
