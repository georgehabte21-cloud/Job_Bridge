<script setup>
defineProps({
  metrics: {
    type: Object,
    required: true,
  },
});
</script>

<template>
  <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
    <div
      class="bg-white border border-slate-200 rounded-xl p-4 shadow-sm min-w-0"
    >
      <span
        class="text-[10px] font-bold text-slate-400 block uppercase tracking-wider"
      >
        Total Applications
      </span>
      <span class="text-xl font-black text-slate-900 block mt-2">
        {{ metrics.total }}
      </span>
    </div>

    <div
      class="bg-white border border-slate-200 rounded-xl p-4 shadow-sm min-w-0"
    >
      <span
        class="text-[10px] font-bold text-slate-400 block uppercase tracking-wider"
      >
        Pending
      </span>
      <span class="text-xl font-black text-slate-900 block mt-2">
        {{ metrics.pending }}
      </span>
    </div>

    <div
      class="bg-white border border-slate-200 rounded-xl p-4 shadow-sm min-w-0"
    >
      <span
        class="text-[10px] font-bold text-slate-400 block uppercase tracking-wider"
      >
        Under Review
      </span>
      <span class="text-xl font-black text-slate-900 block mt-2">
        {{ metrics.reviewing }}
      </span>
    </div>

    <div
      class="bg-white border border-slate-200 rounded-xl p-4 shadow-sm min-w-0"
    >
      <span
        class="text-[10px] font-bold text-slate-400 block uppercase tracking-wider"
      >
        Shortlisted
      </span>
      <span class="text-xl font-black text-slate-900 block mt-2">
        {{ metrics.shortlisted }}
      </span>
    </div>
  </div>
</template>
