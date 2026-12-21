<script setup>
import { computed, onMounted, ref, watch } from "vue";
import { usePermissionStore } from "@/stores/permission";
import api from "@/api/axios";

import MetricScorecards from "@/components/admin/moderation/MetricScorecards.vue";
import QueueControls from "@/components/admin/moderation/QueueControls.vue";
import VerificationQueueTable from "@/components/admin/moderation/VerificationQueueTable.vue";
import EntityAuditSidebar from "@/components/admin/moderation/EntityAuditSidebar.vue";

const permissionStore = usePermissionStore();

const mode = ref("companies");
const status = ref("all");
const search = ref("");

const companies = ref([]);
const jobs = ref([]);

const selectedRecord = ref(null);
const sidebarOpen = ref(false);

const loading = ref(false);
const error = ref("");
const actionLoadingId = ref(null);

const canApproveCompanies = computed(() =>
  permissionStore.hasPermission("companies.approve"),
);

const canModerateJobs = computed(() =>
  permissionStore.hasPermission("jobs-moderate"),
);

const records = computed(() =>
  mode.value === "companies" ? companies.value : jobs.value,
);

const jobCounts = computed(() => ({
  draft: jobs.value.filter((job) => job.status === "draft").length,
  published: jobs.value.filter((job) => job.status === "published").length,
  closed: jobs.value.filter((job) => job.status === "closed").length,
}));

const companyCount = computed(() => companies.value.length);

function normalizeList(response) {
  const payload = response?.data;

  if (Array.isArray(payload)) return payload;
  if (Array.isArray(payload?.data)) return payload.data;

  return [];
}

async function loadCompanies() {
  if (!canApproveCompanies.value) {
    companies.value = [];
    return;
  }

  const response = await api.get("/admin/company-applications/pending");
  companies.value = normalizeList(response);
}

async function loadJobs() {
  if (!canModerateJobs.value) {
    jobs.value = [];
    return;
  }

  const params = {};

  if (status.value !== "all") {
    params.status = status.value;
  }

  if (search.value.trim()) {
    params.search = search.value.trim();
  }

  params.per_page = 100;

  const response = await api.get("/admin/job-listings", { params });
  jobs.value = normalizeList(response);
}

async function refreshData() {
  loading.value = true;
  error.value = "";

  try {
    if (mode.value === "companies") {
      await loadCompanies();
    } else {
      await loadJobs();
    }

    if (
      selectedRecord.value &&
      !records.value.some((item) => item.id === selectedRecord.value.id)
    ) {
      closeSidebar();
    }
  } catch (err) {
    error.value =
      err.response?.data?.message ||
      "Unable to load moderation records. Please try again.";

    console.error("Moderation loading error:", err);
  } finally {
    loading.value = false;
  }
}

function changeMode(value) {
  mode.value = value;
  status.value = "all";
  search.value = "";
  closeSidebar();
  refreshData();
}

function openDetails(record) {
  selectedRecord.value = record;
  sidebarOpen.value = true;
}

function closeSidebar() {
  sidebarOpen.value = false;
  selectedRecord.value = null;
}

async function approveCompany(company) {
  if (!canApproveCompanies.value) return;

  actionLoadingId.value = company.id;
  error.value = "";

  try {
    await api.post(`/admin/company-applications/${company.id}/approve`);

    closeSidebar();
    await refreshData();
  } catch (err) {
    error.value =
      err.response?.data?.message || "Unable to approve this company.";
  } finally {
    actionLoadingId.value = null;
  }
}

async function rejectCompany(company, reason) {
  if (!canApproveCompanies.value) return;

  actionLoadingId.value = company.id;
  error.value = "";

  try {
    await api.post(`/admin/company-applications/${company.id}/reject`, {
      rejection_reason: reason,
    });

    closeSidebar();
    await refreshData();
  } catch (err) {
    error.value =
      err.response?.data?.message || "Unable to reject this company.";
  } finally {
    actionLoadingId.value = null;
  }
}

async function closeJob(job) {
  if (!canModerateJobs.value || job.status !== "published") return;

  const confirmed = window.confirm(
    `Are you sure you want to close "${job.title}"?`,
  );

  if (!confirmed) return;

  actionLoadingId.value = job.id;
  error.value = "";

  try {
    await api.post(`/admin/job-listings/${job.id}/close`);

    closeSidebar();
    await refreshData();
  } catch (err) {
    error.value = err.response?.data?.message || "Unable to close this job.";
  } finally {
    actionLoadingId.value = null;
  }
}

watch([status, search], () => {
  if (mode.value === "jobs") {
    refreshData();
  }
});

onMounted(refreshData);
</script>

<template>
  <div class="min-h-screen bg-slate-50 p-4 sm:p-6 lg:p-8">
    <div class="mx-auto max-w-7xl space-y-6">
      <!-- Header -->
      <div
        class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between"
      >
        <div>
          <p class="text-sm font-medium text-blue-700">Administration</p>
          <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">
            Content Moderation
          </h1>
          <p class="mt-1 text-sm text-slate-500">
            Review company applications and moderate job listings.
          </p>
        </div>

        <button
          type="button"
          @click="refreshData"
          :disabled="loading"
          class="inline-flex items-center justify-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-60"
        >
          <span :class="{ 'animate-spin': loading }">↻</span>
          Refresh
        </button>
      </div>

      <!-- Permission notice -->
      <div
        v-if="
          (mode === 'companies' && !canApproveCompanies) ||
          (mode === 'jobs' && !canModerateJobs)
        "
        class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800"
      >
        You do not have permission to access this moderation section.
      </div>

      <!-- Statistics -->
      <MetricScorecards :company-count="companyCount" :job-counts="jobCounts" />

      <!-- Controls -->
      <QueueControls
        :mode="mode"
        :status="status"
        :search="search"
        :loading="loading"
        @change-mode="changeMode"
        @update:status="status = $event"
        @update:search="search = $event"
        @refresh="refreshData"
      />

      <!-- Error -->
      <div
        v-if="error"
        class="flex items-start justify-between gap-3 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700"
      >
        <p>{{ error }}</p>
        <button
          type="button"
          class="font-semibold underline"
          @click="refreshData"
        >
          Try again
        </button>
      </div>

      <!-- Records -->
      <VerificationQueueTable
        :mode="mode"
        :records="records"
        :loading="loading"
        :error="error"
        :action-loading-id="actionLoadingId"
        @view="openDetails"
        @approve="approveCompany"
        @reject="openDetails"
        @close-job="closeJob"
      />
    </div>

    <!-- Sidebar: hidden until View details is selected -->
    <Transition name="drawer">
      <div v-if="sidebarOpen" class="fixed inset-0 z-50 flex justify-end">
        <button
          type="button"
          aria-label="Close details panel"
          class="absolute inset-0 bg-slate-950/40"
          @click="closeSidebar"
        />

        <EntityAuditSidebar
          class="relative z-10 h-full w-full max-w-xl overflow-y-auto bg-white shadow-2xl"
          :mode="mode"
          :record="selectedRecord"
          :loading="actionLoadingId === selectedRecord?.id"
          @close="closeSidebar"
          @approve="approveCompany"
          @reject="rejectCompany"
          @close-job="closeJob"
        />
      </div>
    </Transition>
  </div>
</template>

<style scoped>
.drawer-enter-active,
.drawer-leave-active {
  transition: opacity 0.2s ease;
}

.drawer-enter-from,
.drawer-leave-to {
  opacity: 0;
}
</style>
