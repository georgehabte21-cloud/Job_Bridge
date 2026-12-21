<template>
  <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
    <!-- Total Notifications -->
    <div
      class="bg-white border border-slate-200 rounded-xl p-4 shadow-sm flex items-center justify-between"
    >
      <div>
        <span
          class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider"
        >
          Total
        </span>

        <div class="mt-1 flex items-baseline gap-1.5">
          <span class="text-2xl font-black text-slate-900 tracking-tight">
            {{ notificationStore.totalCount }}
          </span>
          <span class="text-xs text-slate-500 font-medium">events</span>
        </div>
      </div>

      <div
        class="p-2.5 bg-slate-50 rounded-xl text-slate-400 border border-slate-100"
      >
        <svg
          xmlns="http://www.w3.org/2000/svg"
          class="h-5 w-5"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M4 6h16M4 10h16M4 14h16M4 18h16"
          />
        </svg>
      </div>
    </div>

    <!-- Unread Notifications -->
    <div
      class="bg-teal-50/40 border border-teal-100 rounded-xl p-4 shadow-sm flex items-center justify-between"
    >
      <div>
        <span
          class="block text-[10px] font-bold text-teal-600/80 uppercase tracking-wider"
        >
          Unread
        </span>

        <div class="mt-1 flex items-baseline gap-1.5">
          <span class="text-2xl font-black text-teal-700 tracking-tight">
            {{ notificationStore.unreadCount }}
          </span>
          <span class="text-xs text-teal-600 font-medium">new</span>
        </div>
      </div>

      <div
        class="p-2.5 bg-teal-50 rounded-xl text-teal-600 border border-teal-100"
      >
        <svg
          xmlns="http://www.w3.org/2000/svg"
          class="h-5 w-5"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
          />
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"
          />
        </svg>
      </div>
    </div>

    <!-- Read Notifications -->
    <div
      class="bg-blue-50/40 border border-blue-100 rounded-xl p-4 shadow-sm flex items-center justify-between"
    >
      <div>
        <span
          class="block text-[10px] font-bold text-blue-600 uppercase tracking-wider"
        >
          Read
        </span>

        <div class="mt-1 flex items-baseline gap-1.5">
          <span class="text-2xl font-black text-blue-900 tracking-tight">
            {{ readCount }}
          </span>
          <span class="text-xs text-blue-600 font-medium">read</span>
        </div>
      </div>

      <div
        class="p-2.5 bg-blue-50 rounded-xl text-blue-700 border border-blue-100"
      >
        <svg
          xmlns="http://www.w3.org/2000/svg"
          class="h-5 w-5"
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
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from "vue";
import { useNotificationStore } from "@/stores/notification";

const notificationStore = useNotificationStore();

const readCount = computed(() =>
  Math.max(0, notificationStore.totalCount - notificationStore.unreadCount),
);
</script>
