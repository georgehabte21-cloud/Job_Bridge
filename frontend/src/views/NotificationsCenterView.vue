<template>
  <div class="min-h-screen bg-slate-50 font-sans text-slate-800">
    <div class="max-w-7xl mx-auto p-4 md:p-8 space-y-6">
      <!-- Header -->
      <NotificationsActionHeader
        @search="searchQuery = $event"
        @preferences="openPreferences"
      />

      <!-- Statistics -->
      <TelemetrySummaryStats />

      <!-- Filters -->
      <FilterControlPills
        @category-change="selectedCategory = $event"
        @reset="resetFilters"
      />

      <!-- Notifications -->
      <main class="space-y-6">
        <!-- Loading -->
        <div
          v-if="notificationStore.loading"
          class="bg-white border border-slate-200 rounded-xl p-10 text-center"
        >
          <p class="text-sm text-slate-500">Loading your notifications...</p>
        </div>

        <!-- Error -->
        <div
          v-else-if="notificationStore.error"
          class="bg-white border border-red-200 rounded-xl p-6 text-center"
        >
          <p class="text-sm text-red-600">
            {{ notificationStore.error }}
          </p>

          <button
            @click="loadNotifications"
            class="mt-3 text-sm font-semibold text-blue-800 hover:underline"
          >
            Try again
          </button>
        </div>

        <!-- Notification Groups -->
        <template v-else>
          <section
            v-for="group in groupedNotifications"
            :key="group.key"
            class="space-y-3"
          >
            <div
              class="flex items-center gap-2 text-xs font-bold text-slate-400 uppercase tracking-wider"
            >
              <span>{{ group.label }}</span>
              <span class="text-slate-300 font-normal lowercase font-sans">
                • {{ group.description }}
              </span>
            </div>

            <NotificationItemRow
              v-for="notification in group.items"
              :key="notification.id"
              :type="getNotificationType(notification)"
              :type-label="getNotificationTypeLabel(notification)"
              :time="formatNotificationDate(notification.created_at)"
              :is-unread="!notification.is_read"
              :title="getNotificationTitle(notification)"
              :description="getNotificationMessage(notification)"
              action-text="View Details"
              :icon-type="getNotificationIcon(notification)"
              @open="openNotification(notification)"
              @mark-read="markNotificationAsRead(notification)"
              @delete="deleteNotification(notification)"
            />
          </section>

          <!-- Empty State -->
          <div
            v-if="groupedNotifications.length === 0"
            class="bg-white border border-slate-200 rounded-xl p-12 text-center"
          >
            <div
              class="mx-auto mb-3 w-12 h-12 rounded-full bg-slate-100 flex items-center justify-center text-slate-400"
            >
              <svg
                xmlns="http://www.w3.org/2000/svg"
                class="w-6 h-6"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1"
                />
              </svg>
            </div>

            <h3 class="text-sm font-bold text-slate-800">
              No notifications found
            </h3>

            <p class="mt-1 text-sm text-slate-500">
              You don't have any notifications matching your filters.
            </p>
          </div>

          <!-- Pagination -->
          <div
            v-if="notificationStore.lastPage > 1"
            class="flex flex-col sm:flex-row items-center justify-between gap-3 bg-white border border-slate-200 rounded-xl p-4"
          >
            <p class="text-xs text-slate-500">
              Page {{ notificationStore.currentPage }} of
              {{ notificationStore.lastPage }}
            </p>

            <div class="flex items-center gap-2">
              <button
                type="button"
                :disabled="notificationStore.currentPage <= 1"
                @click="
                  notificationStore.changePage(
                    notificationStore.currentPage - 1,
                  )
                "
                class="px-3 py-2 text-xs font-semibold rounded-lg border border-slate-200 disabled:opacity-40 disabled:cursor-not-allowed hover:bg-slate-50"
              >
                Previous
              </button>

              <button
                type="button"
                :disabled="
                  notificationStore.currentPage >= notificationStore.lastPage
                "
                @click="
                  notificationStore.changePage(
                    notificationStore.currentPage + 1,
                  )
                "
                class="px-3 py-2 text-xs font-semibold rounded-lg border border-slate-200 disabled:opacity-40 disabled:cursor-not-allowed hover:bg-slate-50"
              >
                Next
              </button>
            </div>
          </div>
        </template>
      </main>
    </div>
  </div>
</template>

<script setup>
import { computed, onMounted, ref } from "vue";
import { useRouter } from "vue-router";

import NotificationsActionHeader from "@/components/notifications/NotificationsActionHeader.vue";
import TelemetrySummaryStats from "@/components/notifications/TelemetrySummaryStats.vue";
import FilterControlPills from "@/components/notifications/FilterControlPills.vue";
import NotificationItemRow from "@/components/notifications/NotificationItemRow.vue";

import { useNotificationStore } from "@/stores/notification";

const router = useRouter();
const notificationStore = useNotificationStore();

const searchQuery = ref("");
const selectedCategory = ref("all");

onMounted(loadNotifications);

async function loadNotifications() {
  try {
    await Promise.all([
      notificationStore.fetchNotifications(1),
      notificationStore.fetchUnreadCount(),
    ]);
  } catch (error) {
    console.error("Unable to load notifications:", error);
  }
}

