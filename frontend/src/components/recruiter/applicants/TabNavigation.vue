<script setup>
defineProps({
  application: {
    type: Object,
    required: true,
  },
});
</script>

<template>
  <div
    class="flex flex-wrap gap-2 border-b border-slate-200 pb-1 text-xs font-bold text-slate-500"
  >
    <button
      type="button"
      class="relative -mb-px flex items-center gap-1.5 rounded-t-xl border border-b-transparent border-slate-200 bg-white px-4 py-2.5 text-blue-600 shadow-sm"
    >
      Resume & Documents
    </button>

    <button
      type="button"
      disabled
      title="Applicant experience data is not available from the current API."
      class="flex cursor-not-allowed items-center gap-1.5 rounded-t-xl px-4 py-2.5 opacity-50"
    >
      Experience & Background
    </button>

    <button
      type="button"
      disabled
      title="Evaluation data is not available yet."
      class="flex cursor-not-allowed items-center gap-1.5 rounded-t-xl px-4 py-2.5 opacity-50"
    >
      Scorecard & Evaluation
    </button>

    <button
      type="button"
      disabled
      title="Pre-screening answers are not available yet."
      class="flex cursor-not-allowed items-center gap-1.5 rounded-t-xl px-4 py-2.5 opacity-50"
    >
      Pre-screening Q&A
    </button>
  </div>
</template>
