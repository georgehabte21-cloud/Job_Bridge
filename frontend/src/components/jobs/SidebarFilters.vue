<script setup>
import { computed, onMounted } from "vue";
import { useJobStore } from "../../stores/jobStore";

const jobStore = useJobStore();

const workplaceOptions = [
  { label: "Remote", value: "remote" },
  { label: "Hybrid", value: "hybrid" },
  { label: "On-site", value: "onsite" },
];

const categories = computed(() => jobStore.categories);

onMounted(() => {
  jobStore.fetchCategories();
});

async function selectCategory(categoryId, checked) {
  jobStore.filters.category_id = checked ? String(categoryId) : "";
  await jobStore.applyFilters();
}

async function selectWorkplace(value, checked) {
  jobStore.filters.workplace_type = checked ? value : "";
  await jobStore.applyFilters();
}
</script>

<template>
  <div class="bg-white border border-slate-200 rounded-xl p-5 space-y-6">
    <div
      class="flex items-center justify-between border-b border-slate-100 pb-3"
    >
      <span class="text-xs font-bold text-slate-900 uppercase tracking-wider">
        Filters
      </span>
      <button
        type="button"
        class="text-[11px] font-semibold text-slate-400 hover:text-blue-600 transition-colors"
        @click="jobStore.resetFilters()"
      >
        Reset all
      </button>
    </div>

    <div class="space-y-2.5">
      <h4 class="text-xs font-bold text-slate-900">Category</h4>

      <p v-if="jobStore.categoriesLoading" class="text-xs text-slate-400">
        Loading categories...
      </p>

      <p v-else-if="categories.length === 0" class="text-xs text-slate-400">
        No categories available.
      </p>

      <div v-else class="space-y-2">
        <label
          v-for="category in categories"
          :key="category.id"
          class="flex items-center justify-between text-xs text-slate-600 cursor-pointer"
        >
          <span class="flex items-center space-x-2">
            <input
              type="checkbox"
              :checked="
                String(jobStore.filters.category_id) === String(category.id)
              "
              class="rounded border-slate-300 text-blue-600 focus:ring-blue-500 w-3.5 h-3.5"
              @change="selectCategory(category.id, $event.target.checked)"
            />
            <span>{{ category.name }}</span>
          </span>
        </label>
      </div>
    </div>

    <div class="space-y-2.5 border-t border-slate-100 pt-4">
      <h4 class="text-xs font-bold text-slate-900">Work Arrangement</h4>

      <div class="space-y-2">
        <label
          v-for="option in workplaceOptions"
          :key="option.value"
          class="flex items-center justify-between text-xs text-slate-600 cursor-pointer"
        >
          <span class="flex items-center space-x-2">
            <input
              type="checkbox"
              :checked="jobStore.filters.workplace_type === option.value"
              class="rounded border-slate-300 text-blue-600 focus:ring-blue-500 w-3.5 h-3.5"
              @change="selectWorkplace(option.value, $event.target.checked)"
            />
            <span>{{ option.label }}</span>
          </span>
        </label>
      </div>
    </div>

    <div class="bg-slate-900 rounded-xl p-4 text-white space-y-3">
      <div
        class="flex items-center space-x-2 text-xs font-semibold text-blue-400"
      >
        <span>Instant Job Alerts</span>
      </div>
      <p class="text-[11px] text-slate-400 leading-relaxed">
        Receive notifications when matching positions become available.
      </p>
      <button
        type="button"
        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs py-2 rounded-lg transition-colors"
        @click="$router.push('/register')"
      >
        Create an Account
      </button>
    </div>
  </div>
</template>
