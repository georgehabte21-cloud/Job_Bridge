<script setup>
defineProps({
  company: {
    type: Object,
    required: true,
  },
});
</script>

<template>
  <section
    class="space-y-5 rounded-xl border border-slate-200 bg-white p-6 shadow-sm"
  >
    <h2 class="flex items-center text-lg font-bold text-slate-900">
      <span class="mr-2 font-black text-blue-600">I</span>
      About {{ company.name }}
    </h2>

    <p class="whitespace-pre-line text-sm leading-7 text-slate-600">
      {{
        company.description || "This company has not added a description yet."
      }}
    </p>

    <div
      v-if="company.industry || company.location || company.website"
      class="grid grid-cols-1 gap-3 border-t border-slate-100 pt-4 sm:grid-cols-2"
    >
      <div v-if="company.industry" class="rounded-lg bg-slate-50 p-3">
        <p class="text-xs text-slate-400">Industry</p>
        <p class="mt-1 text-sm font-semibold text-slate-800">
          {{ company.industry }}
        </p>
      </div>

      <div v-if="company.location" class="rounded-lg bg-slate-50 p-3">
        <p class="text-xs text-slate-400">Location</p>
        <p class="mt-1 text-sm font-semibold text-slate-800">
          {{ company.location }}
        </p>
      </div>

      <div
        v-if="company.website"
        class="rounded-lg bg-slate-50 p-3 sm:col-span-2"
      >
        <p class="text-xs text-slate-400">Website</p>
        <a
          :href="
            /^https?:\/\//i.test(company.website)
              ? company.website
              : `https://${company.website}`
          "
          target="_blank"
          rel="noopener noreferrer"
          class="mt-1 inline-block break-all text-sm font-semibold text-blue-700 hover:underline"
        >
          {{ company.website }}
        </a>
      </div>
    </div>
  </section>
</template>
