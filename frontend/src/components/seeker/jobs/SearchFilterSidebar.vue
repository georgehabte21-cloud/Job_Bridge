<script setup>
import { useJobStore } from "@/stores/jobStore";

const jobStore = useJobStore();

function setEmploymentType(value) {
  jobStore.filters.employment_type = value;
  jobStore.applyFilters();
}

function setWorkplaceType(value) {
  jobStore.filters.workplace_type = value;
  jobStore.applyFilters();
}

function setCategory(value) {
  jobStore.filters.category_id = value;
  jobStore.applyFilters();
}

function clearFilters() {
  jobStore.resetFilters();
}
</script>

<template>
  <div
    class="bg-white border border-slate-200 rounded-xl p-5 space-y-6 shadow-sm"
  >
    <div class="flex items-center justify-between border-b pb-3">
      <span class="text-xs font-black text-slate-900 uppercase tracking-wider">
        Filter By
      </span>

      <button
        @click="clearFilters"
        class="text-[11px] font-bold text-blue-600 hover:text-blue-800"
      >
        Clear All
      </button>
    </div>

    <!-- Categories -->
    <div class="space-y-3">
      <h4 class="text-xs font-black uppercase tracking-wider text-slate-800">
        Job Category
      </h4>

      <label
        class="flex items-center gap-2 text-xs text-slate-600 cursor-pointer"
      >
        <input
          type="radio"
          name="category"
          :checked="!jobStore.filters.category_id"
          @change="setCategory('')"
        />
        All categories
      </label>

      <label
        v-for="category in jobStore.categories"
        :key="category.id"
        class="flex items-center gap-2 text-xs text-slate-600 cursor-pointer"
      >
        <input
          type="radio"
          name="category"
          :checked="
            String(jobStore.filters.category_id) === String(category.id)
          "
          @change="setCategory(category.id)"
        />
        {{ category.name }}
      </label>

      <p v-if="!jobStore.categories.length" class="text-xs text-slate-400">
        No categories available.
      </p>
    </div>

    <!-- Employment type -->
    <div class="space-y-3 border-t pt-4">
      <h4 class="text-xs font-black uppercase tracking-wider text-slate-800">
        Employment Type
      </h4>

      <label
        v-for="type in [
          'full_time',
          'part_time',
          'contract',
          'internship',
          'temporary',
        ]"
        :key="type"
        class="flex items-center gap-2 text-xs text-slate-600 cursor-pointer"
      >
        <input
          type="radio"
          name="employment"
          :checked="jobStore.filters.employment_type === type"
          @change="setEmploymentType(type)"
        />
        {{ type.replace("_", " ") }}
      </label>

      <label
        class="flex items-center gap-2 text-xs text-slate-600 cursor-pointer"
      >
        <input
          type="radio"
          name="employment"
          :checked="!jobStore.filters.employment_type"
          @change="setEmploymentType('')"
        />
        All employment types
      </label>
    </div>

    <!-- Workplace -->
    <div class="space-y-3 border-t pt-4">
      <h4 class="text-xs font-black uppercase tracking-wider text-slate-800">
        Workplace Type
      </h4>

      <label
        v-for="type in ['remote', 'hybrid', 'onsite']"
        :key="type"
        class="flex items-center gap-2 text-xs text-slate-600 cursor-pointer"
      >
        <input
          type="radio"
          name="workplace"
          :checked="jobStore.filters.workplace_type === type"
          @change="setWorkplaceType(type)"
        />
        {{ type }}
      </label>

      <label
        class="flex items-center gap-2 text-xs text-slate-600 cursor-pointer"
      >
        <input
          type="radio"
          name="workplace"
          :checked="!jobStore.filters.workplace_type"
          @change="setWorkplaceType('')"
        />
        All workplace types
      </label>
    </div>
  </div>
</template>

