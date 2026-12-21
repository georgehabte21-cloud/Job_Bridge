<template>
  <div
    class="flex flex-col items-center justify-between gap-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm md:flex-row"
  >
    <div
      class="flex w-full flex-col items-center gap-5 text-center sm:flex-row sm:text-left md:w-auto"
    >
      <div
        class="flex h-20 w-20 shrink-0 items-center justify-center rounded-xl bg-blue-950 text-2xl font-bold tracking-wide text-white shadow-inner"
      >
        {{ initials }}
      </div>

      <div>
        <div
          class="flex flex-wrap items-center justify-center gap-2 sm:justify-start"
        >
          <h2 class="text-2xl font-bold text-slate-900">
            {{ user?.name || "Your Name" }}
          </h2>

          <span
            class="rounded-full border border-emerald-200 bg-emerald-50 px-2 py-0.5 text-xs font-medium text-emerald-700"
          >
            Job Seeker
          </span>
        </div>

        <p class="mt-0.5 text-md font-medium text-slate-700">
          {{ jobSeeker?.professional_title || "Add your professional title" }}
        </p>

        <div
          class="mt-2 flex flex-wrap items-center justify-center gap-x-4 gap-y-2 text-xs font-medium text-slate-500 sm:justify-start"
        >
          <span class="flex items-center gap-1">
            <MapPin class="h-3.5 w-3.5" />
            {{ jobSeeker?.location || "Location not added" }}
          </span>

          <span class="flex items-center gap-1">
            <Mail class="h-3.5 w-3.5" />
            {{ user?.email || "Email not available" }}
          </span>
        </div>
      </div>
    </div>

    <div
      class="w-full space-y-2 rounded-xl border border-slate-200 bg-slate-50 p-4 md:w-72"
    >
      <div
        class="flex items-center justify-between text-xs font-bold text-slate-700"
      >
        <span>Profile Completion</span>
        <span class="text-sm text-blue-600">{{ completion }}%</span>
      </div>

      <div class="h-2 w-full overflow-hidden rounded-full bg-slate-200">
        <div
          class="h-full rounded-full bg-blue-600 transition-all"
          :style="{ width: `${completion}%` }"
        ></div>
      </div>

      <p class="text-[11px] text-slate-500">
        Complete your profile information to help recruiters understand your
        background.
      </p>
    </div>
  </div>
</template>

<script setup>
import { computed } from "vue";
import { MapPin, Mail } from "lucide-vue-next";

const props = defineProps({
  user: {
    type: Object,
    default: () => ({}),
  },
  jobSeeker: {
    type: Object,
    default: () => ({}),
  },
});

const initials = computed(() => {
  const name = props.user?.name?.trim();

  if (!name) return "JS";

  return name
    .split(/\s+/)
    .slice(0, 2)
    .map((part) => part.charAt(0).toUpperCase())
    .join("");
});

const completion = computed(() => {
  const fields = [
    props.user?.name,
    props.user?.email,
    props.jobSeeker?.phone,
    props.jobSeeker?.location,
    props.jobSeeker?.professional_title,
    props.jobSeeker?.bio,
    props.jobSeeker?.skills?.length,
    props.jobSeeker?.education,
    props.jobSeeker?.experience,
  ];

  const completed = fields.filter((value) =>
    Array.isArray(value) ? value.length > 0 : Boolean(value?.toString().trim()),
  ).length;

  return Math.round((completed / fields.length) * 100);
});
</script>
