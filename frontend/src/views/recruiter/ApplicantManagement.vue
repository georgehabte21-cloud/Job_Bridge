<script setup>
import { ref, computed, onMounted, watch } from "vue";
import { useRouter } from "vue-router";
import api from "@/api/axios";
import MetricCards from "@/components/recruiter/candidate/MetricCards.vue";
import FilterBar from "@/components/recruiter/candidate/FilterBar.vue";
import ApplicantsTable from "@/components/recruiter/candidate/ApplicantsTable.vue";

const props = defineProps({
  jobListingId: {
    type: [String, Number],
    default: null,
  },
});

const router = useRouter();

// ── Job picker (used when no jobListingId is provided via route) ──────────────
const jobs = ref([]);
const jobsLoading = ref(false);
const selectedJobId = ref(null);

// The active job ID: either from the route prop or the picker selection
const activeJobId = computed(() => {
  const fromProp = String(props.jobListingId ?? "").trim();
  if (/^\d+$/.test(fromProp)) return fromProp;
  const fromPicker = String(selectedJobId.value ?? "").trim();
  if (/^\d+$/.test(fromPicker)) return fromPicker;
  return null;
});

async function fetchJobs() {
  jobsLoading.value = true;
  try {
    const response = await api.get("/recruiter/job-listings");
    jobs.value = response.data?.data ?? [];
  } catch {
    jobs.value = [];
  } finally {
    jobsLoading.value = false;
  }
}
async function updateApplicantStatus({ applicant, status }) {
  if (!applicant?.id || !status) return;

  const previousStatus = applicant.status;

  // Optimistically update the table
  applicant.status = status;

  try {
    await api.patch(`/recruiter/applications/${applicant.id}/status`, {
      status,
    });

    // Reload the actual data from the backend
    await fetchApplicants();
  } catch (error) {
    // Restore the previous status if the request fails
    applicant.status = previousStatus;

    console.error("Failed to update applicant status:", error);

    errorMessage.value =
      error.response?.data?.message ||
      "Unable to update applicant status. Please try again.";
  }
}

// ── Applicants ────────────────────────────────────────────────────────────────
const applicants = ref([]);
const search = ref("");
const selectedStatus = ref("");
const loading = ref(false);
const errorMessage = ref("");

const metrics = computed(() => ({
  total: applicants.value.length,
  pending: applicants.value.filter((item) => item.status === "pending").length,
  reviewing: applicants.value.filter((item) => item.status === "reviewing")
    .length,
  shortlisted: applicants.value.filter((item) => item.status === "shortlisted")
    .length,
}));

const filteredApplicants = computed(() => {
  const term = search.value.trim().toLowerCase();
  return applicants.value.filter((item) => {
    const matchesSearch =
      !term ||
      item.applicantName.toLowerCase().includes(term) ||
      item.email.toLowerCase().includes(term) ||
      item.jobTitle.toLowerCase().includes(term);
    const matchesStatus =
      !selectedStatus.value || item.status === selectedStatus.value;
    return matchesSearch && matchesStatus;
  });
});

async function fetchApplicants() {
  if (!activeJobId.value) {
    applicants.value = [];
    errorMessage.value = "";
    return;
  }

  loading.value = true;
  errorMessage.value = "";

  try {
    const response = await api.get(
      `/recruiter/job-listings/${activeJobId.value}/applications`,
    );
    const records = response.data?.data ?? [];
    applicants.value = records.map((application) => ({
      id: application.id,
      userId: application.user_id,
      applicantName: application.applicant?.name ?? "Unknown applicant",
      email: application.applicant?.email ?? "—",
      jobTitle: application.job?.title ?? "—",
      category: application.job?.category ?? "—",
      companyName: application.job?.company?.name ?? "—",
      appliedAt: application.applied_at ?? application.created_at,
      status: application.status,
      cvOriginalName: application.cv_original_name,
      coverLetter: application.cover_letter,
    }));
  } catch (error) {
    console.error("Failed to load applicants:", error);
    errorMessage.value =
      error.response?.data?.message ||
      "Unable to load applicants. Please try again.";
  } finally {
    loading.value = false;
  }
}

