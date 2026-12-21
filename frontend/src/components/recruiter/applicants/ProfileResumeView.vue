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
</script>

<template>
  <div
    class="space-y-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm"
  >
    <section
      class="flex items-center justify-between gap-3 rounded-xl border border-slate-200 bg-slate-50/50 p-3"
    >
      <div class="flex min-w-0 items-center gap-3">
        <span
          class="rounded border border-blue-100 bg-blue-50 px-2 py-1 text-[10px] font-black text-blue-700"
        >
          CV
        </span>

        <div class="min-w-0">
          <p class="truncate text-xs font-bold text-slate-900">
            {{ application.cvOriginalName || "No CV uploaded" }}
          </p>
          <p class="mt-0.5 text-[10px] text-slate-400">
            Applicant's uploaded document
          </p>
        </div>
      </div>

      <button
        v-if="application.cvOriginalName"
        type="button"
        @click="downloadCv"
        class="shrink-0 rounded-md p-2 text-sm font-bold text-blue-700 hover:bg-blue-50"
      >
        Download
      </button>
    </section>

    <section class="space-y-2">
      <h3 class="text-xs font-black uppercase tracking-wider text-slate-400">
        Application Details
      </h3>

      <div class="grid grid-cols-1 gap-3 text-xs sm:grid-cols-2">
        <div>
          <p class="text-slate-400">Applied position</p>
          <p class="mt-1 font-bold text-slate-800">
            {{ application.jobTitle }}
          </p>
        </div>

        <div>
          <p class="text-slate-400">Company</p>
          <p class="mt-1 font-bold text-slate-800">
            {{ application.companyName }}
          </p>
        </div>

        <div>
          <p class="text-slate-400">Location</p>
          <p class="mt-1 font-bold text-slate-800">
            {{ application.location }}
          </p>
        </div>

        <div>
          <p class="text-slate-400">Employment type</p>
          <p class="mt-1 font-bold text-slate-800">
            {{ application.employmentType }}
          </p>
        </div>

        <div>
          <p class="text-slate-400">Workplace type</p>
          <p class="mt-1 font-bold text-slate-800">
            {{ application.workplaceType }}
          </p>
        </div>

        <div>
          <p class="text-slate-400">Category</p>
          <p class="mt-1 font-bold text-slate-800">
            {{ application.category }}
          </p>
        </div>
      </div>
    </section>

    <section class="space-y-2 border-t border-slate-100 pt-4">
      <h3 class="text-xs font-black uppercase tracking-wider text-slate-400">
        Cover Letter
      </h3>

      <p
        v-if="application.coverLetter"
        class="whitespace-pre-line text-sm leading-relaxed text-slate-600"
      >
        {{ application.coverLetter }}
      </p>

      <p v-else class="text-xs text-slate-400">
        No cover letter was submitted with this application.
      </p>
    </section>

    <!-- <section class="space-y-2 border-t border-slate-100 pt-4">
      <h3 class="text-xs font-black uppercase tracking-wider text-slate-400">
        Experience, Education & Skills
      </h3>

      <p class="text-xs text-slate-500">
        These details are not currently provided by the application API. They
        will appear here when applicant profile data is connected.
      </p>
    </section> -->
  </div>
</template>
