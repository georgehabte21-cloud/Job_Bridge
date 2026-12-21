<script setup>
defineProps({
  counts: {
    type: Object,
    required: true,
  },
});
</script>

<template>
  <div class="grid grid-cols-2 gap-3 md:grid-cols-4">
    <div
      v-for="item in [
        { label: 'All Jobs', value: counts.all, color: 'slate' },
        { label: 'Published', value: counts.published, color: 'blue' },
        { label: 'Drafts', value: counts.draft, color: 'amber' },
        { label: 'Closed', value: counts.closed, color: 'red' },
      ]"
      :key="item.label"
      class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm"
    >
      <p class="text-2xl font-black text-slate-900">{{ item.value }}</p>
      <p class="mt-1 text-xs font-semibold text-slate-500">{{ item.label }}</p>
    </div>
  </div>
</template>
