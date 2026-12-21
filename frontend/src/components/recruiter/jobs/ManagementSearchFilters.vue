<script setup>
import { computed } from "vue";

const props = defineProps({
  counts: { type: Object, required: true },
  search: { type: String, default: "" },
  selectedStatus: { type: String, default: "all" },
  selectedType: { type: String, default: "all" },
});

const emit = defineEmits([
  "update:search",
  "update:selectedStatus",
  "update:selectedType",
]);

const tabs = computed(() => [
  { label: "All", value: "all", count: props.counts.all },
  { label: "Published", value: "published", count: props.counts.published },
  { label: "Drafts", value: "draft", count: props.counts.draft },
  { label: "Closed", value: "closed", count: props.counts.closed },
]);
</script>

<template>
  <div class="space-y-4 border-b border-slate-200 bg-slate-50/70 p-4">
    <div class="flex flex-wrap gap-4 border-b border-slate-200">
      <button
        v-for="tab in tabs"
        :key="tab.value"
        @click="emit('update:selectedStatus', tab.value)"
        class="border-b-2 pb-3 text-xs font-bold transition"
        :class="
          selectedStatus === tab.value
            ? 'border-blue-600 text-blue-700'
            : 'border-transparent text-slate-500 hover:text-slate-800'
        "
      >
        {{ tab.label }}
        <span class="ml-1 text-slate-400">{{ tab.count }}</span>
      </button>
    </div>

    <div class="flex flex-col gap-3 sm:flex-row">
      <input
        :value="search"
        @input="emit('update:search', $event.target.value)"
        type="search"
        placeholder="Search jobs by title, location or keyword..."
        class="min-w-0 flex-1 rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
      />

      <select
        :value="selectedType"
        @change="emit('update:selectedType', $event.target.value)"
        class="rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-600 outline-none focus:border-blue-500"
      >
        <option value="all">All Employment Types</option>
        <option value="full_time">Full-time</option>
        <option value="part_time">Part-time</option>
        <option value="contract">Contract</option>
        <option value="internship">Internship</option>
        <option value="temporary">Temporary</option>
      </select>
    </div>
  </div>
</template>