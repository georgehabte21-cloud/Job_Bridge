<script setup>
import { ref } from "vue";

defineProps({
  jobs: { type: Array, default: () => [] },
  loading: { type: Boolean, default: false },
  currentPage: { type: Number, default: 1 },
  lastPage: { type: Number, default: 1 },
});

const emit = defineEmits(["edit", "publish", "close", "page", "applicants"]);

const openMenu = ref(null);

const statusClass = (status) => {
  return (
    {
      published: "bg-emerald-50 text-emerald-700",
      draft: "bg-slate-100 text-slate-600",
      closed: "bg-red-50 text-red-700",
    }[status] || "bg-slate-100 text-slate-600"
  );
};

const formatDate = (value) => {
  if (!value) return "—";

  return new Date(value).toLocaleDateString(undefined, {
    year: "numeric",
    month: "short",
    day: "numeric",
  });
};

const label = (status) => (status ? status.replaceAll("_", " ") : "Unknown");
</script>

<template>
  <div>
    <div v-if="loading" class="p-10 text-center text-sm text-slate-500">
      Loading your job listings...
    </div>

    <div v-else-if="jobs.length === 0" class="p-12 text-center">
      <h3 class="font-bold text-slate-800">No job listings found</h3>
      <p class="mt-1 text-sm text-slate-500">
        Create your first job listing to get started.
      </p>
    </div>

    <div v-else class="overflow-x-auto">
      <table class="w-full min-w-[760px] text-left text-sm">
        <thead
          class="bg-slate-50 text-[11px] uppercase tracking-wide text-slate-400"
        >
          <tr>
            <th class="px-5 py-4">Job title</th>
            <th class="px-5 py-4">Status</th>
            <th class="px-5 py-4">Employment</th>
            <th class="px-5 py-4">Created</th>
            <th class="px-5 py-4">Closing date</th>
            <th class="px-5 py-4 text-right">Actions</th>
          </tr>
        </thead>

        <tbody class="divide-y divide-slate-100">
          <tr
            v-for="job in jobs"
            :key="job.id"
            class="transition hover:bg-slate-50"
          >
            <td class="px-5 py-4">
              <p class="font-bold text-slate-900">{{ job.title }}</p>
              <p class="mt-1 text-xs text-slate-400">
                {{ job.category?.name || "Uncategorized" }}
                <span v-if="job.location"> · {{ job.location }}</span>
              </p>
            </td>

            <td class="px-5 py-4">
              <span
                class="inline-flex rounded-full px-2.5 py-1 text-[10px] font-bold capitalize"
                :class="statusClass(job.status)"
              >
                {{ label(job.status) }}
              </span>
            </td>

            <td class="px-5 py-4 text-xs capitalize text-slate-600">
              {{ label(job.employment_type) }}
            </td>

            <td class="px-5 py-4 text-xs text-slate-500">
              {{ formatDate(job.created_at) }}
            </td>

            <td class="px-5 py-4 text-xs text-slate-600">
              {{ formatDate(job.closes_at) }}
            </td>

            <td class="relative px-5 py-4 text-right">
              <button
                @click="openMenu = openMenu === job.id ? null : job.id"
                class="rounded-lg p-2 text-slate-500 hover:bg-slate-100 hover:text-slate-900"
                aria-label="Open job actions"
              >
                <svg viewBox="0 0 24 24" class="h-5 w-5" fill="currentColor">
                  <circle cx="12" cy="5" r="1.8" />
                  <circle cx="12" cy="12" r="1.8" />
                  <circle cx="12" cy="19" r="1.8" />
                </svg>
              </button>

              <div
                v-if="openMenu === job.id"
                class="absolute right-8 top-12 z-20 w-40 rounded-xl border border-slate-200 bg-white p-1 text-left shadow-xl"
              >
                <button
                  @click="
                    openMenu = null;
                    emit('edit', job);
                  "
                  class="w-full rounded-lg px-3 py-2 text-left text-xs font-semibold text-slate-700 hover:bg-slate-50"
                >
                  Edit job
                </button>
                <button
                  @click="
                    openMenu = null;
                    emit('applicants', job);
                  "
                  class="w-full rounded-lg px-3 py-2 text-left text-xs font-semibold text-blue-700 hover:bg-blue-50"
                >
                  View applicants
                </button>

                <button
                  v-if="job.status === 'draft'"
                  @click="
                    openMenu = null;
                    emit('publish', job);
                  "
                  class="w-full rounded-lg px-3 py-2 text-left text-xs font-semibold text-emerald-700 hover:bg-emerald-50"
                >
                  Publish job
                </button>

                <button
                  v-if="job.status !== 'closed'"
                  @click="
                    openMenu = null;
                    emit('close', job);
                  "
                  class="w-full rounded-lg px-3 py-2 text-left text-xs font-semibold text-red-600 hover:bg-red-50"
                >
                  Close job
                </button>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <div
      v-if="lastPage > 1"
      class="flex flex-col gap-3 border-t border-slate-100 bg-slate-50/50 px-5 py-4 sm:flex-row sm:items-center sm:justify-between"
    >
      <p class="text-xs text-slate-500">
        Page {{ currentPage }} of {{ lastPage }}
      </p>

      <div class="flex gap-2">
        <button
          @click="emit('page', currentPage - 1)"
          :disabled="currentPage <= 1"
          class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-600 disabled:cursor-not-allowed disabled:opacity-40"
        >
          Previous
        </button>

        <button
          @click="emit('page', currentPage + 1)"
          :disabled="currentPage >= lastPage"
          class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-600 disabled:cursor-not-allowed disabled:opacity-40"
        >
          Next
        </button>
      </div>
    </div>
  </div>
</template>