// Get notification title from Laravel notification data.
function getNotificationTitle(notification) {
  return (
    notification.data?.title || notification.data?.subject || "Notification"
  );
}

// Get notification message from Laravel notification data.
function getNotificationMessage(notification) {
  return (
    notification.data?.message ||
    notification.data?.description ||
    "You have a new notification."
  );
}

// Determine notification category.
function getNotificationCategory(notification) {
  const event = String(notification.data?.event || "").toLowerCase();
  const type = String(notification.type || "").toLowerCase();

  if (
    event.includes("company") ||
    event.includes("job") ||
    event.includes("application")
  ) {
    if (event.includes("company")) return "company";
    return "application";
  }

  if (
    event.includes("password") ||
    event.includes("security") ||
    event.includes("suspend") ||
    event.includes("reactivat") ||
    type.includes("security")
  ) {
    return "security";
  }

  return "account";
}

function getNotificationType(notification) {
  return getNotificationCategory(notification) === "security"
    ? "SECURITY"
    : "JOB_SEEKER";
}

function getNotificationTypeLabel(notification) {
  const category = getNotificationCategory(notification);

  const labels = {
    application: "Application",
    company: "Company",
    security: "Security",
    account: "Account",
  };

  return labels[category];
}

function getNotificationIcon(notification) {
  const event = String(notification.data?.event || "").toLowerCase();
  const title = getNotificationTitle(notification).toLowerCase();

  if (event.includes("approval") || title.includes("approved")) {
    return "check";
  }

  if (event.includes("reject") || title.includes("rejected")) {
    return "alert";
  }

  if (event.includes("application") || title.includes("shortlisted")) {
    return "star";
  }

  if (
    event.includes("password") ||
    event.includes("security") ||
    title.includes("password")
  ) {
    return "shield";
  }

  return "bell";
}

// Format notification time.
function formatNotificationDate(dateValue) {
  if (!dateValue) return "Date unavailable";

  const date = new Date(dateValue);

  if (Number.isNaN(date.getTime())) {
    return "Date unavailable";
  }

  const now = new Date();
  const difference = Math.max(0, now.getTime() - date.getTime());
  const minutes = Math.floor(difference / 60000);

  if (minutes < 1) return "Just now";
  if (minutes < 60) return `${minutes} mins ago`;

  const hours = Math.floor(minutes / 60);

  if (hours < 24 && date.toDateString() === now.toDateString()) {
    return `${hours} hours ago`;
  }

  return date.toLocaleString(undefined, {
    dateStyle: "medium",
    timeStyle: "short",
  });
}

// Group notifications by date.
function getDateGroup(dateValue) {
  if (!dateValue) return "earlier";

  const date = new Date(dateValue);

  if (Number.isNaN(date.getTime())) return "earlier";

  const today = new Date();
  const yesterday = new Date();
  yesterday.setDate(today.getDate() - 1);

  if (date.toDateString() === today.toDateString()) {
    return "today";
  }

  if (date.toDateString() === yesterday.toDateString()) {
    return "yesterday";
  }

  return "earlier";
}

// Search and category filtering on the currently loaded page.
const filteredNotifications = computed(() => {
  const search = searchQuery.value.trim().toLowerCase();

  return notificationStore.notifications.filter((notification) => {
    const title = getNotificationTitle(notification).toLowerCase();
    const message = getNotificationMessage(notification).toLowerCase();

    const matchesSearch =
      !search || title.includes(search) || message.includes(search);

    const matchesCategory =
      selectedCategory.value === "all" ||
      getNotificationCategory(notification) === selectedCategory.value;

    return matchesSearch && matchesCategory;
  });
});

// Create Today, Yesterday, and Earlier groups.
const groupedNotifications = computed(() => {
  const definitions = [
    { key: "today", label: "Today", description: "Recent" },
    { key: "yesterday", label: "Yesterday", description: "Prior 24h" },
    { key: "earlier", label: "Earlier", description: "Archives" },
  ];

  return definitions
    .map((group) => ({
      ...group,
      items: filteredNotifications.value.filter(
        (notification) => getDateGroup(notification.created_at) === group.key,
      ),
    }))
    .filter((group) => group.items.length > 0);
});

// Mark one notification as read.
async function markNotificationAsRead(notification) {
  try {
    await notificationStore.markAsRead(notification.id);
  } catch (error) {
    console.error("Unable to mark notification as read:", error);
  }
}

// Delete one notification.
async function deleteNotification(notification) {
  try {
    await notificationStore.deleteNotification(notification.id);
  } catch (error) {
    console.error("Unable to delete notification:", error);
  }
}

// Open notification and navigate only when the backend supplies an internal URL.
async function openNotification(notification) {
  try {
    if (!notification.is_read) {
      await notificationStore.markAsRead(notification.id);
    }

    const target =
      notification.data?.action_url ||
      notification.data?.frontend_url ||
      notification.data?.url;

    if (
      typeof target === "string" &&
      target.startsWith("/") &&
      !target.startsWith("//")
    ) {
      await router.push(target);
    }
  } catch (error) {
    console.error("Unable to open notification:", error);
  }
}

function resetFilters() {
  searchQuery.value = "";
  selectedCategory.value = "all";
}

function openPreferences() {
  // Connect this after confirming the notification preferences route.
  console.info("Notification preferences will be connected next.");
}
</script>
