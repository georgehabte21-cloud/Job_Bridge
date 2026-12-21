<script setup>
import { computed } from "vue";

const props = defineProps({
  applications: {
    type: Array,
    default: () => [],
  },
  search: {
    type: String,
    default: "",
  },
  selectedStatus: {
    type: String,
    default: "all",
  },
});

const emit = defineEmits(["update:search", "update:selected-status"]);

const filters = [
  { label: "All", value: "all" },
  { label: "Pending", value: "pending" },
  { label: "Reviewing", value: "reviewing" },
  { label: "Shortlisted", value: "shortlisted" },
  { label: "Rejected", value: "rejected" },
];

const counts = computed(() => {
  const result = { all: props.applications.length };

  filters.forEach((filter) => {
    if (filter.value !== "all") {
      result[filter.value] = props.applications.filter(
        (item) => item.status === filter.value,
      ).length;
    }
  });

  return result;
});
</script>

<template>
  <div class="p-4 border-b border-slate-200 bg-slate-50/60 space-y-3">
    <div
      class="flex flex-wrap gap-4 text-xs font-bold border-b border-slate-100"
    >
      <button
        v-for="filter in filters"
        :key="filter.value"
        @click="emit('update:selected-status', filter.value)"
        :class="
          selectedStatus === filter.value
            ? 'text-blue-600 border-b-2 border-blue-600'
            : 'text-slate-400 hover:text-slate-700'
        "
        class="pb-2 transition-colors"
      >
        {{ filter.label }} ({{ counts[filter.value] || 0 }})
      </button>
    </div>

    <div
      class="flex flex-col sm:flex-row gap-2.5 items-center pt-1 text-xs font-semibold"
    >
      <div
        class="w-full sm:max-w-xs flex items-center bg-white border border-slate-200 rounded-lg px-2.5 py-2"
      >
        <input
          :value="search"
          @input="emit('update:search', $event.target.value)"
          type="text"
          placeholder="Search by job title, company, or location..."
          class="w-full focus:outline-none text-slate-800 bg-transparent text-[11px]"
        />
      </div>
    </div>
  </div>
</template>
