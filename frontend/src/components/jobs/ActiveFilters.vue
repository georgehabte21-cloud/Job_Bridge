<script setup>
import { computed } from "vue";
import { useJobStore } from "../../stores/jobStore";

const jobStore = useJobStore();

const activeFilters = computed(() => {
  const filters = jobStore.filters;
  const selectedCategory = jobStore.categories.find(
    (category) => String(category.id) === String(filters.category_id),
  );

  const items = [];

  if (filters.search) {
    items.push({ key: "search", label: filters.search });
  }

  if (filters.location) {
    items.push({ key: "location", label: filters.location });
  }

  if (filters.category_id) {
    items.push({
      key: "category_id",
      label: selectedCategory?.name || "Category",
    });
  }

  if (filters.workplace_type) {
    items.push({
      key: "workplace_type",
      label: filters.workplace_type,
    });
  }

  if (filters.employment_type) {
    items.push({
      key: "employment_type",
      label: filters.employment_type,
    });
  }

  if (filters.salary_min) {
    items.push({
      key: "salary_min",
      label: `Minimum salary: ${filters.salary_min}`,
    });
  }

  if (filters.salary_max) {
    items.push({
      key: "salary_max",
      label: `Maximum salary: ${filters.salary_max}`,
    });
  }

  return items;
});
</script>

<template>
  <div
    v-if="activeFilters.length"
    class="flex flex-wrap items-center gap-1.5 mt-1.5"
  >
    <span
      class="text-[10px] uppercase font-bold text-slate-400 tracking-wider mr-1"
    >
      Active:
    </span>

    <div
      v-for="item in activeFilters"
      :key="item.key"
      class="inline-flex items-center space-x-1 bg-blue-50 border border-blue-100 text-blue-700 px-2 py-0.5 rounded text-xs font-medium"
    >
      <span>{{ item.label }}</span>
      <button
        type="button"
        class="hover:text-blue-900"
        :aria-label="`Remove ${item.label} filter`"
        @click="jobStore.removeFilter(item.key)"
      >
        <svg
          class="w-3 h-3"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M6 18L18 6M6 6l12 12"
          />
        </svg>
      </button>
    </div>

    <button
      type="button"
      class="text-[10px] text-slate-500 hover:text-blue-600 ml-1"
      @click="jobStore.resetFilters()"
    >
      Clear all
    </button>
  </div>
</template>
