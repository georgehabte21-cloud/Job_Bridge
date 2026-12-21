<script setup>
import { ref, watch } from "vue";

const props = defineProps({
  mode: {
    type: String,
    required: true,
  },
  record: {
    type: Object,
    default: null,
  },
  loading: {
    type: Boolean,
    default: false,
  },
});

const emit = defineEmits(["close", "approve", "reject", "close-job"]);

const rejectionReason = ref("");
const showRejectForm = ref(false);

watch(
  () => props.record?.id,
  () => {
    rejectionReason.value = "";
    showRejectForm.value = false;
  },
);

function date(value) {
  if (!value) return "—";

  return new Date(value).toLocaleString(undefined, {
    year: "numeric",
    month: "short",
    day: "numeric",
  });
}

function submitRejection() {
  const reason = rejectionReason.value.trim();

  if (reason.length < 5) return;

  emit("reject", props.record, reason);
}
</script>

<template>
  <aside class="flex min-h-full flex-col">
    <header
      class="sticky top-0 z-10 flex items-center justify-between border-b border-slate-200 bg-white px-5 py-4"
    >
      <div>
        <p class="text-xs font-semibold uppercase tracking-wider text-blue-700">
          Moderation details
        </p>
        <h2 class="mt-1 text-lg font-bold text-slate-900">
          {{ mode === "companies" ? "Company application" : "Job listing" }}
        </h2>
      </div>

      <button
        type="button"
        aria-label="Close details"
        @click="emit('close')"
        class="flex h-9 w-9 items-center justify-center rounded-lg text-xl text-slate-500 hover:bg-slate-100 hover:text-slate-900"
      >
        ×
      </button>
    </header>

    <div v-if="record" class="flex-1 space-y-6 p-5">
      <!-- Company details -->
      <template v-if="mode === 'companies'">
        <section>
          <p
            class="text-xs font-semibold uppercase tracking-wide text-slate-400"
          >
            Company name
          </p>
          <h3 class="mt-2 break-words text-xl font-bold text-slate-900">
            {{ record.name || "Unnamed company" }}
          </h3>
          <p class="mt-1 text-sm text-slate-500">
            {{ record.industry || "Industry not provided" }}
          </p>
        </section>

        <section class="grid grid-cols-1 gap-3 sm:grid-cols-2">
          <div class="rounded-lg bg-slate-50 p-3">
            <p class="text-xs text-slate-500">Application status</p>
            <p class="mt-1 font-semibold capitalize text-slate-900">
              {{ record.approval_status || "pending" }}
            </p>
          </div>
          <div class="rounded-lg bg-slate-50 p-3">
            <p class="text-xs text-slate-500">Submitted</p>
            <p class="mt-1 font-semibold text-slate-900">
              {{ date(record.created_at) }}
            </p>
          </div>
        </section>

        <section class="space-y-3">
          <h3 class="font-semibold text-slate-900">Applicant information</h3>

          <div class="rounded-lg border border-slate-200 p-4">
            <p class="font-medium text-slate-800">
              {{ record.user?.name || "Applicant name unavailable" }}
            </p>
            <p class="mt-1 break-all text-sm text-slate-500">
              {{ record.user?.email || "Email unavailable" }}
            </p>
          </div>
        </section>

        <section class="space-y-3">
          <h3 class="font-semibold text-slate-900">Company information</h3>

          <div class="space-y-3 rounded-lg border border-slate-200 p-4 text-sm">
            <div>
              <p class="text-xs text-slate-400">Description</p>
              <p class="mt-1 whitespace-pre-line text-slate-700">
                {{ record.description || "No description provided." }}
              </p>
            </div>

            <div>
              <p class="text-xs text-slate-400">Website</p>
              <a
                v-if="record.website"
                :href="record.website"
                target="_blank"
                rel="noopener noreferrer"
                class="mt-1 break-all text-blue-700 hover:underline"
              >
                {{ record.website }}
              </a>
              <p v-else class="mt-1 text-slate-700">Not provided</p>
            </div>

            <div>
              <p class="text-xs text-slate-400">Location</p>
              <p class="mt-1 text-slate-700">
                {{ record.location || "Not provided" }}
              </p>
            </div>

            <div>
              <p class="text-xs text-slate-400">Industry</p>
              <p class="mt-1 text-slate-700">
                {{ record.industry || "Not provided" }}
              </p>
            </div>

            <div v-if="record.rejection_reason">
              <p class="text-xs text-slate-400">Rejection reason</p>
              <p class="mt-1 text-red-700">
                {{ record.rejection_reason }}
              </p>
            </div>
          </div>
        </section>

        <section
          v-if="record.approval_status === 'pending'"
          class="space-y-3 border-t border-slate-200 pt-5"
        >
          <h3 class="font-semibold text-slate-900">Application decision</h3>

          <button
            v-if="!showRejectForm"
            type="button"
            :disabled="loading"
            @click="emit('approve', record)"
            class="w-full rounded-lg bg-emerald-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-emerald-700 disabled:opacity-50"
          >
            {{ loading ? "Processing..." : "Approve company" }}
          </button>

          <div v-if="!showRejectForm">
            <button
              type="button"
              :disabled="loading"
              @click="showRejectForm = true"
              class="w-full rounded-lg border border-red-200 px-4 py-3 text-sm font-semibold text-red-700 hover:bg-red-50 disabled:opacity-50"
            >
              Reject application
            </button>
          </div>

          <div v-else class="space-y-3">
            <label class="block text-sm font-medium text-slate-700">
              Reason for rejection
              <textarea
                v-model="rejectionReason"
                rows="4"
                minlength="5"
                maxlength="2000"
                placeholder="Explain why this company application is rejected..."
                class="mt-2 w-full rounded-lg border border-slate-200 p-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
              />
            </label>

            <p class="text-xs text-slate-400">
              Please enter at least 5 characters.
            </p>

            <div class="flex gap-2">
              <button
                type="button"
                @click="showRejectForm = false"
                class="flex-1 rounded-lg border border-slate-200 px-3 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50"
              >
                Cancel
              </button>

              <button
                type="button"
                :disabled="loading || rejectionReason.trim().length < 5"
                @click="submitRejection"
                class="flex-1 rounded-lg bg-red-600 px-3 py-2.5 text-sm font-semibold text-white hover:bg-red-700 disabled:cursor-not-allowed disabled:opacity-50"
              >
                {{ loading ? "Submitting..." : "Confirm rejection" }}
              </button>
            </div>
          </div>
        </section>
      </template>

      <!-- Job details -->
      <template v-else>
        <section>
          <p
            class="text-xs font-semibold uppercase tracking-wide text-slate-400"
          >
            Job title
          </p>
          <h3 class="mt-2 break-words text-xl font-bold text-slate-900">
            {{ record.title || "Untitled job" }}
          </h3>
          <p class="mt-1 text-sm text-slate-500">
            {{
              record.company?.name ||
              record.company_name ||
              "Company unavailable"
            }}
          </p>
        </section>

        <section class="grid grid-cols-2 gap-3">
          <div class="rounded-lg bg-slate-50 p-3">
            <p class="text-xs text-slate-500">Status</p>
            <p class="mt-1 font-semibold capitalize text-slate-900">
              {{ record.status || "unknown" }}
            </p>
          </div>
          <div class="rounded-lg bg-slate-50 p-3">
            <p class="text-xs text-slate-500">Created</p>
            <p class="mt-1 font-semibold text-slate-900">
              {{ date(record.created_at) }}
            </p>
          </div>
          <div class="rounded-lg bg-slate-50 p-3">
            <p class="text-xs text-slate-500">Employment</p>
            <p class="mt-1 font-semibold capitalize text-slate-900">
              {{ record.employment_type || "—" }}
            </p>
          </div>
          <div class="rounded-lg bg-slate-50 p-3">
            <p class="text-xs text-slate-500">Workplace</p>
            <p class="mt-1 font-semibold capitalize text-slate-900">
              {{ record.workplace_type || "—" }}
            </p>
          </div>
        </section>

        <section class="space-y-3">
          <h3 class="font-semibold text-slate-900">Job information</h3>

          <div class="space-y-3 rounded-lg border border-slate-200 p-4 text-sm">
            <div>
              <p class="text-xs text-slate-400">Category</p>
              <p class="mt-1 text-slate-700">
                {{ record.category?.name || "Not provided" }}
              </p>
            </div>

            <div>
              <p class="text-xs text-slate-400">Location</p>
              <p class="mt-1 text-slate-700">
                {{ record.location || "Not provided" }}
              </p>
            </div>

            <div>
              <p class="text-xs text-slate-400">Description</p>
              <p class="mt-1 whitespace-pre-line text-slate-700">
                {{ record.description || "No description provided." }}
              </p>
            </div>

            <div>
              <p class="text-xs text-slate-400">Responsibilities</p>
              <p class="mt-1 whitespace-pre-line text-slate-700">
                {{ record.responsibilities || "Not provided" }}
              </p>
            </div>

            <div>
              <p class="text-xs text-slate-400">Requirements</p>
              <p class="mt-1 whitespace-pre-line text-slate-700">
                {{ record.requirements || "Not provided" }}
              </p>
            </div>

            <div>
              <p class="text-xs text-slate-400">Closing date</p>
              <p class="mt-1 text-slate-700">
                {{ date(record.closes_at) }}
              </p>
            </div>
          </div>
        </section>

        <section
          v-if="record.status === 'published'"
          class="border-t border-slate-200 pt-5"
        >
          <button
            type="button"
            :disabled="loading"
            @click="emit('close-job', record)"
            class="w-full rounded-lg bg-red-600 px-4 py-3 text-sm font-semibold text-white hover:bg-red-700 disabled:opacity-50"
          >
            {{ loading ? "Processing..." : "Close this job" }}
          </button>
          <p class="mt-2 text-xs text-slate-500">
            Closing removes this job from active public listings. This action
            does not provide an option to reopen it.
          </p>
        </section>

        <p
          v-else-if="record.status === 'closed'"
          class="rounded-lg bg-slate-50 p-4 text-sm text-slate-600"
        >
          This job is already closed. No reopening action is available here.
        </p>
      </template>
    </div>
  </aside>
</template>
