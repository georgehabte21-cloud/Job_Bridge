<script setup>
import { computed, onMounted, ref, watch } from "vue";
import { useRoute, useRouter, RouterLink } from "vue-router";
import { useJobStore } from "@/stores/jobStore";
import api from "@/api/axios";

const route = useRoute();
const router = useRouter();
const jobStore = useJobStore();

const cvFile = ref(null);
const coverLetter = ref("");
const submitting = ref(false);
const successMessage = ref("");
const submitError = ref("");
const validationErrors = ref({});

const job = computed(() => jobStore.selectedJob);

const formattedSalary = computed(() => {
  if (!job.value) return "Not specified";

  const min = job.value.salary_min;
  const max = job.value.salary_max;
  const currency = job.value.salary_currency || job.value.currency || "ETB";

  if (min == null && max == null) return "Not specified";

  const format = (value) => Number(value).toLocaleString("en-US");

  if (min != null && max != null) {
    return `${currency} ${format(min)} - ${format(max)}`;
  }

  return `${currency} ${format(min ?? max)}`;
});

const closingDate = computed(() => {
  if (!job.value?.closes_at) return "Not specified";

  return new Date(job.value.closes_at).toLocaleDateString("en-ET", {
    year: "numeric",
    month: "short",
    day: "numeric",
  });
});

const fetchJob = async () => {
  successMessage.value = "";
  submitError.value = "";
  validationErrors.value = {};
  cvFile.value = null;
  coverLetter.value = "";

  await jobStore.fetchJobBySlug(route.params.slug);
};

onMounted(fetchJob);

watch(
  () => route.params.slug,
  () => fetchJob(),
);

const handleFileChange = (event) => {
  const file = event.target.files?.[0];

  cvFile.value = null;
  validationErrors.value.cv = null;

  if (!file) return;

  if (
    file.type !== "application/pdf" &&
    !file.name.toLowerCase().endsWith(".pdf")
  ) {
    validationErrors.value.cv = "Please upload a PDF file.";
    event.target.value = "";
    return;
  }

  if (file.size > 5 * 1024 * 1024) {
    validationErrors.value.cv = "The CV must not exceed 5 MB.";
    event.target.value = "";
    return;
  }

  cvFile.value = file;
};

const submitApplication = async () => {
  successMessage.value = "";
  submitError.value = "";
  validationErrors.value = {};

  if (!job.value?.id) {
    submitError.value = "Job information is not available.";
    return;
  }

  if (!cvFile.value) {
    validationErrors.value.cv = "Please upload your CV in PDF format.";
    return;
  }

  const formData = new FormData();
  formData.append("job_listing_id", job.value.id);
  formData.append("cv", cvFile.value);

  if (coverLetter.value.trim()) {
    formData.append("cover_letter", coverLetter.value.trim());
  }

  submitting.value = true;

  try {
    await api.post("/job-applications", formData);

    successMessage.value = "Your application was submitted successfully.";

    cvFile.value = null;
    coverLetter.value = "";

    const fileInput = document.querySelector("#application-cv");
    if (fileInput) fileInput.value = "";
  } catch (error) {
    const response = error.response?.data;

    if (response?.errors) {
      validationErrors.value = response.errors;
    }

    submitError.value =
      response?.message ||
      "Unable to submit your application. Please try again.";
  } finally {
    submitting.value = false;
  }
};

const goToApplications = () => {
  router.push({ name: "Applications" });
};
</script>

