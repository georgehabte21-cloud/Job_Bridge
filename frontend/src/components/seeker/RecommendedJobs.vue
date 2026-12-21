<script setup>
import { ref, onMounted } from "vue";
import api from "@/api/axios";
import { RouterLink } from "vue-router";

const jobs = ref([]);
const loading = ref(false);
const error = ref("");

const fetchJobs = async () => {
  loading.value = true;
  error.value = "";

  try {
    const response = await api.get("/job-listings");

    // Supports Laravel paginated and non-paginated responses.
    const result = response.data?.data;

    jobs.value = Array.isArray(result)
      ? result.slice(0, 3)
      : Array.isArray(result?.data)
        ? result.data.slice(0, 3)
        : [];
  } catch (err) {
    console.error("Failed to fetch available jobs:", err);
    error.value = "Unable to load available jobs. Please try again.";
  } finally {
    loading.value = false;
  }
};

const formatSalary = (job) => {
  if (!job.salary_min && !job.salary_max) {
    return "Salary not specified";
  }

  const currency = job.salary_currency || "ETB";
  const min = job.salary_min;
  const max = job.salary_max;

  if (min && max) {
    return `${currency} ${Number(min).toLocaleString()} - ${Number(max).toLocaleString()}`;
  }

  return `${currency} ${Number(min || max).toLocaleString()}`;
};

onMounted(fetchJobs);
</script>

<template>
  <div class="space-y-4">
    <div class="flex justify-between items-end">
      <div>
        <h3 class="text-xs font-black text-slate-900 uppercase tracking-wider">
          Available Jobs
        </h3>
        <p class="text-[11px] text-slate-400 mt-0.5">
          Recently published opportunities
        </p>
      </div>

      <RouterLink
        to="/seeker/jobs"
        class="text-xs font-bold text-blue-600 hover:text-blue-700"
      >
        Explore More Jobs →
      </RouterLink>
    </div>

    <div v-if="loading" class="text-sm text-slate-500 py-6 text-center">
      Loading available jobs...
    </div>

    <div
      v-else-if="error"
      class="text-sm text-red-600 bg-red-50 rounded-lg p-4"
    >
      {{ error }}
      <button @click="fetchJobs" class="ml-2 font-bold underline">Retry</button>
    </div>

    <div v-else-if="jobs.length" class="grid grid-cols-1 md:grid-cols-3 gap-4">
      <div
        v-for="job in jobs"
        :key="job.id"
        class="bg-white border border-slate-200 rounded-xl p-4 flex flex-col justify-between gap-4 shadow-sm"
      >
        <div class="space-y-3">
          <div class="flex justify-between items-start gap-2">
            <span
              class="text-[10px] font-bold text-slate-500 bg-slate-50 border border-slate-200 rounded px-2 py-1"
            >
              {{ job.company?.name || "Company" }}
            </span>

            <span
              class="text-[9px] font-bold text-emerald-600 bg-emerald-50 border border-emerald-100 px-2 py-1 rounded uppercase"
            >
              {{ job.job_type || "Job" }}
            </span>
          </div>

          <div>
            <h4 class="text-sm font-black text-slate-900 tracking-tight">
              {{ job.title }}
            </h4>

            <div class="text-[11px] text-slate-500 font-medium space-y-2 mt-2">
              <p>
                <span class="font-semibold">Location:</span>
                {{ job.location || "Not specified" }}
              </p>

              <p>
                <span class="font-semibold">Salary:</span>
                {{ formatSalary(job) }}
              </p>
            </div>
          </div>
        </div>

        <RouterLink
          :to="`/jobs/${job.slug}`"
          class="block text-center w-full bg-[#0f2942] hover:bg-slate-800 text-white text-xs font-bold py-2 rounded-lg transition-colors"
        >
          View Job Details
        </RouterLink>
      </div>
    </div>

    <div
      v-else
      class="text-center py-8 bg-slate-50 rounded-xl border border-dashed border-slate-200"
    >
      <p class="text-sm font-semibold text-slate-700">
        No published jobs available yet.
      </p>
      <p class="text-xs text-slate-500 mt-1">
        Check again later for new opportunities.
      </p>
      <RouterLink
        to="/jobs"
        class="inline-block mt-3 text-xs font-bold text-blue-600"
      >
        Browse all jobs →
      </RouterLink>
    </div>
  </div>
</template>
