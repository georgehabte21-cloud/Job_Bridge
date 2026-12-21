<script setup>
import { useRouter } from "vue-router";

defineProps({
  applicants: {
    type: Array,
    default: () => [],
  },
});

const router = useRouter();

const initials = (name) =>
  (name || "U")
    .split(" ")
    .map((part) => part[0])
    .slice(0, 2)
    .join("")
    .toUpperCase();

const statusClass = (status) =>
  ({
    pending: "bg-slate-100 text-slate-600",
    reviewing: "bg-blue-50 text-blue-700",
    shortlisted: "bg-emerald-50 text-emerald-700",
    rejected: "bg-red-50 text-red-700",
  })[status] || "bg-slate-100 text-slate-600";

const openApplicant = (application) => {
  router.push({
    name: "ApplicantProfile",
    params: {
      jobListingId: application.job_listing_id,
      applicationId: application.id,
    },
  });
};
</script>

<template>
  <div
    class="bg-white border border-slate-200 rounded-xl p-5 space-y-4 shadow-sm"
  >
    <div
      class="flex justify-between items-center border-b border-slate-100 pb-3"
    >
      <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider">
        Recent Applicants
      </h3>

      <span class="text-[10px] text-slate-400 font-medium">
        Latest 5 applications
      </span>
    </div>

    <div v-if="applicants.length" class="space-y-3">
      <div
        v-for="application in applicants"
        :key="application.id"
        class="border border-slate-100 rounded-xl p-3 flex flex-col sm:flex-row justify-between sm:items-center gap-3 text-xs"
      >
        <div class="flex items-start space-x-3 min-w-0">
          <div
            class="w-9 h-9 bg-[#0B2545] text-white font-bold rounded-lg flex items-center justify-center shrink-0"
          >
            {{ initials(application.applicant?.name) }}
          </div>

          <div class="min-w-0">
            <span class="font-bold text-slate-900 text-sm">
              {{ application.applicant?.name || "Unknown applicant" }}
            </span>

            <p class="text-[10px] text-slate-400 mt-1">
              {{ application.jobListing?.title || "Job listing" }}
            </p>

            <p class="text-[10px] text-slate-400 mt-0.5">
              {{ application.applicant?.email }}
            </p>

            <p class="text-[10px] text-slate-400 mt-0.5">
              Applied:
              {{
                application.applied_at
                  ? new Date(application.applied_at).toLocaleDateString()
                  : "Date unavailable"
              }}
            </p>
          </div>
        </div>

        <div class="flex items-center space-x-2 self-end sm:self-auto shrink-0">
          <span
            :class="[
              statusClass(application.status),
              'text-[9px] font-bold uppercase tracking-wider px-2 py-1 rounded',
            ]"
          >
            {{ application.status }}
          </span>

          <button
            @click="openApplicant(application)"
            class="border border-slate-200 hover:bg-slate-50 font-bold text-[10px] text-slate-700 px-2.5 py-1.5 rounded-md"
          >
            Review
          </button>
        </div>
      </div>
    </div>

    <div v-else class="py-8 text-center text-sm text-slate-400">
      No applicants have applied yet.
    </div>
  </div>
</template>
