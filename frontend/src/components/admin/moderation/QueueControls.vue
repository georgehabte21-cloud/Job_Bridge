<script setup>
defineProps({
  mode: {
    type: String,
    required: true,
  },
  status: {
    type: String,
    default: "all",
  },
  search: {
    type: String,
    default: "",
  },
  loading: {
    type: Boolean,
    default: false,
  },
});

const emit = defineEmits([
  "change-mode",
  "update:status",
  "update:search",
  "refresh",
]);
</script>

<template>
  <section class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
    <div class="flex flex-col gap-4">
      <div class="flex flex-wrap gap-2">
        <button
          v-if="true"
          type="button"
          @click="emit('change-mode', 'companies')"
          :class="
            mode === 'companies'
              ? 'bg-blue-700 text-white shadow-sm'
              : 'bg-slate-100 text-slate-600 hover:bg-slate-200'
          "
          class="rounded-lg px-4 py-2.5 text-sm font-semibold transition"
        >
          Company Verification
        </button>

        <button
          type="button"
          @click="emit('change-mode', 'jobs')"
          :class="
            mode === 'jobs'
              ? 'bg-blue-700 text-white shadow-sm'
              : 'bg-slate-100 text-slate-600 hover:bg-slate-200'
          "
          class="rounded-lg px-4 py-2.5 text-sm font-semibold transition"
        >
          Job Moderation
        </button>
      </div>

      <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
        <div class="relative min-w-0 flex-1">
          <input
            :value="search"
            type="search"
            :placeholder="
              mode === 'companies'
                ? 'Search company applications...'
                : 'Search job title or company...'
            "
            class="w-full rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
            @input="emit('update:search', $event.target.value)"
          />
        </div>

        <select
          v-if="mode === 'jobs'"
          :value="status"
          class="rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none focus:border-blue-500"
          @change="emit('update:status', $event.target.value)"
        >
          <option value="all">All jobs</option>
          <option value="draft">Draft</option>
          <option value="published">Published</option>
          <option value="closed">Closed</option>
        </select>

        <button
          type="button"
          @click="emit('refresh')"
          :disabled="loading"
          class="rounded-lg border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 disabled:opacity-50"
        >
          Refresh list
        </button>
      </div>
    </div>
  </section>
</template>
