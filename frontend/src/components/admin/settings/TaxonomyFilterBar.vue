<script setup>
import { computed, ref, watch } from "vue";

const emit = defineEmits(["filter-change"]);

const search = ref("");
const status = ref("all");
const searchTimer = ref(null);

const filters = computed(() => ({
  search: search.value.trim(),
  status: status.value,
}));

watch(
  filters,
  (value) => {
    emit("filter-change", value);
  },
  { deep: true },
);

const activeFilters = computed(() => {
  const active = [];

  if (search.value.trim()) {
    active.push({
      key: "search",
      label: `Search: ${search.value.trim()}`,
    });
  }

  if (status.value !== "all") {
    active.push({
      key: "status",
      label: `Status: ${status.value === "active" ? "Active" : "Inactive"}`,
    });
  }

  return active;
});

function clearFilter(key) {
  if (key === "search") search.value = "";
  if (key === "status") status.value = "all";
}

function clearAllFilters() {
  search.value = "";
  status.value = "all";
}
</script>

<template>
  <div class="space-y-3 border-b border-slate-200 bg-slate-50/50 p-4">
    <div
      class="flex flex-wrap gap-4 border-b border-slate-100 pb-2.5 text-xs font-bold"
    >
      <span class="border-b-2 border-blue-600 pb-2 text-blue-600">
        Job Categories
      </span>
    </div>

    <div class="flex flex-col items-center gap-3 pt-1 text-xs sm:flex-row">
      <div
        class="flex w-full items-center rounded-lg border border-slate-200 bg-white px-3 py-2 sm:max-w-md"
      >
        <svg
          class="mr-2 h-4 w-4 shrink-0 text-slate-400"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="m21 21-6-6m2-5a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z"
          />
        </svg>

        <input
          v-model="search"
          type="search"
          placeholder="Search by category name, slug, or description..."
          class="w-full bg-transparent text-slate-800 outline-none"
        />
      </div>

      <div class="ml-auto flex w-full justify-end sm:w-auto">
        <select
          v-model="status"
          class="w-full cursor-pointer rounded-lg border border-slate-200 bg-white px-3 py-2 font-semibold text-slate-600 outline-none sm:w-auto"
          aria-label="Filter categories by status"
        >
          <option value="all">All statuses</option>
          <option value="active">Active</option>
          <option value="inactive">Inactive</option>
        </select>
      </div>
    </div>

    <div
      v-if="activeFilters.length"
      class="flex flex-wrap items-center gap-1.5 pt-1.5 text-[11px] font-medium"
    >
      <span
        class="mr-1 text-[10px] font-bold uppercase tracking-wider text-slate-400"
      >
        Active filters:
      </span>

      <span
        v-for="filter in activeFilters"
        :key="filter.key"
        class="flex items-center gap-1 rounded border border-blue-100 bg-blue-50 px-2 py-1 text-blue-700"
      >
        {{ filter.label }}

        <button
          type="button"
          class="font-bold hover:text-blue-900"
          :aria-label="`Remove ${filter.label} filter`"
          @click="clearFilter(filter.key)"
        >
          &times;
        </button>
      </span>

      <button
        type="button"
        class="ml-1 text-[10px] font-semibold text-slate-500 hover:text-slate-800"
        @click="clearAllFilters"
      >
        Clear all
      </button>
    </div>
  </div>
</template>
