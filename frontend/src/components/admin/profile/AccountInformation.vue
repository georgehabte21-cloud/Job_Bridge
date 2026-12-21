<template>
  <div
    class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-6"
  >
    <div class="flex gap-3">
      <div class="p-2 bg-slate-100 rounded-lg text-slate-600">
        <ShieldCheck class="w-5 h-5" />
      </div>

      <div>
        <h3 class="font-bold text-slate-900">Account Information</h3>
        <p class="text-xs text-slate-500 mt-0.5">
          Your account status and assigned system role.
        </p>
      </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
      <!-- Account Status -->
      <div class="bg-slate-50 p-4 rounded-xl border border-slate-100">
        <span
          class="block text-[10px] font-bold tracking-wider text-slate-400 uppercase"
        >
          Account Status
        </span>

        <div class="mt-2 flex items-center gap-2">
          <span
            class="h-2 w-2 rounded-full"
            :class="isActive ? 'bg-teal-500' : 'bg-red-500'"
          />

          <span class="text-sm font-bold text-slate-800 capitalize">
            {{ profile?.status || "Unknown" }}
          </span>
        </div>
      </div>

      <!-- Assigned Role -->
      <div class="bg-slate-50 p-4 rounded-xl border border-slate-100">
        <span
          class="block text-[10px] font-bold tracking-wider text-slate-400 uppercase"
        >
          Assigned Role
        </span>

        <div class="mt-2 flex items-center gap-2">
          <Shield class="w-4 h-4 text-blue-700" />

          <span class="text-sm font-bold text-slate-800">
            {{ roleLabel }}
          </span>
        </div>
      </div>

      <!-- Account Creation -->
      <div
        class="bg-slate-50 p-4 rounded-xl border border-slate-100 sm:col-span-2"
      >
        <span
          class="block text-[10px] font-bold tracking-wider text-slate-400 uppercase"
        >
          Account Creation Date
        </span>

        <div class="mt-2 flex items-center gap-2">
          <CalendarDays class="w-4 h-4 text-slate-500" />

          <span class="text-sm font-bold text-slate-800">
            {{ formattedCreatedAt }}
          </span>
        </div>
      </div>
    </div>

    <div
      class="flex gap-2 text-xs text-slate-500 bg-slate-50 p-3 rounded-lg border border-slate-100"
    >
      <Info class="w-4 h-4 shrink-0 mt-0.5" />

      <p>
        Your administrator role and account permissions are managed through the
        platform's role and permission system.
      </p>
    </div>
  </div>
</template>

<script setup>
import { computed } from "vue";
import { ShieldCheck, Shield, CalendarDays, Info } from "lucide-vue-next";

const props = defineProps({
  profile: {
    type: Object,
    default: null,
  },
});

const isActive = computed(() => props.profile?.status === "active");

const roleLabel = computed(() => {
  const roles = props.profile?.roles || [];

  return roles.map((role) => role.name).join(", ") || "Not assigned";
});

const formattedCreatedAt = computed(() => {
  const date = props.profile?.created_at;

  if (!date) return "Not available";

  return new Intl.DateTimeFormat("en", {
    year: "numeric",
    month: "long",
    day: "numeric",
  }).format(new Date(date));
});
</script>
