<script setup>
import { computed, ref } from "vue";

const props = defineProps({
  company: {
    type: Object,
    required: true,
  },
});

const imageFailed = ref(false);

const initials = computed(() =>
  (props.company.name || "Company")
    .trim()
    .split(/\s+/)
    .slice(0, 2)
    .map((word) => word.charAt(0))
    .join("")
    .toUpperCase(),
);

const logoUrl = computed(() => {
  const path = props.company.logo_path;

  if (!path) return null;

  if (/^https?:\/\//i.test(path)) return path;

  const normalizedPath = path.replace(/^\/+/, "");

  return `/${normalizedPath.startsWith("storage/") ? normalizedPath : `storage/${normalizedPath}`}`;
});

const openJobsCount = computed(() =>
  Number(props.company.open_jobs_count ?? props.company.open_jobs?.length ?? 0),
);

function scrollToPositions() {
  document.getElementById("open-positions")?.scrollIntoView({
    behavior: "smooth",
    block: "start",
  });
}
</script>

<template>
  <section class="relative">
    <div
      class="relative h-48 w-full overflow-hidden bg-gradient-to-r from-[#0B2545] to-[#163B72]"
    >
      <div
        class="absolute inset-0 opacity-20 bg-[radial-gradient(#fff_1px,transparent_1px)] [background-size:16px_16px]"
      ></div>
    </div>

    <div class="relative z-10 mx-auto -mt-12 max-w-7xl px-4 sm:px-6 lg:px-8">
      <div
        class="flex flex-col items-start justify-between gap-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:flex-row sm:items-center"
      >
        <div class="flex min-w-0 items-start gap-4">
          <div
            class="flex h-16 w-16 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-[#0B2545] text-xl font-bold text-white shadow-md"
          >
            <img
              v-if="logoUrl && !imageFailed"
              :src="logoUrl"
              :alt="`${company.name || 'Company'} logo`"
              class="h-full w-full object-cover"
              @error="imageFailed = true"
            />
            <span v-else>{{ initials }}</span>
          </div>

          <div class="min-w-0 space-y-1.5">
            <div class="flex flex-wrap items-center gap-2">
              <h1
                class="break-words text-2xl font-extrabold tracking-tight text-slate-900"
              >
                {{ company.name }}
              </h1>

              <span
                class="flex items-center rounded border border-emerald-100 bg-emerald-50 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-emerald-700"
                title="Company approved by CareerBridge"
              >
                Verified
              </span>
            </div>

            <p
              class="max-w-xl text-xs font-medium leading-relaxed text-slate-500"
            >
              {{
                company.description ||
                "No company description has been provided."
              }}
            </p>

            <p
              v-if="company.industry || company.location"
              class="text-xs text-slate-400"
            >
              <span v-if="company.industry">{{ company.industry }}</span>
              <span v-if="company.industry && company.location"> · </span>
              <span v-if="company.location">{{ company.location }}</span>
            </p>
          </div>
        </div>

        <div class="flex w-full shrink-0 justify-end sm:w-auto">
          <button
            type="button"
            class="flex items-center space-x-1.5 rounded-lg bg-[#0B2545] px-5 py-2.5 text-xs font-bold text-white shadow-sm transition-colors hover:bg-slate-800"
            @click="scrollToPositions"
          >
            <span>View Open Positions ({{ openJobsCount }})</span>
          </button>
        </div>
      </div>
    </div>
  </section>
</template>
