<script setup>
import { useRouter } from "vue-router";
import { useAuthStore } from "@/stores/auth";

const props = defineProps({
  job: {
    type: Object,
    required: true,
  },
});

const router = useRouter();
const authStore = useAuthStore();

function openJob() {
  const slug = props.job.slug;

  if (!slug) return;

  // Authenticated Job Seekers go to the application page.
  if (
    authStore.isAuthenticated &&
    authStore.user?.roles?.some(
      (role) => role.slug === "job-seeker" || role.name === "job-seeker",
    )
  ) {
    router.push({
      name: "SeekerJobDetail",
      params: { slug },
    });

    return;
  }

  // Visitors and other users see the public job details.
  router.push({
    name: "JobDetail",
    params: { slug },
  });
}

function formatEmployment(value) {
  if (!value) return null;

  return value
    .replaceAll("_", " ")
    .replace(/\b\w/g, (letter) => letter.toUpperCase());
}
</script>

<template>
  <article
    class="bg-white border border-slate-200 rounded-xl p-5 hover:border-slate-300 hover:shadow-md transition-all"
  >
    <div class="flex items-start justify-between gap-4">
      <div class="flex items-start gap-4 min-w-0">
        <div
          class="w-11 h-11 rounded-xl flex items-center justify-center font-black text-sm shrink-0 bg-blue-900 text-white"
        >
          {{ job.initial }}
        </div>

        <div class="min-w-0">
          <button
            type="button"
            @click="openJob"
            class="text-left text-base font-black text-slate-900 hover:text-blue-600 transition-colors"
          >
            {{ job.title }}
          </button>

          <p
            class="text-xs font-semibold text-slate-500 mt-1 flex flex-wrap items-center gap-2"
          >
            <span class="text-slate-900 font-bold">
              {{ job.company }}
            </span>

            <span>•</span>
            <span>{{ job.location }}</span>
            <span>•</span>
            <span>{{ job.postedTime }}</span>
          </p>
        </div>
      </div>
    </div>

    <p class="text-xs text-slate-600 mt-4 leading-relaxed">
      {{ job.description }}
    </p>

    <div
      class="mt-5 pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4"
    >
      <div class="flex flex-wrap gap-1.5">
        <span
          v-for="(tag, index) in job.tags"
          :key="index"
          class="bg-slate-50 text-slate-500 border border-slate-200 rounded px-2 py-1 text-[11px] font-bold capitalize"
        >
          {{ formatEmployment(tag) }}
        </span>
      </div>

      <div class="flex items-center justify-between sm:justify-end gap-4">
        <span class="text-slate-900 font-black text-sm">
          {{ job.salary }}
        </span>

        <button
          type="button"
          @click="openJob"
          class="bg-[#0f2942] hover:bg-slate-800 text-white font-bold text-xs px-4 py-2.5 rounded-lg shadow-sm transition-all"
        >
          View & Apply →
        </button>
      </div>
    </div>
  </article>
</template>
