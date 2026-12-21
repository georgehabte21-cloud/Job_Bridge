<script setup>
import { computed, onMounted } from "vue";
import { useRouter } from "vue-router";
import {
  Bell,
  BriefcaseBusiness,
  Building2,
  CheckCircle,
  FileText,
  ShieldAlert,
  UserRound,
  CheckCheck,
  Trash2,
  LoaderCircle,
} from "lucide-vue-next";

import { useNotificationStore } from "../../stores/notification";

const props = defineProps({
  role: {
    type: String,
    required: true,
  },
});

const emit = defineEmits(["close"]);

const router = useRouter();
const notificationStore = useNotificationStore();

const notifications = computed(() =>
  notificationStore.notifications.slice(0, 5),
);

const loading = computed(() => notificationStore.loading);
const unreadCount = computed(() => notificationStore.unreadCount);

const notificationsPath = computed(() => {
  const paths = {
    admin: "/admin/notifications",
    recruiter: "/recruiter/notifications",
    jobseeker: "/jobseeker/notifications",
  };

  return paths[props.role] ?? "/notifications";
});

const iconComponents = {
  Bell,
  BriefcaseBusiness,
  Building2,
  CheckCircle,
  FileText,
  ShieldAlert,
  UserRound,
};

function getTitle(notification) {
  return notification.data?.title ?? "CareerBridge Notification";
}

function getMessage(notification) {
  return notification.data?.message ?? "You have a new notification.";
}

function getIcon(notification) {
  const event = notification.data?.event ?? "";

  if (event.includes("application")) return "BriefcaseBusiness";
  if (event.includes("company")) return "Building2";
  if (event.includes("password") || event.includes("email"))
    return "ShieldAlert";
  if (event.includes("user")) return "UserRound";
  if (event.includes("job")) return "FileText";
  if (event.includes("approval")) return "CheckCircle";

  return "Bell";
}

function formatTime(date) {
  if (!date) return "";

  const timestamp = new Date(date).getTime();

  if (Number.isNaN(timestamp)) return "";

  const seconds = Math.floor((timestamp - Date.now()) / 1000);
  const formatter = new Intl.RelativeTimeFormat("en", {
    numeric: "auto",
  });

  if (Math.abs(seconds) < 60) {
    return formatter.format(seconds, "second");
  }

  const minutes = Math.floor(seconds / 60);

  if (Math.abs(minutes) < 60) {
    return formatter.format(minutes, "minute");
  }

  const hours = Math.floor(minutes / 60);

  if (Math.abs(hours) < 24) {
    return formatter.format(hours, "hour");
  }

  const days = Math.floor(hours / 24);

  if (Math.abs(days) < 7) {
    return formatter.format(days, "day");
  }

  return new Date(date).toLocaleDateString();
}

async function openNotification(notification) {
  try {
    if (!notification.is_read) {
      await notificationStore.markAsRead(notification.id);
    }

    // Use only an internal frontend path supplied by the backend.
    const destination =
      notification.data?.action_url ??
      notification.data?.frontend_url ??
      notification.data?.url;

    emit("close");

    if (
      typeof destination === "string" &&
      destination.startsWith("/") &&
      !destination.startsWith("//")
    ) {
      await router.push(destination);
    } else {
      await router.push(notificationsPath.value);
    }
  } catch (error) {
    console.error("Could not open notification:", error);
  }
}

async function markAllAsRead() {
  try {
    await notificationStore.markAllAsRead();
  } catch (error) {
    console.error("Could not mark notifications as read:", error);
  }
}

async function deleteNotification(id) {
  try {
    await notificationStore.deleteNotification(id);
  } catch (error) {
    console.error("Could not delete notification:", error);
  }
}

async function viewAll() {
  emit("close");
  await router.push(notificationsPath.value);
}

onMounted(async () => {
  try {
    await notificationStore.fetchNotifications(1);
  } catch (error) {
    console.error("Could not load notifications:", error);
  }
});
</script>

