<script setup>
defineProps({
  application: {
    type: Object,
    required: true,
  },
});

const statusLabels = {
  pending: "Pending review",
  reviewing: "Under review",
  shortlisted: "Shortlisted",
  rejected: "Rejected",
};
</script>

<template>
  <div class="space-y-6">
    <div
      class="space-y-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm"
    >
      <div class="border-b border-slate-100 pb-3">
        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-900">
          Application Status
        </h3>
        <p class="mt-2 text-sm font-bold text-blue-700">
          {{ statusLabels[application.status] || application.status }}
        </p>
      </div>

      <div class="space-y-3 text-xs">
        <div class="flex justify-between gap-3">
          <span class="text-slate-400">Applicant</span>
          <span class="text-right font-bold text-slate-800">
            {{ application.applicantName }}
          </span>
        </div>

        <div class="flex justify-between gap-3">
          <span class="text-slate-400">Position</span>
          <span class="text-right font-bold text-slate-800">
            {{ application.jobTitle }}
          </span>
        </div>

        <div class="flex justify-between gap-3">
          <span class="text-slate-400">Company</span>
          <span class="text-right font-bold text-slate-800">
            {{ application.companyName }}
          </span>
        </div>

        <div class="flex justify-between gap-3">
          <span class="text-slate-400">Employment</span>
          <span class="text-right font-bold text-slate-800">
            {{ application.employmentType }}
          </span>
        </div>

        <div class="flex justify-between gap-3">
          <span class="text-slate-400">Workplace</span>
          <span class="text-right font-bold text-slate-800">
            {{ application.workplaceType }}
          </span>
        </div>
      </div>
    </div>

    <div
      class="space-y-3 rounded-xl border border-slate-200 bg-white p-5 shadow-sm"
    >
      <h3 class="text-xs font-bold uppercase tracking-wider text-slate-900">
        Recruitment Information
      </h3>

      <p class="text-xs leading-relaxed text-slate-500">
        Interview scheduling, offer preparation, and compensation information
        will be available when those features are implemented.
      </p>
    </div>
  </div>
</template>
