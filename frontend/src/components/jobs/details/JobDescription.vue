<script setup>
import { computed } from "vue";

const props = defineProps({
  job: {
    type: Object,
    required: true,
  },
});

function splitText(value) {
  if (!value) return [];

  return value
    .split(/\r?\n/)
    .map((line) => line.replace(/^\s*[-•*]\s*/, "").trim())
    .filter(Boolean);
}

const responsibilities = computed(() => splitText(props.job.responsibilities));

const requirements = computed(() => splitText(props.job.requirements));
</script>

<template>
  <section
    class="space-y-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm"
  >
    <div class="space-y-2">
      <span
        class="block text-[10px] font-bold uppercase tracking-widest text-slate-400"
      >
        Role Summary
      </span>

      <h2 class="text-lg font-bold text-slate-900">About the Role</h2>

      <p
        v-if="job.description"
        class="whitespace-pre-line text-sm leading-7 text-slate-600"
      >
        {{ job.description }}
      </p>

      <p v-else class="text-sm text-slate-500">
        No job description has been provided.
      </p>
    </div>

    <div class="space-y-3 border-t border-slate-100 pt-5">
      <h3 class="flex items-center text-sm font-bold text-slate-900">
        <svg
          class="mr-2 h-4 w-4 text-[#0B2545]"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2"
          />
        </svg>
        Key Responsibilities
      </h3>

      <ul
        v-if="responsibilities.length"
        class="space-y-3 text-sm text-slate-600"
      >
        <li
          v-for="(item, index) in responsibilities"
          :key="index"
          class="flex items-start gap-2"
        >
          <span class="mt-0.5 font-bold text-teal-600">✓</span>
          <span>{{ item }}</span>
        </li>
      </ul>

      <p v-else class="text-sm text-slate-500">
        No responsibilities have been specified.
      </p>
    </div>

    <div class="space-y-3 border-t border-slate-100 pt-5">
      <h3 class="flex items-center text-sm font-bold text-slate-900">
        <svg
          class="mr-2 h-4 w-4 text-blue-600"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
          />
        </svg>
        Requirements
      </h3>

      <ul v-if="requirements.length" class="space-y-3 text-sm text-slate-600">
        <li
          v-for="(item, index) in requirements"
          :key="index"
          class="flex items-start gap-2"
        >
          <span class="mt-0.5 font-bold text-blue-600">•</span>
          <span>{{ item }}</span>
        </li>
      </ul>

      <p v-else class="text-sm text-slate-500">
        No requirements have been specified.
      </p>
    </div>
  </section>
</template>
