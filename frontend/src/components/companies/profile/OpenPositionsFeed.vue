<script setup>
import { RouterLink } from "vue-router";

defineProps({
  jobs: {
    type: Array,
    default: () => [],
  },
});
</script>

<template>
  <section id="open-positions" class="scroll-mt-24 space-y-4">
    <div>
      <h2 class="flex items-center text-lg font-bold text-slate-900">
        <span class="mr-2 font-black text-blue-600">I</span>
        Open Positions
      </h2>

      <p class="mt-1 text-sm text-slate-500">
        Published vacancies currently available at this company.
      </p>
    </div>

    <div
      v-if="jobs.length === 0"
      class="rounded-xl border border-slate-200 bg-white p-8 text-center shadow-sm"
    >
      <h3 class="font-semibold text-slate-800">No open positions</h3>
      <p class="mt-2 text-sm text-slate-500">
        This company currently has no published vacancies.
      </p>
    </div>

    <div v-else class="space-y-3">
      <article
        v-for="job in jobs"
        :key="job.id ?? job.slug"
        class="flex flex-col justify-between gap-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-slate-300 sm:flex-row sm:items-center"
      >
        <div class="min-w-0 space-y-2">
          <h3 class="text-sm font-bold text-slate-900">
            <RouterLink
              v-if="job.slug"
              :to="{ name: 'JobDetail', params: { slug: job.slug } }"
              class="transition-colors hover:text-blue-600"
            >
              {{ job.title }}
            </RouterLink>

            <span v-else>{{ job.title || "Untitled position" }}</span>
          </h3>

          <div class="flex flex-wrap gap-2 text-xs text-slate-500">
            <span
              v-if="
                typeof job.category === 'string'
                  ? job.category
                  : job.category?.name
              "
              class="rounded bg-blue-50 px-2 py-1 text-blue-700"
            >
              {{
                typeof job.category === "string"
                  ? job.category
                  : job.category?.name
              }}
            </span>

            <span
              v-if="job.employment_type"
              class="rounded bg-slate-100 px-2 py-1"
            >
              {{ job.employment_type }}
            </span>

            <span
              v-if="job.workplace_type"
              class="rounded bg-slate-100 px-2 py-1"
            >
              {{ job.workplace_type }}
            </span>

            <span v-if="job.location" class="rounded bg-slate-100 px-2 py-1">
              {{ job.location }}
            </span>
          </div>

          <p
            v-if="job.salary_min != null || job.salary_max != null"
            class="text-xs font-medium text-slate-600"
          >
            <span v-if="job.salary_min != null">{{ job.salary_min }}</span>
            <span v-if="job.salary_min != null && job.salary_max != null">
              –
            </span>
            <span v-if="job.salary_max != null">{{ job.salary_max }}</span>
            <span v-if="job.salary_currency"> {{ job.salary_currency }}</span>
          </p>
        </div>

        <RouterLink
          v-if="job.slug"
          :to="{ name: 'JobDetail', params: { slug: job.slug } }"
          class="shrink-0 self-start rounded-lg bg-slate-100 px-4 py-2.5 text-xs font-bold text-slate-800 transition hover:bg-blue-600 hover:text-white sm:self-auto"
        >
          View Job
        </RouterLink>
      </article>
    </div>
  </section>
</template>
