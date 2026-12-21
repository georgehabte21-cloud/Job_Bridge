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

const companyInitials = computed(() => {
  const name = props.job.company_name || "Company";

  return name
    .split(/\s+/)
    .filter(Boolean)
    .slice(0, 2)
    .map((part) => part[0].toUpperCase())
    .join("");
});

const publishedDate = computed(() => {
  if (!props.job.published_at) return "";

  return new Date(props.job.published_at).toLocaleDateString("en-ET", {
    year: "numeric",
    month: "short",
    day: "numeric",
  });
});
</script>

<template>
  <section
    class="flex flex-col items-start justify-between gap-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:flex-row sm:items-center"
  >
    <div class="flex min-w-0 items-start gap-4">
      <div
        class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-[#0B2545] text-lg font-bold text-white shadow-inner"
      >
        {{ companyInitials }}
      </div>

      <div class="min-w-0 space-y-2">
        <p class="text-xs font-medium text-slate-500">
          {{ job.company_name || "Company not specified" }}
        </p>

        <h1
          class="break-words text-2xl font-extrabold tracking-tight text-slate-900"
        >
          {{ job.title }}
        </h1>

        <div class="flex flex-wrap gap-2 text-xs">
          <span
            v-if="job.category?.name"
            class="rounded border border-blue-100 bg-blue-50 px-2 py-1 font-semibold text-blue-700"
          >
            {{ job.category.name }}
          </span>

          <span
            v-if="job.employment_type"
            class="rounded border border-slate-200 bg-slate-100 px-2 py-1 font-semibold text-slate-600"
          >
            {{ job.employment_type.replaceAll("_", " ") }}
          </span>

          <span
            v-if="job.workplace_type"
            class="rounded border border-teal-100 bg-teal-50 px-2 py-1 font-semibold text-teal-700"
          >
            {{ job.workplace_type.replaceAll("_", " ") }}
          </span>
        </div>

        <p class="text-xs text-slate-500">
          <span v-if="job.location">{{ job.location }}</span>
          <span v-if="job.location && publishedDate"> · </span>
          <span v-if="publishedDate">Published {{ publishedDate }}</span>
        </p>

        <p class="text-sm font-bold text-slate-800">
          {{ formattedSalary }}
        </p>
      </div>
    </div>
  </section>
</template>
