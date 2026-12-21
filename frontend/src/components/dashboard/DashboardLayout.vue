<script setup>
import DashboardSidebar from "./DashboardSidebar.vue";
import DashboardTopbar from "./DashboardTopbar.vue";

defineProps({
  role: {
    type: String,
    required: true,
  },
});
</script>

<template>
  <div class="flex h-screen overflow-hidden bg-[#F3F6FA]">
    <DashboardSidebar :role="role" />

    <div class="flex min-w-0 flex-1 flex-col overflow-hidden">
      <DashboardTopbar :role="role" />

      <main class="min-h-0 flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8">
        <RouterView />
      </main>
    </div>
  </div>
</template>
