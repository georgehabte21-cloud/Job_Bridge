<script setup>
defineProps({
  job: {
    type: Object,
    required: true,
  },
});
</script>

<template>
  <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
    <div
      class="rounded-xl border border-slate-200/80 bg-white p-4 text-center shadow-sm"
    >
      <span
        class="block text-[10px] font-bold uppercase tracking-widest text-slate-400"
      >
        Category
      </span>
      <span class="mt-1 block text-sm font-extrabold text-slate-900">
        {{ job.category?.name || "Not specified" }}
      </span>
    </div>

    <div
      class="rounded-xl border border-slate-200/80 bg-white p-4 text-center shadow-sm"
    >
      <span
        class="block text-[10px] font-bold uppercase tracking-widest text-slate-400"
      >
        Employment
      </span>
      <span class="mt-1 block text-sm font-extrabold capitalize text-slate-900">
        {{ job.employment_type?.replaceAll("_", " ") || "Not specified" }}
      </span>
    </div>

    <div
      class="rounded-xl border border-slate-200/80 bg-white p-4 text-center shadow-sm"
    >
      <span
        class="block text-[10px] font-bold uppercase tracking-widest text-slate-400"
      >
        Workplace
      </span>
      <span class="mt-1 block text-sm font-extrabold capitalize text-slate-900">
        {{ job.workplace_type?.replaceAll("_", " ") || "Not specified" }}
      </span>
    </div>

    <div
      class="rounded-xl border border-slate-200/80 bg-white p-4 text-center shadow-sm"
    >
      <span
        class="block text-[10px] font-bold uppercase tracking-widest text-slate-400"
      >
        Location
      </span>
      <span class="mt-1 block text-sm font-extrabold text-slate-900">
        {{ job.location || "Not specified" }}
      </span>
    </div>
  </div>
</template>
