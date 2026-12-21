<script setup>
defineProps({
  job: {
    type: Object,
    required: true,
  },
});
import { RouterLink } from "vue-router";
</script>

<template>
  <div
    class="bg-white border border-slate-200 rounded-xl p-5 hover:border-slate-300 hover:shadow-sm transition-all relative"
  >
    <div class="flex items-start justify-between gap-4">
      <div class="flex items-start space-x-4">
        <div
          :class="[
            job.initialsBg,
            'w-11 h-11 rounded-lg flex items-center justify-center font-bold text-sm tracking-tight shrink-0 shadow-inner',
          ]"
        >
          {{ job.initials }}
        </div>
        <div>
          <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
            <h3
              class="text-base font-bold text-slate-900 hover:text-blue-600 transition-colors cursor-pointer"
            >
              {{ job.title }}
            </h3>
            <span
              class="inline-flex items-center text-[10px] font-bold text-teal-600 bg-teal-50 px-1.5 py-0.5 rounded uppercase tracking-wide"
              >Verified</span
            >
          </div>
          <p
            class="text-xs text-slate-500 font-medium mt-0.5 flex items-center flex-wrap gap-x-2"
          >
            <span>{{ job.company }}</span>
            <span class="text-slate-300">&bull;</span>
            <span>{{ job.location }}</span>
            <span class="text-slate-300">&bull;</span>
            <span class="flex items-center"
              ><svg
                class="w-3.5 h-3.5 text-slate-400 mr-1"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
                /></svg
              >{{ job.postedTime }}</span
            >
          </p>
        </div>
      </div>

      <!-- Financial Metrics Box Layout side column -->
      <div class="text-right shrink-0">
        <span
          class="text-base font-extrabold text-slate-900 block leading-tight"
          >{{ job.salary }}</span
        >
        <span class="text-[11px] text-slate-400 font-medium block mt-0.5">{{
          job.equity
        }}</span>
      </div>
    </div>

    <!-- Description Text Excerpt Block -->
    <p class="text-xs text-slate-600 mt-4 leading-relaxed max-w-4xl">
      {{ job.description }}
    </p>

    <!-- Meta Tags / Call to Actions Footer Bar Row Segment -->
    <div
      class="mt-5 pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4"
    >
      <div class="flex flex-wrap gap-1.5">
        <span
          v-for="(tag, index) in job.tags"
          :key="index"
          class="bg-slate-50 text-slate-500 border border-slate-200/60 rounded px-2 py-0.5 text-[11px] font-medium"
        >
          {{ tag }}
        </span>
      </div>

      <div class="flex items-center space-x-2 self-end sm:self-auto">
        <button
          class="p-2 border border-slate-200 hover:border-slate-300 text-slate-400 hover:text-slate-600 rounded-lg transition-colors"
        >
          <svg
            class="w-4 h-4"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"
            />
          </svg>
        </button>
        <RouterLink
          v-if="job.slug"
          :to="{ name: 'JobDetail', params: { slug: job.slug } }"
        >
          View Details
        </RouterLink>
      </div>
    </div>
  </div>
</template>
