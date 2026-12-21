<script setup>
import { computed } from "vue";

const props = defineProps({
  job: {
    type: Object,
    required: true,
  },
  formattedSalary: {
    type: String,
    required: true,
  },
});

const closingDate = computed(() => {
  if (!props.job.closes_at) return "Not specified";

  return new Date(props.job.closes_at).toLocaleDateString("en-ET", {
    year: "numeric",
    month: "short",
    day: "numeric",
  });
});
</script>

<template>
  <section
    class="space-y-6 rounded-xl border border-slate-200 bg-white p-5 shadow-sm"
  >
    <div>
      <h2 class="text-sm font-bold text-slate-900">Job Overview</h2>

      <div class="mt-5 space-y-5 text-sm">
        <div>
          <span
            class="block text-[10px] font-bold uppercase tracking-wide text-slate-400"
          >
            Role Title
          </span>
          <span class="mt-1 block font-semibold text-slate-900">
            {{ job.title }}
          </span>
        </div>

        <div>
          <span
            class="block text-[10px] font-bold uppercase tracking-wide text-slate-400"
          >
            Employment Type
          </span>
          <span class="mt-1 block font-semibold capitalize text-slate-900">
            {{ job.employment_type?.replaceAll("_", " ") || "Not specified" }}
          </span>
        </div>

        <div>
          <span
            class="block text-[10px] font-bold uppercase tracking-wide text-slate-400"
          >
            Workplace Type
          </span>
          <span class="mt-1 block font-semibold capitalize text-slate-900">
            {{ job.workplace_type?.replaceAll("_", " ") || "Not specified" }}
          </span>
        </div>

        <div>
          <span
            class="block text-[10px] font-bold uppercase tracking-wide text-slate-400"
          >
            Base Salary
          </span>
          <span class="mt-1 block font-semibold text-slate-900">
            {{ formattedSalary }}
          </span>
        </div>

        <div>
          <span
            class="block text-[10px] font-bold uppercase tracking-wide text-slate-400"
          >
            Application Closing Date
          </span>
          <span class="mt-1 block font-semibold text-slate-900">
            {{ closingDate }}
          </span>
        </div>
      </div>
    </div>

    <div class="border-t border-slate-100 pt-4">
      <p class="text-xs leading-5 text-slate-500">
        Review the job requirements and closing date before preparing your
        application.
      </p>
    </div>
  </section>
</template>
