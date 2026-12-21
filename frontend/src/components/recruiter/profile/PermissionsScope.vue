<template>
  <div
    class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-4"
  >
    <div class="flex gap-3 border-b border-slate-100 pb-3">
      <div class="p-2 bg-slate-50 border border-slate-100 rounded-lg">
        <ShieldCheck class="h-5 w-5 text-slate-500" />
      </div>

      <div>
        <h3 class="font-bold text-slate-900 text-base">
          Permissions & Organization
        </h3>
        <p class="text-xs text-slate-500">
          Your account role and company authorization status.
        </p>
      </div>
    </div>

    <div class="space-y-3">
      <div class="p-3 bg-slate-50 rounded-xl border border-slate-100">
        <span
          class="block text-[10px] font-bold text-slate-400 uppercase tracking-wide"
        >
          Account Roles
        </span>

        <div v-if="roles.length" class="flex flex-wrap gap-2 mt-2">
          <span
            v-for="role in roles"
            :key="role.id || role.slug || role.name"
            class="text-xs font-semibold px-2.5 py-1 rounded-full bg-blue-100 text-blue-800"
          >
            {{ role.name || role.slug }}
          </span>
        </div>

        <p v-else class="text-xs text-slate-500 mt-1">
          No role information available.
        </p>
      </div>

      <div class="p-3 bg-slate-50 rounded-xl border border-slate-100">
        <span
          class="block text-[10px] font-bold text-slate-400 uppercase tracking-wide"
        >
          Company Authorization
        </span>

        <div class="flex items-center gap-2 mt-1">
          <span class="h-2 w-2 rounded-full" :class="statusDot"></span>

          <span class="text-sm font-bold capitalize text-slate-800">
            {{ company?.approval_status || "Not available" }}
          </span>
        </div>

        <p class="text-[10px] text-slate-500 mt-1">
          Company verification is managed by platform administrators.
        </p>
      </div>

      <div class="p-3 bg-slate-50 rounded-xl border border-slate-100">
        <span
          class="block text-[10px] font-bold text-slate-400 uppercase tracking-wide"
        >
          Organization
        </span>

        <span class="text-sm font-semibold text-slate-800 mt-1 block">
          {{ company?.name || "No company assigned" }}
        </span>
      </div>
    </div>

    <div
      class="flex items-center gap-2 text-[11px] text-slate-400 justify-center pt-2"
    >
      <ShieldCheck class="h-4 w-4 text-teal-600" />
      Role and company information retrieved from CareerBridge.
    </div>
  </div>
</template>

<script setup>
import { computed } from "vue";
import { ShieldCheck } from "lucide-vue-next";

const props = defineProps({
  roles: {
    type: Array,
    default: () => [],
  },
  company: {
    type: Object,
    default: () => ({}),
  },
});

const statusDot = computed(() => {
  return (
    {
      approved: "bg-teal-500",
      pending: "bg-amber-500",
      rejected: "bg-rose-500",
    }[props.company?.approval_status] || "bg-slate-400"
  );
});
</script>
