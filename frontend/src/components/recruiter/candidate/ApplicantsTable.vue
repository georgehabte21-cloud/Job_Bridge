<script setup>
import { ref } from "vue";

defineProps({
  candidates: {
    type: Array,
    default: () => [],
  },
  loading: {
    type: Boolean,
    default: false,
  },
});

const emit = defineEmits(["view-profile", "download-cv", "update-status"]);
const openMenuId = ref(null);

function formatDate(value) {
  if (!value) return "—";

  const date = new Date(value);

  if (Number.isNaN(date.getTime())) return "—";

  return date.toLocaleDateString();
}

function statusClass(status) {
  const classes = {
    pending: "bg-amber-50 text-amber-700",
    reviewing: "bg-blue-50 text-blue-700",
    shortlisted: "bg-emerald-50 text-emerald-700",
    rejected: "bg-red-50 text-red-700",
  };

  return classes[status] || "bg-slate-100 text-slate-600";
}

function statusLabel(status) {
  if (!status) return "Unknown";

  return status.charAt(0).toUpperCase() + status.slice(1);
}
</script>

<template>
  <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
    <div class="overflow-x-auto">
      <table class="w-full min-w-[650px] table-fixed text-left text-sm">
        <thead
          class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500"
        >
          <tr>
            <th class="w-[25%] px-3 py-3 font-semibold">Applicant</th>
            <th class="w-[23%] px-3 py-3 font-semibold">Job</th>
            <th class="w-[20%] px-3 py-3 font-semibold">Email</th>
            <th class="w-[13%] px-3 py-3 font-semibold">Applied</th>
            <th class="w-[12%] px-3 py-3 font-semibold">Status</th>
            <th class="w-[7%] px-2 py-3 text-center font-semibold">Actions</th>
          </tr>
        </thead>

        <tbody class="divide-y divide-slate-100">
          <tr v-if="loading">
            <td colspan="6" class="px-3 py-10 text-center text-slate-500">
              Loading applicants...
            </td>
          </tr>

          <tr v-else-if="candidates.length === 0">
            <td colspan="6" class="px-3 py-10 text-center text-slate-500">
              No applicants found.
            </td>
          </tr>

          <tr
            v-for="candidate in candidates"
            :key="candidate.id"
            class="hover:bg-slate-50"
          >
            <td class="px-3 py-3">
              <button
                type="button"
                @click="emit('view-profile', candidate)"
                class="block max-w-full truncate font-semibold text-[#163B72] hover:underline"
              >
                {{ candidate.applicantName }}
              </button>
            </td>

            <td class="px-3 py-3">
              <p class="truncate font-medium text-slate-700">
                {{ candidate.jobTitle }}
              </p>
              <p class="truncate text-xs text-slate-400">
                {{ candidate.companyName }}
              </p>
            </td>

            <td class="px-3 py-3">
              <span
                class="block truncate text-slate-600"
                :title="candidate.email"
              >
                {{ candidate.email }}
              </span>
            </td>

            <td class="px-3 py-3 whitespace-nowrap text-slate-500">
              {{ formatDate(candidate.appliedAt) }}
            </td>

            <td class="px-3 py-3">
              <span
                class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold"
                :class="statusClass(candidate.status)"
              >
                {{ statusLabel(candidate.status) }}
              </span>
            </td>

            <td class="relative px-2 py-3 text-center">
              <button
                type="button"
                @click="
                  openMenuId = openMenuId === candidate.id ? null : candidate.id
                "
                class="rounded-md p-1.5 text-slate-500 hover:bg-slate-100"
                aria-label="Applicant actions"
              >
                <svg
                  class="h-5 w-5"
                  viewBox="0 0 24 24"
                  fill="currentColor"
                  aria-hidden="true"
                >
                  <circle cx="12" cy="5" r="1.8" />
                  <circle cx="12" cy="12" r="1.8" />
                  <circle cx="12" cy="19" r="1.8" />
                </svg>
              </button>

              <div
                v-if="openMenuId === candidate.id"
                class="absolute right-2 top-10 z-20 w-40 rounded-lg border border-slate-200 bg-white p-1 text-left shadow-lg"
              >
                <button
                  type="button"
                  @click="
                    openMenuId = null;
                    emit('view-profile', candidate);
                  "
                  class="w-full rounded-md px-3 py-2 text-left text-sm text-slate-700 hover:bg-slate-50"
                >
                  View profile
                </button>

                <button
                  type="button"
                  @click="
                    openMenuId = null;
                    emit('download-cv', candidate);
                  "
                  :disabled="!candidate.cvOriginalName"
                  class="w-full rounded-md px-3 py-2 text-left text-sm text-slate-700 hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-40"
                >
                  Download CV
                </button>
                <div class="my-1 border-t border-slate-100"></div>

                <button
                  v-for="status in ['reviewing', 'shortlisted', 'rejected']"
                  :key="status"
                  type="button"
                  :disabled="candidate.status === status"
                  @click="
                    openMenuId = null;
                    emit('update-status', { applicant: candidate, status });
                  "
                  class="w-full rounded-md px-3 py-2 text-left text-sm text-slate-700 hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-40"
                >
                  Mark as {{ status.charAt(0).toUpperCase() + status.slice(1) }}
                </button>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>
