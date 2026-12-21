<script setup>
import { ref, onMounted } from "vue";
import api from "@/api/axios";

import AnalyticsOverview from "@/components/recruiter/AnalyticsOverview.vue";
import ActiveJobsTable from "@/components/recruiter/ActiveJobsTable.vue";
import RecentApplicantsList from "@/components/recruiter/RecentApplicantsList.vue";
import HiringActivityFeed from "@/components/recruiter/HiringActivityFeed.vue";
import DashboardCharts from "@/components/recruiter/DashboardCharts.vue";

const dashboard = ref(null);
const loading = ref(true);
const error = ref("");
const selectedPeriod = ref(7);

const fetchDashboard = async () => {
  loading.value = true;
  error.value = "";

  try {
    const response = await api.get("/recruiter/dashboard/analytics", {
      params: { days: selectedPeriod.value },
    });

    dashboard.value = response.data.data;
  } catch (err) {
    error.value =
      err.response?.data?.message || "Unable to load recruiter dashboard data.";
  } finally {
    loading.value = false;
  }
};

const changePeriod = async (days) => {
  selectedPeriod.value = days;
  await fetchDashboard();
};

onMounted(fetchDashboard);
</script>

<template>
  <div class="min-h-screen bg-slate-100 font-sans text-slate-800 flex">
    <div class="flex-1 min-w-0 flex flex-col">
      <main class="flex-1 overflow-y-auto p-8 space-y-6">
        <div
          class="bg-white border border-slate-200 rounded-xl p-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 shadow-sm"
        >
          <div>
            <h1 class="text-xl font-black text-slate-900 tracking-tight">
              Welcome back, {{ dashboard?.recruiter?.name || "Recruiter" }}
            </h1>

            <p class="text-xs text-slate-500 mt-1">
              Your real-time hiring overview
              <span v-if="dashboard?.companies?.length">
                for {{ dashboard.companies.join(", ") }}
              </span>
            </p>
          </div>

          <button
            @click="fetchDashboard"
            :disabled="loading"
            class="bg-blue-50 text-blue-700 hover:bg-blue-100 text-xs font-bold px-4 py-2.5 rounded-lg disabled:opacity-50"
          >
            {{ loading ? "Refreshing..." : "Refresh Dashboard" }}
          </button>
        </div>

        <div
          v-if="error"
          class="bg-red-50 border border-red-200 text-red-700 rounded-lg p-4 text-sm"
        >
          {{ error }}
          <button @click="fetchDashboard" class="font-bold underline ml-2">
            Retry
          </button>
        </div>

        <div
          v-if="loading && !dashboard"
          class="bg-white rounded-xl p-10 text-center text-slate-500"
        >
          Loading your dashboard...
        </div>

        <template v-else-if="dashboard">
          <AnalyticsOverview :statistics="dashboard.statistics" />

          <DashboardCharts
            :activity="dashboard.application_activity"
            :funnel="dashboard.hiring_funnel"
            :period="selectedPeriod"
            @change-period="changePeriod"
          />

          <ActiveJobsTable :jobs="dashboard.recent_jobs" />

          <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <RecentApplicantsList
              :applicants="dashboard.recent_applicants"
              class="lg:col-span-7"
            />

            <HiringActivityFeed
              :applicants="dashboard.recent_applicants"
              class="lg:col-span-5"
            />
          </div>
        </template>

        <div
          v-else-if="!loading && !error"
          class="bg-white rounded-xl p-8 text-center text-slate-500"
        >
          No dashboard information is available.
        </div>
      </main>
    </div>
  </div>
</template>
