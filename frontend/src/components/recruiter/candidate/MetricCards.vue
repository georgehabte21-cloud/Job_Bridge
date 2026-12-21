<script setup>
defineProps({
  counts: {
    type: Object,
    default: () => ({
      total: 0,
      pending: 0,
      reviewing: 0,
      shortlisted: 0,
    }),
  },
});
</script>

<template>
  <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
    <div class="rounded-xl border border-slate-200 bg-white p-4">
      <p class="text-sm text-slate-500">Total applicants</p>
      <p class="mt-2 text-2xl font-bold text-slate-900">{{ counts.total }}</p>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-4">
      <p class="text-sm text-slate-500">Pending</p>
      <p class="mt-2 text-2xl font-bold text-amber-600">{{ counts.pending }}</p>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-4">
      <p class="text-sm text-slate-500">Reviewing</p>
      <p class="mt-2 text-2xl font-bold text-blue-600">
        {{ counts.reviewing }}
      </p>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-4">
      <p class="text-sm text-slate-500">Shortlisted</p>
      <p class="mt-2 text-2xl font-bold text-emerald-600">
        {{ counts.shortlisted }}
      </p>
    </div>
  </div>
</template>
