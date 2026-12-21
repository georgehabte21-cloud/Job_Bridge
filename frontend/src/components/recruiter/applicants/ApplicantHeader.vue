<script setup>
import api from "@/api/axios";

const props = defineProps({
  application: {
    type: Object,
    required: true,
  },
});

async function downloadCv() {
  if (!props.application.cvOriginalName) return;

  try {
    const response = await api.get(
      `/recruiter/applications/${props.application.id}/cv`,
      { responseType: "blob" },
    );

    const url = URL.createObjectURL(response.data);
    const link = document.createElement("a");
    link.href = url;
    link.download = props.application.cvOriginalName;
    document.body.appendChild(link);
    link.click();
    link.remove();
    URL.revokeObjectURL(url);
  } catch (error) {
    console.error("CV download failed:", error);
  }
}

const initials = (name) =>
  (name || "Applicant")
    .split(" ")
    .filter(Boolean)
    .slice(0, 2)
    .map((part) => part[0].toUpperCase())
    .join("");

const formatDate = (value) => {
  if (!value) return "—";
  const date = new Date(value);
  return Number.isNaN(date.getTime()) ? "—" : date.toLocaleDateString();
};
</script>

<template>
  <div
    class="flex flex-col justify-between gap-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:flex-row sm:items-center"
  >
    <div class="flex min-w-0 items-start gap-4">
      <div
        class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-[#0f2942] text-lg font-black text-white shadow-inner"
      >
        {{ initials(application.applicantName) }}
      </div>

      <div class="min-w-0 space-y-2">
        <div class="flex flex-wrap items-center gap-2">
          <h1 class="text-2xl font-black tracking-tight text-slate-900">
            {{ application.applicantName }}
          </h1>

          <span
            class="rounded border border-slate-200 bg-slate-50 px-2 py-0.5 text-[10px] font-bold uppercase text-slate-600"
          >
            Applicant
          </span>

          <span
            class="rounded border border-blue-100 bg-blue-50 px-2 py-0.5 text-[10px] font-bold uppercase text-blue-700"
          >
            {{ application.status }}
          </span>
        </div>

        <p class="text-xs font-semibold text-slate-500">
          {{ application.jobTitle }} · {{ application.companyName }}
        </p>

        <div
          class="flex flex-wrap gap-x-4 gap-y-2 text-[11px] font-medium text-slate-500"
        >
          <span>{{ application.email }}</span>
          <span>{{ application.location }}</span>
          <span>Applied: {{ formatDate(application.appliedAt) }}</span>
        </div>
      </div>
    </div>

    <div class="flex shrink-0 items-center gap-2 self-end sm:self-auto">
      <button
        type="button"
        @click="downloadCv"
        :disabled="!application.cvOriginalName"
        class="flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2 text-xs font-bold text-slate-700 transition-colors hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-40"
      >
        <span>Download CV</span>
      </button>
    </div>
  </div>
</template>
