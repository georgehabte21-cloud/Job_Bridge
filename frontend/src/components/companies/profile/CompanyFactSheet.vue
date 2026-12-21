<script setup>
import { computed } from "vue";

const props = defineProps({
  company: {
    type: Object,
    required: true,
  },
});

const websiteUrl = computed(() => {
  const website = props.company.website?.trim();

  if (!website) return null;

  return /^https?:\/\//i.test(website) ? website : `https://${website}`;
});
</script>

<template>
  <section
    class="space-y-5 rounded-xl border border-slate-200 bg-white p-5 shadow-sm"
  >
    <h3 class="text-sm font-bold text-slate-900">Company Overview</h3>

    <dl class="space-y-4 border-b border-slate-100 pb-4 text-xs">
      <div class="flex items-start justify-between gap-4">
        <dt class="font-medium text-slate-400">Industry</dt>
        <dd class="text-right font-bold text-slate-900">
          {{ company.industry || "Not provided" }}
        </dd>
      </div>

      <div class="flex items-start justify-between gap-4">
        <dt class="font-medium text-slate-400">Location</dt>
        <dd class="text-right font-bold text-slate-900">
          {{ company.location || "Not provided" }}
        </dd>
      </div>

      <div class="flex items-start justify-between gap-4">
        <dt class="font-medium text-slate-400">Open positions</dt>
        <dd class="text-right font-bold text-slate-900">
          {{ company.open_jobs_count ?? company.open_jobs?.length ?? 0 }}
        </dd>
      </div>

      <div class="flex items-start justify-between gap-4">
        <dt class="font-medium text-slate-400">Website</dt>
        <dd class="text-right font-bold text-slate-900">
          <a
            v-if="websiteUrl"
            :href="websiteUrl"
            target="_blank"
            rel="noopener noreferrer"
            class="break-all text-blue-700 hover:underline"
          >
            Visit website
          </a>
          <span v-else>Not provided</span>
        </dd>
      </div>
    </dl>

    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
      <h4 class="text-xs font-bold text-slate-900">Hiring information</h4>
      <p class="mt-2 text-xs leading-relaxed text-slate-500">
        Review the published positions above to see the opportunities currently
        available at this company.
      </p>
    </div>
  </section>
</template>
