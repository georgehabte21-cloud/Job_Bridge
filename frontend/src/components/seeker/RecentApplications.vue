<script setup>
import { computed, ref } from "vue";

const props = defineProps({
  applications: {
    type: Array,
    default: () => [],
  },
  loading: {
    type: Boolean,
    default: false,
  },
});

const activeFilter = ref("all");

const filters = computed(() => [
  { label: "All", value: "all", count: props.applications.length },
  {
    label: "Pending",
    value: "pending",
    count: props.applications.filter((item) => item.status === "pending")
      .length,
  },
  {
    label: "Reviewing",
    value: "reviewing",
    count: props.applications.filter((item) => item.status === "reviewing")
      .length,
  },
  {
    label: "Shortlisted",
    value: "shortlisted",
    count: props.applications.filter((item) => item.status === "shortlisted")
      .length,
  },
  {
    label: "Rejected",
    value: "rejected",
    count: props.applications.filter((item) => item.status === "rejected")
      .length,
  },
]);

const filteredApplications = computed(() => {
  if (activeFilter.value === "all") return props.applications;

  return props.applications.filter(
    (item) => item.status === activeFilter.value,
  );
});

function formatDate(date) {
  if (!date) return "Date unavailable";

  return new Intl.DateTimeFormat(undefined, {
    year: "numeric",
    month: "short",
    day: "numeric",
  }).format(new Date(date));
}

function statusLabel(status) {
  const labels = {
    pending: "Pending",
    reviewing: "Reviewing",
    shortlisted: "Shortlisted",
    rejected: "Rejected",
  };

  return labels[status] || status || "Unknown";
}

function statusClass(status) {
  const classes = {
    pending: "bg-slate-100 text-slate-700",
    reviewing: "bg-blue-50 text-blue-700",
    shortlisted: "bg-emerald-50 text-emerald-700",
    rejected: "bg-red-50 text-red-700",
  };

  return classes[status] || "bg-slate-100 text-slate-600";
}

function companyInitial(application) {
  return application.job?.company?.name?.charAt(0)?.toUpperCase() || "J";
}
</script>

<template>
  <div class="space-y-4">
    <div
      class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3 border-b border-slate-200 pb-2"
    >
      <h3 class="text-xs font-black text-slate-900 uppercase tracking-wider">
        Recent Applications
      </h3>

      <div class="flex flex-wrap gap-3 text-[11px] font-bold text-slate-400">
        <button
          v-for="filter in filters"
          :key="filter.value"
          type="button"
          :class="
            activeFilter === filter.value
              ? 'text-blue-600'
              : 'hover:text-slate-700'
          "
          @click="activeFilter = filter.value"
        >
          {{ filter.label }} ({{ filter.count }})
        </button>
      </div>
    </div>

    <div
      v-if="loading"
      class="bg-white border border-slate-200 rounded-xl p-6 text-sm text-slate-500"
    >
      Loading your applications...
    </div>

    <div
      v-else-if="filteredApplications.length === 0"
      class="bg-white border border-slate-200 rounded-xl p-8 text-center"
    >
      <h4 class="text-sm font-bold text-slate-800">No applications found</h4>
      <p class="text-xs text-slate-500 mt-1">
        Your applications will appear here after you apply for a job.
      </p>
    </div>

    <div v-else class="space-y-3">
      <div
        v-for="item in filteredApplications"
        :key="item.id"
        class="bg-white border border-slate-200 rounded-xl p-4 flex flex-col sm:flex-row justify-between sm:items-center gap-4 hover:border-slate-300 transition-all shadow-sm"
      >
        <div class="flex items-start space-x-4 text-xs font-semibold min-w-0">
          <div
            class="w-10 h-10 rounded-lg flex items-center justify-center bg-blue-50 text-blue-700 font-black text-sm shrink-0"
          >
            {{ companyInitial(item) }}
          </div>

          <div class="min-w-0">
            <h4 class="text-slate-900 font-black text-sm leading-tight">
              {{ item.job?.title || "Job listing unavailable" }}
            </h4>

            <div
              class="flex items-center flex-wrap gap-x-2 text-[11px] text-slate-400 font-normal mt-1"
            >
              <span class="font-bold text-slate-700">
                {{ item.job?.company?.name || "Company unavailable" }}
              </span>

              <span v-if="item.job?.location">•</span>
              <span>{{ item.job?.location }}</span>
            </div>
          </div>
        </div>

        <div
          class="flex items-center gap-4 self-end sm:self-auto shrink-0 text-right text-xs font-bold"
        >
          <div>
            <span
              :class="[
                statusClass(item.status),
                'text-[9px] font-bold uppercase tracking-wider px-2 py-1 rounded inline-block',
              ]"
            >
              {{ statusLabel(item.status) }}
            </span>

            <span class="text-[10px] text-slate-400 font-normal block mt-1">
              Applied {{ formatDate(item.applied_at) }}
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
