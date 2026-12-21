<script setup>
import { computed, onMounted, ref } from "vue";
import { useAuthStore } from "@/stores/auth";
import { useRecruiterJobStore } from "@/stores/recruiterJobStore";
import { useRouter } from "vue-router";

const router = useRouter();

function viewApplicants(job) {
  console.log("Selected job:", job);

  if (!job?.id) {
    console.error("The selected job has no ID:", job);
    actionError.value = "Unable to open applicants: job ID is missing.";
    return;
  }

  const targetUrl = `/recruiter/jobs/${job.id}/applicants`;

  console.log("Navigating to:", targetUrl);

  router.push(targetUrl);
}
import LifecycleSummary from "@/components/recruiter/jobs/LifecycleSummary.vue";
import ManagementSearchFilters from "@/components/recruiter/jobs/ManagementSearchFilters.vue";
import JobManagementTable from "@/components/recruiter/jobs/JobManagementTable.vue";
import JobFormModal from "@/components/recruiter/jobs/JobFormModal.vue";

const authStore = useAuthStore();
const store = useRecruiterJobStore();

const showJobModal = ref(false);
const selectedJob = ref(null);
const actionError = ref("");

const companyId = computed(() => {
  const user = authStore.user?.data ?? authStore.user;

  return (
    user?.company?.id ?? user?.company_id ?? user?.companies?.[0]?.id ?? null
  );
});

const companyRejected = computed(
  () => store.company?.approval_status === "rejected",
);

const companyApproved = computed(
  () => store.company?.approval_status === "approved",
);

const displayedJobs = computed(() => store.filteredJobs);

async function loadPage() {
  actionError.value = "";

  await Promise.all([store.fetchJobs(1), store.fetchCategories()]);

  if (companyId.value) {
    try {
      await store.fetchCompany(companyId.value);
    } catch (error) {
      actionError.value =
        error.response?.data?.message ||
        "Unable to load your company information.";
    }
  } else {
    actionError.value =
      "Your company ID was not found in the authenticated user data. Please check your auth store response.";
  }
}

function openCreateModal() {
  selectedJob.value = null;
  showJobModal.value = true;
}

function openEditModal(job) {
  selectedJob.value = job;
  showJobModal.value = true;
}

async function handleSave(payload) {
  actionError.value = "";

  try {
    await store.saveJob(payload, selectedJob.value?.id ?? null);
    showJobModal.value = false;
    selectedJob.value = null;
  } catch (error) {
    actionError.value =
      error.response?.data?.message || "Unable to save this job.";
  }
}

async function handlePublish(job) {
  actionError.value = "";

  if (!companyApproved.value) {
    actionError.value =
      "Your company must be approved before you can publish jobs.";
    return;
  }

  if (!window.confirm(`Publish "${job.title}"?`)) return;

  try {
    await store.publish(job.id);
  } catch (error) {
    actionError.value =
      error.response?.data?.message || "Unable to publish this job.";
  }
}

async function handleClose(job) {
  if (!window.confirm(`Close "${job.title}"? This action cannot be undone.`)) {
    return;
  }

  actionError.value = "";

  try {
    await store.close(job.id);
  } catch (error) {
    actionError.value =
      error.response?.data?.message || "Unable to close this job.";
  }
}

async function changePage(page) {
  await store.fetchJobs(page);
}

onMounted(loadPage);
</script>

<template>
  <div class="min-h-screen bg-slate-50 font-sans text-slate-800">
    <main class="mx-auto w-full max-w-[1600px] space-y-6 p-4 sm:p-6 lg:p-8">
      <header
        class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between"
      >
        <div>
          <h1 class="text-2xl font-black tracking-tight text-slate-900">
            Job Management
          </h1>
          <p class="mt-1 text-sm text-slate-500">
            Create, organize, and manage your company's job listings.
          </p>
        </div>

        <button
          @click="openCreateModal"
          :disabled="!store.company?.id || !companyApproved"
          class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-700 px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-blue-800 disabled:cursor-not-allowed disabled:opacity-50"
        >
          <span class="text-lg leading-none">+</span>
          Add Job
        </button>
      </header>

      <section
        v-if="store.company"
        class="rounded-xl border p-4"
        :class="
          companyRejected
            ? 'border-red-200 bg-red-50'
            : companyApproved
              ? 'border-emerald-200 bg-emerald-50'
              : 'border-amber-200 bg-amber-50'
        "
      >
        <div
          class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between"
        >
          <div>
            <p class="text-sm font-bold text-slate-900">
              {{ store.company.name }}
            </p>
            <p class="mt-1 text-xs text-slate-600">
              Company verification:
              <strong class="capitalize">
                {{ store.company.approval_status }}
              </strong>
            </p>
          </div>
          <span
            class="w-fit rounded-full bg-white px-3 py-1 text-xs font-bold capitalize text-slate-700"
          >
            {{ store.company.approval_status }}
          </span>
        </div>

        <p
          v-if="companyRejected && store.company.rejection_reason"
          class="mt-3 rounded-lg border border-red-200 bg-white/70 p-3 text-sm text-red-800"
        >
          <strong>Rejection reason:</strong>
          {{ store.company.rejection_reason }}
        </p>

        <p v-if="!companyApproved" class="mt-2 text-xs text-slate-600">
          Your company must be approved before jobs can be published.
        </p>
      </section>

      <div
        v-if="actionError || store.error"
        class="rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-700"
      >
        {{ actionError || store.error }}
      </div>

      <LifecycleSummary :counts="store.counts" />

      <section
        class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm"
      >
        <ManagementSearchFilters
          :counts="store.counts"
          :search="store.search"
          :selected-status="store.selectedStatus"
          :selected-type="store.selectedType"
          @update:search="store.search = $event"
          @update:selected-status="store.setStatus($event)"
          @update:selected-type="store.selectedType = $event"
        />

        <JobManagementTable
          :jobs="displayedJobs"
          :loading="store.loading"
          :current-page="store.currentPage"
          :last-page="store.lastPage"
          @edit="openEditModal"
          @publish="handlePublish"
          @close="handleClose"
          @page="changePage"
          @applicants="viewApplicants"
        />
      </section>

      <JobFormModal
        :show="showJobModal"
        :job="selectedJob"
        :company="store.company"
        :categories="store.categories"
        :saving="store.saving"
        @close="showJobModal = false"
        @submit="handleSave"
      />
    </main>
  </div>
</template>