<template>
  <div
    class="absolute right-0 top-full z-50 mt-3 w-[min(400px,calc(100vw-2rem))] overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xl"
    @click.stop
  >
    <!-- Header -->
    <div
      class="flex items-center justify-between border-b border-slate-100 px-4 py-4"
    >
      <div>
        <h3 class="text-base font-bold text-slate-900">Notifications</h3>

        <p class="mt-0.5 text-xs text-slate-500">
          Stay updated with your activities
        </p>
      </div>

      <span
        v-if="unreadCount > 0"
        class="rounded-full bg-blue-50 px-2.5 py-1 text-xs font-bold text-blue-700"
      >
        {{ unreadCount }} unread
      </span>
    </div>

    <!-- Mark all as read -->
    <div class="flex justify-end border-b border-slate-100 px-4 py-2">
      <button
        type="button"
        :disabled="unreadCount === 0"
        @click="markAllAsRead"
        class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#0F9F8F] transition hover:text-[#0b7f73] disabled:cursor-not-allowed disabled:opacity-40"
      >
        <CheckCheck class="h-4 w-4" />
        Mark all as read
      </button>
    </div>

    <!-- Loading -->
    <div
      v-if="loading && notifications.length === 0"
      class="flex items-center justify-center gap-2 px-4 py-10 text-sm text-slate-500"
    >
      <LoaderCircle class="h-5 w-5 animate-spin" />
      Loading notifications...
    </div>

    <!-- Empty state -->
    <div
      v-else-if="notifications.length === 0"
      class="flex flex-col items-center px-5 py-10 text-center"
    >
      <div class="mb-3 rounded-full bg-slate-100 p-4">
        <Bell class="h-6 w-6 text-slate-400" />
      </div>

      <p class="text-sm font-semibold text-slate-800">You're all caught up!</p>

      <p class="mt-1 text-xs text-slate-500">
        New notifications will appear here.
      </p>
    </div>

    <!-- Notification list -->
    <div v-else class="max-h-[390px] overflow-y-auto">
      <button
        v-for="notification in notifications"
        :key="notification.id"
        type="button"
        @click="openNotification(notification)"
        class="group flex w-full items-start gap-3 border-b border-slate-100 px-4 py-4 text-left transition hover:bg-slate-50"
        :class="{
          'bg-blue-50/40': !notification.is_read,
        }"
      >
        <div
          class="mt-0.5 shrink-0 rounded-xl bg-slate-100 p-2.5 text-[#163B72]"
        >
          <component
            :is="iconComponents[getIcon(notification)]"
            class="h-5 w-5"
          />
        </div>

        <div class="min-w-0 flex-1">
          <div class="flex items-start justify-between gap-2">
            <p
              class="text-sm text-slate-900"
              :class="notification.is_read ? 'font-medium' : 'font-bold'"
            >
              {{ getTitle(notification) }}
            </p>

            <span
              v-if="!notification.is_read"
              class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-[#0F9F8F]"
            />
          </div>

          <p class="mt-1 line-clamp-2 text-xs leading-5 text-slate-500">
            {{ getMessage(notification) }}
          </p>

          <p class="mt-2 text-[11px] font-medium text-slate-400">
            {{ formatTime(notification.created_at) }}
          </p>
        </div>

        <button
          type="button"
          aria-label="Delete notification"
          title="Delete notification"
          @click.stop="deleteNotification(notification.id)"
          class="mt-1 rounded-lg p-1.5 text-slate-300 opacity-0 transition hover:bg-red-50 hover:text-red-600 group-hover:opacity-100"
        >
          <Trash2 class="h-4 w-4" />
        </button>
      </button>
    </div>

    <!-- Footer -->
    <button
      type="button"
      @click="viewAll"
      class="w-full border-t border-slate-100 px-4 py-3.5 text-center text-sm font-bold text-[#163B72] transition hover:bg-blue-50"
    >
      View All Notifications
    </button>
  </div>
</template>
