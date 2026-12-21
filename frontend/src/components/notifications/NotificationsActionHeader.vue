<template>
  <div
    class="flex flex-col lg:flex-row items-center justify-between gap-4 bg-white border border-slate-200 p-4 rounded-xl shadow-sm"
  >
    <!-- Active Workspace -->
    <div
      class="flex items-center gap-3 w-full lg:w-auto border-b lg:border-b-0 pb-3 lg:pb-0 border-slate-100"
    >
      <div
        class="p-2 bg-blue-50 border border-blue-100 rounded-lg text-blue-700"
      >
        <svg
          xmlns="http://www.w3.org/2000/svg"
          class="h-5 w-5"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
          stroke-width="2"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
          />
        </svg>
      </div>

      <div>
        <span
          class="block text-[10px] font-bold text-slate-400 uppercase tracking-wide"
        >
          Active Workspace
        </span>
        <h2 class="text-sm font-bold text-slate-900 leading-tight">
          {{ workspaceName }}
        </h2>
      </div>
    </div>

    <!-- Search -->
    <div class="relative w-full lg:flex-1 max-w-xl">
      <span
        class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400"
      >
        <svg
          xmlns="http://www.w3.org/2000/svg"
          class="h-4 w-4"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
          />
        </svg>
      </span>

      <input
        v-model="search"
        type="text"
        placeholder="Search notifications by title, job role, or system event..."
        class="w-full pl-9 pr-4 py-2 border border-slate-200 rounded-lg text-sm bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:bg-white transition"
        @input="emit('search', search)"
      />
    </div>

    <!-- Actions -->
    <div class="flex items-center gap-3 w-full lg:w-auto justify-end">
      <!-- Unread Count -->
      <div
        class="relative p-2 bg-slate-50 border border-slate-200 rounded-lg text-slate-600"
        title="Unread notifications"
      >
        <svg
          xmlns="http://www.w3.org/2000/svg"
          class="h-5 w-5"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
          stroke-width="2"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"
          />
        </svg>

        <span
          v-if="notificationStore.unreadCount > 0"
          class="absolute -top-1 -right-1 bg-teal-500 text-white font-bold text-[9px] min-w-4 h-4 px-1 rounded-full flex items-center justify-center border border-white"
        >
          {{
            notificationStore.unreadCount > 99
              ? "99+"
              : notificationStore.unreadCount
          }}
        </span>
      </div>

      <!-- Mark All as Read -->
      <button
        type="button"
        :disabled="notificationStore.unreadCount === 0 || markingAll"
        @click="handleMarkAllAsRead"
        class="flex items-center gap-1.5 px-3 py-2 border border-slate-200 rounded-lg text-xs font-semibold text-slate-700 bg-white hover:bg-slate-50 transition shadow-sm disabled:opacity-50 disabled:cursor-not-allowed"
      >
        <svg
          xmlns="http://www.w3.org/2000/svg"
          class="h-3.5 w-3.5 text-slate-500"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M5 13l4 4L19 7"
          />
        </svg>

        {{ markingAll ? "Updating..." : "Mark All as Read" }}
      </button>

      <!-- Preferences -->
      <button
        type="button"
        @click="emit('preferences')"
        class="flex items-center gap-1.5 px-3 py-2 bg-blue-900 hover:bg-blue-800 text-white text-xs font-semibold rounded-lg transition shadow-sm"
      >
        <svg
          xmlns="http://www.w3.org/2000/svg"
          class="h-3.5 w-3.5"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"
          />
        </svg>
        Preferences
      </button>
    </div>
  </div>
</template>

<script setup>
import { computed, ref } from "vue";
import { useNotificationStore } from "@/stores/notification";
import { useAuthStore } from "@/stores/auth";

const emit = defineEmits(["search", "preferences"]);

const notificationStore = useNotificationStore();
const authStore = useAuthStore();

const search = ref("");
const markingAll = ref(false);

const workspaceName = computed(() => {
  const role = authStore.user?.roles?.[0]?.slug;

  const names = {
    "job-seeker": "Job Seeker Portal",
    recruiter: "Recruiter Portal",
    "system-admin": "Admin Portal",
    admin: "Admin Portal",
  };

  return names[role] || "CareerBridge Portal";
});

async function handleMarkAllAsRead() {
  if (markingAll.value || notificationStore.unreadCount === 0) return;

  markingAll.value = true;

  try {
    await notificationStore.markAllAsRead();
  } catch (error) {
    console.error("Failed to mark notifications as read:", error);
  } finally {
    markingAll.value = false;
  }
}
</script>
