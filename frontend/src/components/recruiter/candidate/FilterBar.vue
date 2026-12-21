<script setup>
defineProps({
  search: { type: String, default: "" },
  status: { type: String, default: "" },
});

const emit = defineEmits(["update:search", "update:status"]);

function clearFilters() {
  emit("update:search", "");
  emit("update:status", "");
}
</script>

<template>
  <div
    class="flex flex-col gap-3 rounded-xl border border-slate-200 bg-white p-3 sm:flex-row"
  >
    <input
      :value="search"
      @input="emit('update:search', $event.target.value)"
      type="search"
      placeholder="Search by applicant, email, or job..."
      class="min-w-0 flex-1 rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-[#163B72] focus:ring-1 focus:ring-[#163B72]"
    />

    <select
      :value="status"
      @change="emit('update:status', $event.target.value)"
      class="rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm outline-none focus:border-[#163B72]"
    >
      <option value="">All statuses</option>
      <option value="pending">Pending</option>
      <option value="reviewing">Reviewing</option>
      <option value="shortlisted">Shortlisted</option>
      <option value="rejected">Rejected</option>
    </select>

    <button
      type="button"
      @click="clearFilters"
      class="rounded-lg px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100"
    >
      Clear filters
    </button>
  </div>
</template>
