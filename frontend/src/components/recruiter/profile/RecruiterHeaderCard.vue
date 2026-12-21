<template>
  <div class="bg-white rounded-xl border border-slate-200 p-5 sm:p-6 shadow-sm">
    <div
      class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5"
    >
      <!-- Recruiter Information -->
      <div
        class="flex flex-col sm:flex-row items-center sm:items-start gap-4 min-w-0 flex-1 text-center sm:text-left"
      >
        <div
          class="h-16 w-16 bg-blue-950 text-white rounded-xl flex items-center justify-center font-bold text-xl shrink-0"
        >
          {{ initials }}
        </div>

        <div class="min-w-0 w-full">
          <div
            class="flex flex-wrap items-center justify-center sm:justify-start gap-2"
          >
            <h2
              class="text-xl sm:text-2xl font-bold text-slate-900 break-words"
            >
              {{ user?.name || "Recruiter" }}
            </h2>

            <span
              class="bg-blue-100 text-blue-800 text-[11px] font-semibold px-2 py-0.5 rounded-full shrink-0"
            >
              Recruiter
            </span>
          </div>

          <div
            class="flex flex-col sm:flex-row sm:flex-wrap items-center sm:items-start justify-center sm:justify-start gap-x-4 gap-y-2 text-sm text-slate-500 mt-3"
          >
            <span class="flex items-center gap-1 min-w-0">
              <BriefcaseBusiness class="h-4 w-4 text-slate-400 shrink-0" />
              <span class="break-words">
                {{ recruiter?.job_title || "Job title not provided" }}
              </span>
            </span>

            <span class="flex items-center gap-1 min-w-0">
              <Building2 class="h-4 w-4 text-slate-400 shrink-0" />
              <span class="break-words">
                {{ company?.name || "Company not available" }}
              </span>
            </span>

            <span class="flex items-center gap-1 min-w-0">
              <MapPin class="h-4 w-4 text-slate-400 shrink-0" />
              <span class="break-words">
                {{ company?.location || "Location not provided" }}
              </span>
            </span>
          </div>
        </div>
      </div>

      <!-- Action Buttons -->
      <div
        class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 w-full lg:w-auto lg:shrink-0"
      >
        <button
          type="button"
          @click="$emit('cancel')"
          class="w-full sm:w-auto px-5 py-2.5 border border-slate-300 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-50 transition"
        >
          Cancel
        </button>

        <button
          type="button"
          @click="$emit('save')"
          :disabled="saving"
          class="w-full sm:w-auto px-5 py-2.5 bg-blue-900 text-white rounded-lg text-sm font-medium hover:bg-blue-800 transition disabled:opacity-50 disabled:cursor-not-allowed whitespace-nowrap"
        >
          {{ saving ? "Saving..." : "Save Profile Changes" }}
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from "vue";
import { BriefcaseBusiness, Building2, MapPin } from "lucide-vue-next";

const props = defineProps({
  user: {
    type: Object,
    default: () => ({}),
  },
  recruiter: {
    type: Object,
    default: () => ({}),
  },
  company: {
    type: Object,
    default: () => ({}),
  },
  saving: {
    type: Boolean,
    default: false,
  },
});

defineEmits(["save", "cancel"]);

const initials = computed(() => {
  const name = props.user?.name || "Recruiter";

  return name
    .trim()
    .split(/\s+/)
    .slice(0, 2)
    .map((part) => part.charAt(0).toUpperCase())
    .join("");
});
</script>
