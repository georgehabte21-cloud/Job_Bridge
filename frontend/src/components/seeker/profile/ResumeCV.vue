<template>
  <section
    class="space-y-4 rounded-xl border border-slate-200 bg-white p-6 shadow-sm"
  >
    <div class="flex gap-3">
      <div class="rounded-lg bg-slate-100 p-2 text-slate-600">
        <FileText class="h-5 w-5" />
      </div>

      <div>
        <h3 class="text-base font-bold text-slate-900">Resume / CV</h3>
        <p class="mt-0.5 text-xs text-slate-500">
          Upload and manage the CV presented to recruiters.
        </p>
      </div>
    </div>

    <div
      v-if="profileStore.hasCv"
      class="flex items-center justify-between gap-3 rounded-xl border border-slate-100 bg-slate-50 p-3"
    >
      <div class="flex min-w-0 items-center gap-3">
        <div class="rounded-lg bg-blue-950 p-2.5 text-white">
          <FileText class="h-6 w-6" />
        </div>

        <div class="min-w-0">
          <h4 class="truncate text-sm font-bold text-slate-900">
            {{ cvName }}
          </h4>
          <p class="text-[11px] text-slate-400">Uploaded CV</p>
        </div>
      </div>

      <span
        class="shrink-0 rounded-full bg-teal-50 px-2 py-1 text-xs text-teal-700"
      >
        Available
      </span>
    </div>

    <div
      v-else
      class="rounded-xl border border-dashed border-slate-300 bg-slate-50 p-5 text-center"
    >
      <FileUp class="mx-auto mb-2 h-7 w-7 text-teal-700" />
      <h4 class="text-xs font-bold text-slate-800">No CV uploaded</h4>
      <p class="mt-1 text-[11px] text-slate-400">
        Upload a PDF, DOC, or DOCX file. Maximum size: 5 MB.
      </p>
    </div>

    <div v-if="profileStore.hasCv" class="flex items-center gap-2">
      <button
        type="button"
        @click="downloadCv"
        :disabled="profileStore.uploading"
        class="flex flex-1 items-center justify-center gap-2 rounded-lg bg-teal-800 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-teal-700 disabled:opacity-50"
      >
        <Download class="h-4 w-4" />
        Download CV
      </button>

      <button
        type="button"
        @click="deleteCv"
        :disabled="profileStore.uploading"
        aria-label="Delete CV"
        class="rounded-lg border border-rose-200 p-2 text-rose-500 transition hover:bg-rose-50 disabled:opacity-50"
      >
        <Trash2 class="h-4 w-4" />
      </button>
    </div>

    <div>
      <label
        for="cv-upload"
        class="flex cursor-pointer flex-col items-center rounded-xl border-2 border-dashed border-slate-200 bg-slate-50/50 p-5 text-center transition hover:border-teal-500"
      >
        <Upload class="mb-2 h-6 w-6 text-teal-600" />

        <span class="text-xs font-bold text-slate-800">
          {{ profileStore.uploading ? "Uploading..." : "Upload updated CV" }}
        </span>

        <span class="mt-1 text-[11px] text-slate-400">
          Choose a file from your device
        </span>

        <span
          class="mt-2 font-mono text-[10px] uppercase tracking-wider text-slate-400"
        >
          PDF, DOC, DOCX · Max 5 MB
        </span>
      </label>

      <input
        id="cv-upload"
        ref="fileInput"
        type="file"
        accept=".pdf,.doc,.docx"
        class="hidden"
        @change="uploadCv"
      />
    </div>

    <p v-if="localError" class="text-xs text-red-600">
      {{ localError }}
    </p>

    <p v-if="profileStore.error" class="text-xs text-red-600">
      {{ profileStore.error }}
    </p>

    <p v-if="profileStore.successMessage" class="text-xs text-teal-700">
      {{ profileStore.successMessage }}
    </p>
  </section>
</template>

<script setup>
import { computed, ref } from "vue";
import { FileText, FileUp, Download, Trash2, Upload } from "lucide-vue-next";
import { useProfileStore } from "../../../stores/profile";

const profileStore = useProfileStore();
const fileInput = ref(null);
const localError = ref("");

const cvName = computed(() => {
  return profileStore.jobSeekerProfile?.cv_original_name || "Uploaded CV";
});

async function uploadCv(event) {
  localError.value = "";

  const file = event.target.files?.[0];

  if (!file) return;

  const allowedTypes = [
    "application/pdf",
    "application/msword",
    "application/vnd.openxmlformats-officedocument.wordprocessingml.document",
  ];

  if (!allowedTypes.includes(file.type)) {
    localError.value = "Please select a PDF, DOC, or DOCX file.";
    event.target.value = "";
    return;
  }

  if (file.size > 5 * 1024 * 1024) {
    localError.value = "The file must not be larger than 5 MB.";
    event.target.value = "";
    return;
  }

  try {
    await profileStore.uploadCv(file);
  } catch (error) {
    // The store handles and displays the API error.
  } finally {
    event.target.value = "";
  }
}

async function downloadCv() {
  try {
    const blob = await profileStore.downloadCv();

    const url = window.URL.createObjectURL(blob);
    const link = document.createElement("a");

    link.href = url;
    link.download = cvName.value;
    document.body.appendChild(link);
    link.click();
    link.remove();

    window.URL.revokeObjectURL(url);
  } catch (error) {
    localError.value = "Could not download your CV. Please try again.";
  }
}

async function deleteCv() {
  const confirmed = window.confirm("Are you sure you want to delete your CV?");

  if (!confirmed) return;

  try {
    await profileStore.deleteCv();
  } catch (error) {
    // The store displays the API error.
  }
}
</script>
