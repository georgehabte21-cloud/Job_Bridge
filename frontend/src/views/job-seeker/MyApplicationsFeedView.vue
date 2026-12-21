<script setup>
import { ref, computed, onMounted } from "vue";
import api from "@/api/axios";

import MetricsSummaryCards from "@/components/seeker/application/MetricsSummaryCards.vue";
import ApplicationsTableControls from "@/components/seeker/application/ApplicationsTableControls.vue";
import MasterApplicationsTable from "@/components/seeker/application/MasterApplicationsTable.vue";
// import AIPreparationAssistant from "@/components/seeker/application/AIPreparationAssistant.vue";

const applications = ref([]);
const loading = ref(false);
const error = ref("");
const search = ref("");
const selectedStatus = ref("all");

const pagination = ref({
  current_page: 1,
  last_page: 1,
  total: 0,
  per_page: 15,
});

const filteredApplications = computed(() => {
  let results = applications.value;

  if (selectedStatus.value !== "all") {
    results = results.filter(
      (application) => application.status === selectedStatus.value,
    );
  }

  const keyword = search.value.trim().toLowerCase();

  if (keyword) {
    results = results.filter((application) => {
      const title = application.job?.title || "";
      const company = application.job?.company?.name || "";
      const location = application.job?.location || "";

      return [title, company, location].some((value) =>
        value.toLowerCase().includes(keyword),
      );
    });
  }

  return results;
});

const metrics = computed(() => ({
  total: pagination.value.total,
  pending: applications.value.filter((item) => item.status === "pending")
    .length,
  reviewing: applications.value.filter((item) => item.status === "reviewing")
    .length,
  shortlisted: applications.value.filter(
    (item) => item.status === "shortlisted",
  ).length,
  rejected: applications.value.filter((item) => item.status === "rejected")
    .length,
}));

async function fetchApplications(page = 1) {
  loading.value = true;
  error.value = "";

  try {
    const response = await api.get("/my-applications", {
      params: { page },
    });

    const result = response.data;

    applications.value = result.data || [];

    pagination.value = {
      current_page: result.meta?.current_page || 1,
      last_page: result.meta?.last_page || 1,
      total: result.meta?.total || applications.value.length,
      per_page: result.meta?.per_page || 15,
    };
  } catch (err) {
    console.error("Failed to load applications:", err);

    error.value =
      err.response?.data?.message ||
      "Unable to load your applications. Please try again.";
  } finally {
    loading.value = false;
  }
}

function changePage(page) {
  if (
    page < 1 ||
    page > pagination.value.last_page ||
    page === pagination.value.current_page
  ) {
    return;
  }

  fetchApplications(page);
}

function exportCsv() {
  if (!applications.value.length) return;

  const headers = [
    "Job Title",
    "Company",
    "Location",
    "Employment Type",
    "Status",
    "Applied Date",
  ];

  const rows = applications.value.map((item) => [
    item.job?.title || "",
    item.job?.company?.name || "",
    item.job?.location || "",
    item.job?.employment_type || "",
    item.status || "",
    item.applied_at || "",
  ]);

  const escapeCsv = (value) => `"${String(value).replace(/"/g, '""')}"`;

  const csv = [
    headers.map(escapeCsv).join(","),
    ...rows.map((row) => row.map(escapeCsv).join(",")),
  ].join("\n");

  const blob = new Blob(["\uFEFF" + csv], {
    type: "text/csv;charset=utf-8;",
  });

  const url = URL.createObjectURL(blob);
  const link = document.createElement("a");

  link.href = url;
  link.download = "my-applications.csv";
  link.click();

  URL.revokeObjectURL(url);
}

onMounted(() => {
  fetchApplications();
});
</script>

<template>
  <div
    class="bg-[#f8fafc] min-h-screen text-slate-800 p-6 space-y-6 max-w-[1600px] w-full mx-auto"
  >
    <!-- Page heading -->
    <div
      class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4"
    >
      <div class="space-y-0.5">
        <div
          class="flex items-center space-x-2 text-[10px] font-bold text-slate-400 uppercase tracking-widest"
        >
          <span>Dashboard</span>
          <span>&gt;</span>
          <span class="text-slate-500 font-medium">My Applications</span>
        </div>

        <h1 class="text-2xl font-black text-slate-900 tracking-tight mt-1">
          My Applications
        </h1>

        <p class="text-xs text-slate-500">
          Track your job applications and monitor their latest recruitment
          status.
        </p>
      </div>

      <div
        class="flex items-center gap-2 self-end sm:self-auto shrink-0 text-xs font-bold"
      >
        <button
          @click="exportCsv"
          :disabled="!applications.length"
          class="border border-slate-200 bg-white hover:bg-slate-50 disabled:opacity-50 text-slate-700 px-4 py-2.5 rounded-lg transition-colors flex items-center space-x-1.5 shadow-sm"
        >
          <span>Export CSV</span>
        </button>
      </div>
    </div>

    <!-- Error message -->
    <div
      v-if="error"
      class="bg-red-50 border border-red-200 text-red-700 rounded-lg p-4 text-sm flex items-center justify-between"
    >
      <span>{{ error }}</span>
      <button
        @click="fetchApplications(pagination.current_page)"
        class="font-bold underline"
      >
        Retry
      </button>
    </div>

    <!-- Metrics -->
    <MetricsSummaryCards :metrics="metrics" />

    <!-- Applications -->
    <div
      class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm"
    >
      <ApplicationsTableControls
        :applications="applications"
        :search="search"
        :selected-status="selectedStatus"
        @update:search="search = $event"
        @update:selected-status="selectedStatus = $event"
      />

      <div v-if="loading" class="p-10 text-center text-sm text-slate-500">
        Loading your applications...
      </div>

      <MasterApplicationsTable
        v-else
        :applications="filteredApplications"
        :pagination="pagination"
        @change-page="changePage"
      />
    </div>
    <!-- 
    <AIPreparationAssistant /> -->
  </div>
</template>
