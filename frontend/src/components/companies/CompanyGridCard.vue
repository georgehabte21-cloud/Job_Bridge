<script setup>
defineProps({
  company: {
    type: Object,
    required: true,
  },
});
</script>

<template>
  <article
    class="flex flex-col justify-between rounded-xl border border-slate-200 bg-white p-5 transition-all hover:border-slate-300 hover:shadow-sm"
  >
    <div>
      <div
        class="flex items-center justify-between gap-3 border-b border-slate-100 pb-3"
      >
        <div class="flex min-w-0 items-center space-x-3">
          <div
            :class="[
              company.initialsBg,
              'flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-xs font-bold shadow-inner',
            ]"
          >
            {{ company.initials }}
          </div>

          <div class="min-w-0">
            <h3
              class="flex items-center text-sm font-bold tracking-tight text-slate-900"
            >
              <span class="truncate">{{ company.title }}</span>
            </h3>

            <span class="mt-0.5 block text-[10px] text-slate-400">
              {{ company.market }}
            </span>
          </div>
        </div>

        <span
          class="shrink-0 rounded border border-teal-100 bg-teal-50 px-1.5 py-0.5 text-[10px] font-bold text-teal-600"
        >
          {{ company.openings }}
        </span>
      </div>

      <p class="mt-4 line-clamp-3 text-xs leading-relaxed text-slate-600">
        {{ company.bio }}
      </p>

      <p v-if="company.location" class="mt-3 text-[11px] text-slate-400">
        {{ company.location }}
      </p>
    </div>

    <div
      class="mt-5 flex items-center justify-between border-t border-slate-100 pt-3 text-[11px] font-medium text-slate-400"
    >
      <span>{{ company.size }}</span>

      <a
        :href="`/companies/${company.slug}`"
        class="flex items-center space-x-0.5 font-bold text-blue-600 hover:text-blue-700"
      >
        <span>View Profile</span>

        <svg
          class="h-3.5 w-3.5"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M9 5l7 7-7 7"
          />
        </svg>
      </a>
    </div>
  </article>
</template>