function viewProfile(applicant) {
  router.push({
    name: "ApplicantProfile",
    params: {
      jobListingId: activeJobId.value,
      applicationId: applicant.id,
    },
  });
}

async function downloadCv(applicant) {
  try {
    const response = await api.get(
      `/recruiter/applications/${applicant.id}/cv`,
      { responseType: "blob" },
    );
    const fileUrl = URL.createObjectURL(response.data);
    const link = document.createElement("a");
    link.href = fileUrl;
    link.download = applicant.cvOriginalName || "applicant-cv";
    document.body.appendChild(link);
    link.click();
    link.remove();
    URL.revokeObjectURL(fileUrl);
  } catch (error) {
    console.error("CV download failed:", error);
    errorMessage.value =
      error.response?.data?.message || "Unable to download this CV.";
  }
}

onMounted(async () => {
  // If there's no job ID from the route, load the job list for the picker
  const fromProp = String(props.jobListingId ?? "").trim();
  if (!/^\d+$/.test(fromProp)) {
    await fetchJobs();
  } else {
    await fetchApplicants();
  }
});

watch(activeJobId, (newId) => {
  if (newId) fetchApplicants();
});

watch(
  () => props.jobListingId,
  async (newVal) => {
    const id = String(newVal ?? "").trim();
    if (!/^\d+$/.test(id) && jobs.value.length === 0) {
      await fetchJobs();
    }
  },
);
</script>

<template>
  <div
    class="min-h-screen w-full bg-[#f8fafc] px-3 py-5 text-slate-800 sm:px-5 lg:px-6"
  >
    <div class="mx-auto max-w-[1500px] space-y-5">
      <!-- Header -->
      <div
        class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center"
      >
        <div>
          <h1 class="text-2xl font-bold text-slate-900">
            Applicant Management
          </h1>
          <p class="mt-1 text-sm text-slate-500">
            Review and manage applicants for your jobs.
          </p>
        </div>

        <button
          v-if="activeJobId"
          type="button"
          @click="fetchApplicants"
          :disabled="loading"
          class="rounded-lg bg-[#163B72] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#102f5d] disabled:opacity-60"
        >
          {{ loading ? "Refreshing..." : "Refresh applicants" }}
        </button>
      </div>

      <!-- Job picker — shown only when no jobListingId comes from the route -->
      <div
        v-if="!activeJobId || !$props.jobListingId"
        class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm"
      >
        <label class="mb-2 block text-sm font-semibold text-slate-700">
          Select a job to view applicants
        </label>

        <div v-if="jobsLoading" class="text-sm text-slate-500">
          Loading your jobs...
        </div>

        <div v-else-if="jobs.length === 0" class="text-sm text-slate-500">
          No jobs found. Create a job from
          <RouterLink
            to="/recruiter/jobmanegment"
            class="font-semibold text-blue-700 underline hover:text-blue-900"
          >
            Manage Jobs </RouterLink
          >.
        </div>

        <select
          v-else
          v-model="selectedJobId"
          class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-800 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 sm:max-w-md"
        >
          <option value="" disabled selected>— Choose a job —</option>
          <option v-for="job in jobs" :key="job.id" :value="job.id">
            {{ job.title }}
            <template v-if="job.status"> ({{ job.status }})</template>
          </option>
        </select>
      </div>

      <!-- Error message -->
      <p
        v-if="errorMessage"
        class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700"
      >
        {{ errorMessage }}
      </p>

      <!-- Applicant content — only shown once a job is selected -->
      <template v-if="activeJobId">
        <MetricCards :counts="metrics" />
        <FilterBar v-model:search="search" v-model:status="selectedStatus" />
        <ApplicantsTable
          :candidates="filteredApplicants"
          :loading="loading"
          @view-profile="viewProfile"
          @download-cv="downloadCv"
          @update-status="updateApplicantStatus"
        />
      </template>

      <!-- Prompt to select a job when nothing is selected yet -->
      <div
        v-else-if="!jobsLoading && jobs.length > 0"
        class="rounded-xl border border-slate-200 bg-white p-10 text-center text-sm text-slate-500 shadow-sm"
      >
        Select a job above to see its applicants.
      </div>
    </div>
  </div>
</template>
