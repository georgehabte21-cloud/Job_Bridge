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
    class="bg-white border border-slate-200 rounded-xl p-6 space-y-4 shadow-sm"
  >
    <div class="flex justify-between items-center gap-3">
      <h2 class="text-lg font-bold text-slate-900 flex items-center">
        <span class="text-blue-600 font-black mr-2">I</span>
        Workplace & Culture
      </h2>

      <span class="text-[11px] font-semibold text-slate-400">
        {{ company.name }}
      </span>
    </div>

    <p class="text-sm text-slate-600 leading-7">
      {{
        company.description ||
        "This company has not added workplace or culture details yet."
      }}
    </p>

    <div
      v-if="company.location || company.website"
      class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2"
    >
      <div
        v-if="company.location"
        class="flex items-start gap-3 p-3 border border-slate-100 rounded-lg"
      >
        <span class="text-blue-600 font-bold">Location</span>
        <span class="text-sm text-slate-600">{{ company.location }}</span>
      </div>

      <div
        v-if="company.website"
        class="flex items-start gap-3 p-3 border border-slate-100 rounded-lg"
      >
        <span class="text-teal-600 font-bold">Website</span>
        <a
          :href="company.website"
          target="_blank"
          rel="noopener noreferrer"
          class="text-sm text-blue-700 hover:underline break-all"
        >
          Visit website
        </a>
      </div>
    </div>
  </section>
</template>
