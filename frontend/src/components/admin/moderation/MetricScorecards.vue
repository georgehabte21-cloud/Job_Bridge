<script setup>
import { computed } from "vue";

const props = defineProps({
  companyCount: {
    type: Number,
    default: 0,
  },
  jobCounts: {
    type: Object,
    default: () => ({
      draft: 0,
      published: 0,
      closed: 0,
    }),
  },
});

const cards = computed(() => [
  {
    label: "Pending companies",
    value: props.companyCount,
    description: "Applications awaiting review",
  },
  {
    label: "Draft jobs",
    value: props.jobCounts.draft || 0,
    description: "Not publicly published",
  },
  {
    label: "Published jobs",
    value: props.jobCounts.published || 0,
    description: "Currently published",
  },
  {
    label: "Closed jobs",
    value: props.jobCounts.closed || 0,
    description: "No longer active",
  },
]);
</script>

<template>
  <section class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
    <article
      v-for="card in cards"
      :key="card.label"
      class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm"
    >
      <p class="text-sm font-medium text-slate-500">
        {{ card.label }}
      </p>
      <p class="mt-2 text-3xl font-bold tracking-tight text-slate-900">
        {{ card.value }}
      </p>
      <p class="mt-1 text-xs text-slate-400">
        {{ card.description }}
      </p>
    </article>
  </section>
</template>
