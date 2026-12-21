<script setup>
import { ref, computed, onMounted, watch } from "vue";
import { useRoute } from "vue-router";
import api from "@/api/axios";

import ApplicantHeader from "@/components/recruiter/applicants/ApplicantHeader.vue";
import TabNavigation from "@/components/recruiter/applicants/TabNavigation.vue";
import ProfileResumeView from "@/components/recruiter/applicants/ProfileResumeView.vue";
import ProcessSidebar from "@/components/recruiter/applicants/ProcessSidebar.vue";
import PreScreeningHighlights from "@/components/recruiter/applicants/PreScreeningHighlights.vue";
import EvaluationNotes from "@/components/recruiter/applicants/EvaluationNotes.vue";

const route = useRoute();

const jobListingId = computed(() => route.params.jobListingId);
const applicationId = computed(() => route.params.applicationId);

const application = ref(null);
const loading = ref(false);
const errorMessage = ref("");

async function fetchApplicantProfile() {
  const jobId = String(jobListingId.value ?? "").trim();
  const appId = String(applicationId.value ?? "").trim();

  if (!/^\d+$/.test(jobId) || !/^\d+$/.test(appId)) {
    errorMessage.value = "Invalid job or application ID.";
    application.value = null;
    return;
  }

  loading.value = true;
  errorMessage.value = "";

  try {
    const response = await api.get(
      `/recruiter/job-listings/${jobId}/applications`,
    );

    const records = response.data?.data ?? [];

    const foundApplication = records.find(
      (item) => String(item.id) === appId,
    );

    if (!foundApplication) {
      application.value = null;
      errorMessage.value =
        "Applicant not found, or you do not have permission to view this application.";
      return;
    }

    application.value = {
      id: foundApplication.id,
      userId: foundApplication.user_id,

      applicantName: foundApplication.applicant?.name ?? "Unknown applicant",
      email: foundApplication.applicant?.email ?? "—",

      jobTitle: foundApplication.job?.title ?? "—",
      jobSlug: foundApplication.job?.slug ?? null,
      companyName: foundApplication.job?.company?.name ?? "—",
      location: foundApplication.job?.location ?? "—",
      employmentType: foundApplication.job?.employment_type ?? "—",
      workplaceType: foundApplication.job?.workplace_type ?? "—",
      category: foundApplication.job?.category ?? "—",

      cvOriginalName: foundApplication.cv_original_name ?? null,
      coverLetter: foundApplication.cover_letter ?? "",

      status: foundApplication.status ?? "pending",
      appliedAt:
        foundApplication.applied_at ?? foundApplication.created_at,
    };
  } catch (error) {
    console.error("Failed to load applicant profile:", error);

    errorMessage.value =
      error.response?.data?.message ||
      "Unable to load applicant profile. Please try again.";
  } finally {
    loading.value = false;
  }
}

onMounted(fetchApplicantProfile);

watch(
  () => [jobListingId.value, applicationId.value],
  fetchApplicantProfile,
);
</script>

<template>
  <div
    class="mx-auto min-h-screen w-full max-w-[1680px] space-y-6 bg-[#f8fafc] p-4 text-slate-800 sm:p-6"
  >
    <!-- Loading -->
    <div
      v-if="loading"
      class="rounded-xl border border-slate-200 bg-white p-10 text-center text-slate-500"
    >
      Loading applicant profile...
    </div>

    <!-- Error -->
    <div
      v-else-if="errorMessage"
      class="rounded-xl border border-red-200 bg-red-50 p-5 text-sm text-red-700"
    >
      {{ errorMessage }}
    </div>

    <!-- Real applicant profile -->
    <template v-else-if="application">
      <ApplicantHeader :application="application" />

      <TabNavigation :application="application" />

      <div class="grid grid-cols-1 items-start gap-6 xl:grid-cols-12">
        <div class="min-w-0 space-y-6 xl:col-span-8">
          <ProfileResumeView :application="application" />

          <PreScreeningHighlights :application="application" />

          <EvaluationNotes :application="application" />
        </div>

        <aside class="xl:sticky xl:top-6 xl:col-span-4">
          <ProcessSidebar :application="application" />
        </aside>
      </div>
    </template>
  </div>
</template>