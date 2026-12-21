<script setup>
defineProps({
  statistics: {
    type: Object,
    required: true,
  },
});
</script>

<template>
  <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
    <div
      v-for="card in [
        {
          label: 'Published Jobs',
          value: statistics.published_jobs,
          color: 'blue',
          icon: '💼',
        },
        {
          label: 'Total Applications',
          value: statistics.total_applications,
          color: 'purple',
          icon: '👥',
        },
        {
          label: 'Pending Applications',
          value: statistics.pending_applications,
          color: 'amber',
          icon: '📋',
        },
        {
          label: 'Shortlisted',
          value: statistics.shortlisted_applications,
          color: 'teal',
          icon: '✓',
        },
      ]"
      :key="card.label"
      class="bg-white border border-slate-200 rounded-xl p-4 shadow-sm flex items-center space-x-4"
    >
      <div class="p-2.5 bg-slate-50 text-slate-700 rounded-lg shrink-0 text-xl">
        {{ card.icon }}
      </div>

      <div>
        <span class="text-2xl font-black text-slate-900 block leading-tight">
          {{ card.value ?? 0 }}
        </span>
        <span
          class="text-[10px] text-slate-400 font-bold block uppercase tracking-wide"
        >
          {{ card.label }}
        </span>
      </div>
    </div>
  </div>
</template>
