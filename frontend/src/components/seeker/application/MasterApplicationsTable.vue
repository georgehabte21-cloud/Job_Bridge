<script setup>
defineProps({
  applications: {
    type: Array,
    default: () => [],
  },
  pagination: {
    type: Object,
    required: true,
  },
});

const emit = defineEmits(["change-page"]);

function formatDate(date) {
  if (!date) return "Not available";

  return new Date(date).toLocaleDateString("en-US", {
    year: "numeric",
    month: "short",
    day: "numeric",
  });
}

function statusLabel(status) {
  const labels = {
    pending: "Pending",
    reviewing: "Under Review",
    shortlisted: "Shortlisted",
    rejected: "Rejected",
  };

  return labels[status] || status;
}

function statusStyle(status) {
  const styles = {
    pending: "bg-amber-50 text-amber-700 border-amber-100",
    reviewing: "bg-blue-50 text-blue-700 border-blue-100",
    shortlisted: "bg-purple-50 text-purple-700 border-purple-100",
    rejected: "bg-red-50 text-red-700 border-red-100",
  };

  return styles[status] || "bg-slate-50 text-slate-600 border-slate-200";
}
</script>

<template>
  <div class="overflow-x-auto">
    <table class="w-full text-left border-collapse text-xs">
      <thead>
        <tr
          class="border-b border-slate-200 text-slate-400 font-bold uppercase tracking-wider bg-slate-50/30"
        >
          <th class="p-4 pl-6">Job Title</th>
          <th class="p-4">Company & Location</th>
          <th class="p-4">Applied</th>
          <th class="p-4">Current Status</th>
          <th class="p-4">Employment Type</th>
        </tr>
      </thead>

      <tbody
        class="divide-y divide-slate-100 text-slate-600 font-medium leading-relaxed"
      >
        <tr
          v-for="record in applications"
          :key="record.id"
          class="hover:bg-slate-50/40 transition-colors"
        >
          <td class="p-4 pl-6">
            <span class="text-slate-900 font-black block text-sm">
              {{ record.job?.title || "Job title unavailable" }}
            </span>
            <span class="text-[10px] text-slate-400 block mt-1">
              {{ record.job?.category || "Uncategorized" }}
            </span>
          </td>

          <td class="p-4">
            <span class="font-bold text-slate-900 block">
              {{ record.job?.company?.name || "Company unavailable" }}
            </span>
            <span class="text-[10px] text-slate-400 block mt-1">
              {{ record.job?.location || "Location not specified" }}
            </span>
          </td>

          <td class="p-4 whitespace-nowrap">
            <span class="text-slate-800 font-bold">
              {{ formatDate(record.applied_at) }}
            </span>
          </td>

          <td class="p-4 whitespace-nowrap">
            <span
              :class="statusStyle(record.status)"
              class="text-[9px] font-black uppercase tracking-wider px-2 py-1 rounded border inline-flex items-center"
            >
              {{ statusLabel(record.status) }}
            </span>
          </td>

          <td class="p-4">
            {{ record.job?.employment_type || "Not specified" }}
          </td>
        </tr>

        <tr v-if="!applications.length">
          <td colspan="5" class="p-10 text-center text-slate-400">
            No applications found.
          </td>
        </tr>
      </tbody>
    </table>

    <div
      class="p-4 border-t border-slate-200 bg-slate-50/40 flex flex-wrap items-center justify-between gap-3 text-slate-500 font-bold text-[11px]"
    >
      <span>
        Page {{ pagination.current_page }} of {{ pagination.last_page }} ·
        {{ pagination.total }} total applications
      </span>

      <div class="flex items-center gap-2">
        <button
          @click="emit('change-page', pagination.current_page - 1)"
          :disabled="pagination.current_page <= 1"
          class="px-3 py-1.5 rounded border border-slate-200 bg-white disabled:opacity-40"
        >
          Previous
        </button>

        <button
          @click="emit('change-page', pagination.current_page + 1)"
          :disabled="pagination.current_page >= pagination.last_page"
          class="px-3 py-1.5 rounded border border-slate-200 bg-white disabled:opacity-40"
        >
          Next
        </button>
      </div>
    </div>
  </div>
</template>