<template>
  <div class="min-h-screen bg-slate-50 px-4 py-8 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-6xl">
      <!-- Back navigation -->
      <div class="mb-6">
        <RouterLink
          to="/seeker/jobs"
          class="text-sm font-semibold text-blue-700 hover:text-blue-900"
        >
          ← Back to jobs
        </RouterLink>
      </div>

      <!-- Loading -->
      <div
        v-if="jobStore.detailLoading"
        class="rounded-xl border border-slate-200 bg-white p-10 text-center"
      >
        <p class="text-sm text-slate-500">Loading job details...</p>
      </div>

      <!-- Error -->
      <div
        v-else-if="jobStore.detailError || !job"
        class="rounded-xl border border-red-200 bg-white p-8 text-center"
      >
        <h2 class="text-lg font-bold text-slate-900">Job not found</h2>
        <p class="mt-2 text-sm text-slate-500">
          {{ jobStore.detailError || "This job is unavailable." }}
        </p>
        <RouterLink
          to="/seeker/jobs"
          class="mt-5 inline-block font-semibold text-blue-700"
        >
          Browse available jobs
        </RouterLink>
      </div>

      <!-- Job detail and application -->
      <template v-else>
        <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
          <!-- Main content -->
          <div class="space-y-6 lg:col-span-2">
            <!-- Job header -->
            <section
              class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm"
            >
              <p class="text-sm font-semibold text-teal-700">
                {{ job.company_name || "Company" }}
              </p>

              <h1 class="mt-2 text-2xl font-bold text-slate-900 sm:text-3xl">
                {{ job.title }}
              </h1>

              <div class="mt-4 flex flex-wrap gap-3 text-sm text-slate-500">
                <span v-if="job.location">
                  <span class="font-semibold">Location:</span>
                  {{ job.location }}
                </span>

                <span v-if="job.employment_type">
                  <span class="font-semibold">Employment:</span>
                  {{ job.employment_type.replaceAll("_", " ") }}
                </span>

                <span v-if="job.workplace_type">
                  <span class="font-semibold">Workplace:</span>
                  {{ job.workplace_type.replaceAll("_", " ") }}
                </span>
              </div>

              <div class="mt-5 border-t border-slate-100 pt-4">
                <p class="text-sm font-semibold text-slate-900">
                  Salary: {{ formattedSalary }}
                </p>
                <p class="mt-1 text-xs text-slate-500">
                  Application deadline: {{ closingDate }}
                </p>
              </div>
            </section>

            <!-- Job description -->
            <section
              class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm"
            >
              <h2 class="text-lg font-bold text-slate-900">Job Description</h2>
              <p
                class="mt-4 whitespace-pre-line text-sm leading-7 text-slate-600"
              >
                {{ job.description || "No description provided." }}
              </p>
            </section>

            <!-- Responsibilities -->
            <section
              v-if="job.responsibilities"
              class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm"
            >
              <h2 class="text-lg font-bold text-slate-900">Responsibilities</h2>
              <p
                class="mt-4 whitespace-pre-line text-sm leading-7 text-slate-600"
              >
                {{ job.responsibilities }}
              </p>
            </section>

            <!-- Requirements -->
            <section
              v-if="job.requirements"
              class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm"
            >
              <h2 class="text-lg font-bold text-slate-900">Requirements</h2>
              <p
                class="mt-4 whitespace-pre-line text-sm leading-7 text-slate-600"
              >
                {{ job.requirements }}
              </p>
            </section>
          </div>

          <!-- Application form -->
          <aside>
            <section
              class="sticky top-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm"
            >
              <h2 class="text-lg font-bold text-slate-900">
                Apply for this job
              </h2>

              <p class="mt-2 text-sm leading-6 text-slate-500">
                Submit your CV and optional cover letter to apply for this
                position.
              </p>

              <!-- Success message -->
              <div
                v-if="successMessage"
                class="mt-5 rounded-lg border border-green-200 bg-green-50 p-4"
              >
                <p class="text-sm font-semibold text-green-800">
                  {{ successMessage }}
                </p>

                <button
                  type="button"
                  @click="goToApplications"
                  class="mt-3 text-sm font-bold text-green-800 underline"
                >
                  View my applications
                </button>
              </div>

              <!-- General error -->
              <div
                v-if="submitError"
                class="mt-5 rounded-lg border border-red-200 bg-red-50 p-3"
              >
                <p class="text-sm text-red-700">
                  {{ submitError }}
                </p>
              </div>

              <form class="mt-6 space-y-5" @submit.prevent="submitApplication">
                <!-- CV -->
                <div>
                  <label
                    for="application-cv"
                    class="block text-sm font-semibold text-slate-700"
                  >
                    Upload your CV <span class="text-red-500">*</span>
                  </label>

                  <input
                    id="application-cv"
                    type="file"
                    accept=".pdf,application/pdf"
                    required
                    :disabled="submitting"
                    @change="handleFileChange"
                    class="mt-2 block w-full rounded-lg border border-slate-300 p-3 text-sm file:mr-3 file:rounded-md file:border-0 file:bg-blue-50 file:px-3 file:py-2 file:font-semibold file:text-blue-700"
                  />

                  <p class="mt-2 text-xs text-slate-500">
                    PDF only. Maximum file size: 5 MB.
                  </p>

                  <p
                    v-if="cvFile"
                    class="mt-2 text-xs font-medium text-green-700"
                  >
                    Selected: {{ cvFile.name }}
                  </p>

                  <p
                    v-if="validationErrors.cv"
                    class="mt-2 text-xs text-red-600"
                  >
                    {{
                      Array.isArray(validationErrors.cv)
                        ? validationErrors.cv[0]
                        : validationErrors.cv
                    }}
                  </p>
                </div>

                <!-- Cover letter -->
                <div>
                  <label
                    for="cover-letter"
                    class="block text-sm font-semibold text-slate-700"
                  >
                    Cover Letter
                    <span class="font-normal text-blue-500">(Required)</span>
                  </label>

                  <textarea
                    id="cover-letter"
                    v-model="coverLetter"
                    rows="6"
                    maxlength="5000"
                    :disabled="submitting"
                    placeholder="Explain why you are suitable for this position..."
                    class="mt-2 w-full rounded-lg border border-slate-300 p-3 text-sm outline-none transition focus:border-blue-600 focus:ring-2 focus:ring-blue-100"
                  ></textarea>

                  <p class="mt-1 text-right text-xs text-slate-400">
                    {{ coverLetter.length }}/5000
                  </p>

                  <p
                    v-if="validationErrors.cover_letter"
                    class="text-xs text-red-600"
                  >
                    {{
                      Array.isArray(validationErrors.cover_letter)
                        ? validationErrors.cover_letter[0]
                        : validationErrors.cover_letter
                    }}
                  </p>
                </div>

                <!-- Submit -->
                <button
                  type="submit"
                  :disabled="submitting || !!successMessage"
                  class="w-full rounded-lg bg-[#163B72] px-5 py-3 text-sm font-bold text-white transition hover:bg-blue-900 disabled:cursor-not-allowed disabled:opacity-60"
                >
                  {{ submitting ? "Submitting..." : "Submit Application" }}
                </button>

                <p class="text-center text-xs leading-5 text-slate-400">
                  Please review your CV before submitting. You can track your
                  application from your dashboard.
                </p>
              </form>
            </section>
          </aside>
        </div>
      </template>
    </div>
  </div>
</template>
