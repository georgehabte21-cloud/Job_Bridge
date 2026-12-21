<script setup>
import { computed, ref } from "vue";

const props = defineProps({
  company: {
    type: Object,
    default: () => ({}),
  },
});

const imageFailed = ref(false);

const initials = computed(() => {
  return (props.company.name || "Company")
    .trim()
    .split(/\s+/)
    .slice(0, 2)
    .map((word) => word.charAt(0))
    .join("")
    .toUpperCase();
});

const openJobsCount = computed(() => {
  return Number(props.company.open_jobs_count ?? 0);
});

const logoUrl = computed(() => {
  const path = props.company.logo_path;

  if (!path) return null;

  if (/^https?:\/\//i.test(path)) {
    return path;
  }

  const normalizedPath = path.replace(/^\/+/, "");

  return `/${normalizedPath.startsWith("storage/") ? normalizedPath : `storage/${normalizedPath}`}`;
});

function scrollToPositions() {
  document.getElementById("open-positions")?.scrollIntoView({
    behavior: "smooth",
    block: "start",
  });
}
</script>
<template>
  <section class="relative">
    <!-- Corporate background -->
    <div
      class="w-full h-48 bg-[url('/images/job1.jpg')] bg-cover bg-center relative overflow-hidden"
    >
      <div
        class="absolute inset-0 opacity-20 bg-[radial-gradient(#fff_1px,transparent_1px)] [background-size:16px_16px]"
      ></div>
    </div>

    <!-- Company profile card -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-12 relative z-10">
      <div
        class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm flex flex-col sm:flex-row justify-between items-start sm:items-center gap-6"
      >
        <div class="flex items-start space-x-4 min-w-0">
          <!-- Real company logo, or generated initials -->
          <div
            class="w-16 h-16 bg-[#0B2545] text-white font-bold text-xl rounded-xl flex items-center justify-center shrink-0 shadow-md overflow-hidden"
          >
            <img
              v-if="logoUrl && !imageFailed"
              :src="logoUrl"
              :alt="`${company.name || 'Company'} logo`"
              class="w-full h-full object-cover"
              @error="imageFailed = true"
            />

            <span v-else>{{ initials }}</span>
          </div>

          <div class="space-y-1.5 min-w-0">
            <div class="flex flex-wrap items-center gap-2">
              <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">
                {{ company.name }}
              </h1>

              <span
                class="bg-emerald-50 text-emerald-700 text-[10px] font-bold px-2 py-0.5 rounded border border-emerald-100 flex items-center uppercase tracking-wider"
                title="This company has been approved by CareerBridge"
              >
                <svg
                  class="w-3 h-3 mr-1"
                  fill="currentColor"
                  viewBox="0 0 20 20"
                >
                  <path
                    fill-rule="evenodd"
                    d="M10 1.667a8.333 8.333 0 100 16.666 8.333 8.333 0 000-16.666zm3.744 5.922a.833.833 0 00-1.178-1.178L8.75 10.227 7.434 8.91a.833.833 0 00-1.178 1.178l1.905 1.905a.833.833 0 001.178 0l4.405-4.404z"
                    clip-rule="evenodd"
                  />
                </svg>
                Verified
              </span>
            </div>

            <p
              class="text-xs text-slate-500 font-medium leading-relaxed max-w-xl"
            >
              {{
                company.description ||
                "This company has not added a description yet."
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

        <!-- Actions -->
        <div
          class="flex items-center space-x-2 w-full sm:w-auto shrink-0 justify-end"
        >
          <button
            type="button"
            class="border border-slate-200 hover:bg-slate-50 text-slate-700 font-semibold text-xs px-4 py-2.5 rounded-lg transition-colors flex items-center space-x-1.5"
            disabled
            title="Company following is not available yet"
          >
            <svg
              class="w-4 h-4 text-slate-400"
              fill="none"
              viewBox="0 0 24 24"
              stroke="currentColor"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M12 4v16m8-8H4"
              />
            </svg>
            <span>Follow</span>
          </button>

          <button
            type="button"
            @click="scrollToPositions"
            class="bg-[#0B2545] hover:bg-slate-800 text-white font-bold text-xs px-5 py-2.5 rounded-lg shadow-sm transition-colors flex items-center space-x-1.5"
          >
            <span>View Open Positions ({{ openJobsCount }})</span>
          </button>
        </div>
      </div>
    </div>
  </section>
</template>
