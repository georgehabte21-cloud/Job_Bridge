<script setup>
import { computed } from "vue";
import { useRoute } from "vue-router";
import { BriefcaseBusiness } from "lucide-vue-next";

import { recruiterSidebar } from "../../config/sidebar/recruiterSidebar";
import { jobSeekerSidebar } from "../../config/sidebar/jobSeekerSidebar";
import { adminSidebar } from "../../config/sidebar/adminSidebar";

const props = defineProps({
  role: {
    type: String,
    required: true,
  },
});

const route = useRoute();

const menus = {
  recruiter: recruiterSidebar,
  jobseeker: jobSeekerSidebar,
  admin: adminSidebar,
};

const sections = computed(() => menus[props.role] ?? []);

const roleLabel = computed(() => {
  const labels = {
    recruiter: "Recruiter Portal",
    jobseeker: "Job Seeker Portal",
    admin: "Administration",
  };

  return labels[props.role] ?? "CareerBridge";
});
</script>

<template>
  <aside
    class="flex h-screen w-64 shrink-0 flex-col border-r border-slate-200 bg-white"
  >
    <!-- Brand -->
    <RouterLink
      to="/"
      class="flex h-20 items-center gap-3 border-b border-slate-100 px-6"
    >
      <div
        class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-700 text-white"
      >
        <BriefcaseBusiness class="h-5 w-5" />
      </div>

      <div>
        <h1 class="text-lg font-bold tracking-tight text-slate-900">
          CareerBridge
        </h1>
        <p class="text-xs text-slate-500">{{ roleLabel }}</p>
      </div>
    </RouterLink>

    <!-- Navigation -->
    <nav class="flex-1 space-y-7 overflow-y-auto px-4 py-6">
      <section
        v-for="section in sections"
        :key="section.label"
        class="space-y-2"
      >
        <p
          class="px-3 text-xs font-semibold uppercase tracking-wider text-slate-400"
        >
          {{ section.label }}
        </p>

        <RouterLink
          v-for="item in section.items"
          :key="item.to"
          :to="item.to"
          class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-colors"
          :class="
            route.path === item.to
              ? 'bg-blue-50 text-blue-700'
              : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'
          "
        >
          <component :is="item.icon" class="h-5 w-5 shrink-0" />
          <span>{{ item.label }}</span>
        </RouterLink>
      </section>
    </nav>

    <!-- Footer -->
    <div class="border-t border-slate-100 p-4">
      <p class="text-xs leading-5 text-slate-500">CareerBridge</p>
      <p class="text-xs text-slate-400">Connecting talent with opportunity</p>
    </div>
  </aside>
</template>
