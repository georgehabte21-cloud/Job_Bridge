<script setup>
import { computed, ref, onMounted, onBeforeUnmount } from "vue";
import { useRoute, useRouter } from "vue-router";
import { useAuthStore } from "../../stores/auth";
import NotificationDropdown from "../notifications/NotificationDropdown.vue";
import { useNotificationStore } from "../../stores/notification";

import {
  Search,
  ChevronDown,
  LogOut,
  Bell,
  Settings,
  UserRound,
  LoaderCircle,
} from "lucide-vue-next";
const iconComponents = {
  Bell,
  Settings,
};

import { recruiterTopbar } from "../../config/topbar/recruiterTopbar";
import { jobSeekerTopbar } from "../../config/topbar/jobSeekerTopbar";
import { adminTopbar } from "../../config/topbar/adminTopbar";

const props = defineProps({
  role: {
    type: String,
    required: true,
  },
});

const route = useRoute();
const router = useRouter();
const authStore = useAuthStore();
const notificationStore = useNotificationStore();

const isNotificationOpen = ref(false);

const unreadCount = computed(() => notificationStore.unreadCount);

// Automatically refresh notification information.
let notificationPollingInterval = null;

// Refresh notification badge and dropdown data
async function refreshNotificationData() {
  try {
    // Always update the unread badge
    await notificationStore.fetchUnreadCount();

    // Refresh notification list when dropdown is open
    if (isNotificationOpen.value) {
      await notificationStore.fetchNotifications(1);
    }
  } catch (error) {
    console.error("Failed to refresh notifications:", error);
  }
}

function toggleNotifications() {
  isNotificationOpen.value = !isNotificationOpen.value;

  if (isNotificationOpen.value) {
    refreshNotificationData();
  }
}
const isMenuOpen = ref(false);
const isLoggingOut = ref(false);

const configs = {
  recruiter: recruiterTopbar,
  jobseeker: jobSeekerTopbar,
  admin: adminTopbar,
};

const config = computed(() => configs[props.role] ?? recruiterTopbar);

const currentUser = computed(
  () => authStore.user?.data ?? authStore.user ?? null,
);

const displayName = computed(() => currentUser.value?.name ?? "My Account");

const email = computed(() => currentUser.value?.email ?? "");

const initials = computed(() =>
  displayName.value
    .split(" ")
    .filter(Boolean)
    .slice(0, 2)
    .map((part) => part[0].toUpperCase())
    .join(""),
);

const isActionActive = (path) => route.path === path;

function handleOutsideClick(event) {
  if (!event.target.closest("[data-account-menu]")) {
    isMenuOpen.value = false;
  }

  if (!event.target.closest("[data-notification-menu]")) {
    isNotificationOpen.value = false;
  }
}

function handleEscape(event) {
  if (event.key === "Escape") {
    isMenuOpen.value = false;
    isNotificationOpen.value = false;
  }
}

async function handleLogout() {
  if (isLoggingOut.value) return;

  isLoggingOut.value = true;
  isMenuOpen.value = false;

  try {
    await authStore.logout();
  } catch (error) {
    console.error("Logout request failed:", error);
  } finally {
    // The auth store clears the local session even if the API request fails.
    await router.replace({ name: "Login" });
    isLoggingOut.value = false;
  }
}

onMounted(() => {
  document.addEventListener("click", handleOutsideClick);
  document.addEventListener("keydown", handleEscape);

  // Load notification count immediately after login/dashboard loads
  refreshNotificationData();

  // Check for new notifications every 30 seconds
  notificationPollingInterval = window.setInterval(() => {
    refreshNotificationData();
  }, 30000);
});

onBeforeUnmount(() => {
  document.removeEventListener("click", handleOutsideClick);
  document.removeEventListener("keydown", handleEscape);

  // Stop polling when leaving the dashboard
  if (notificationPollingInterval !== null) {
    window.clearInterval(notificationPollingInterval);
    notificationPollingInterval = null;
  }
});
</script>

<template>
  <header
    class="sticky top-0 z-30 flex min-h-20 items-center justify-between gap-4 border-b border-slate-200 bg-white/95 px-5 backdrop-blur sm:px-8"
  >
    <!-- Page heading -->
    <div class="min-w-0">
      <h2 class="truncate text-lg font-bold text-slate-900">
        {{ config.title }}
      </h2>

      <p class="hidden text-sm text-slate-500 sm:block">
        {{ config.subtitle }}
      </p>
    </div>

    <!-- Right side -->
    <div class="flex items-center gap-3">
      <!-- Search -->
      <div
        v-if="config.showSearch"
        class="hidden items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 lg:flex"
      >
        <Search class="h-4 w-4 text-slate-400" />

        <input
          type="search"
          placeholder="Search..."
          aria-label="Search"
          class="w-32 bg-transparent text-sm outline-none placeholder:text-slate-400"
        />
      </div>

      <!-- Configured navigation actions -->

      <!-- Configured navigation actions -->
      <template v-for="action in config.actions" :key="action.to">
        <!-- Notification bell -->
        <div
          v-if="action.icon === 'Bell'"
          data-notification-menu
          class="relative"
        >
          <button
            type="button"
            @click.stop="toggleNotifications"
            :aria-label="action.label"
            :aria-expanded="isNotificationOpen"
            aria-haspopup="true"
            title="Notifications"
            class="relative rounded-xl p-2.5 transition-colors"
            :class="
              isNotificationOpen || isActionActive(action.to)
                ? 'bg-blue-50 text-blue-700'
                : 'text-slate-500 hover:bg-slate-100'
            "
          >
            <Bell class="h-5 w-5" />

            <!-- Unread badge -->
            <span
              v-if="unreadCount > 0"
              class="absolute -right-0.5 -top-0.5 flex h-[18px] min-w-[18px] items-center justify-center rounded-full bg-red-500 px-1 text-[10px] font-bold text-white ring-2 ring-white"
            >
              {{ unreadCount > 99 ? "99+" : unreadCount }}
            </span>
          </button>

          <!-- Shared notification dropdown -->
          <NotificationDropdown
            v-if="isNotificationOpen"
            :role="role"
            @close="isNotificationOpen = false"
          />
        </div>

        <!-- Other navigation actions -->
        <RouterLink
          v-else
          :to="action.to"
          :aria-label="action.label"
          :title="action.label"
          class="relative rounded-xl p-2.5 transition-colors"
          :class="
            isActionActive(action.to)
              ? 'bg-blue-50 text-blue-700'
              : 'text-slate-500 hover:bg-slate-100'
          "
        >
          <component
            :is="iconComponents[action.icon]"
            v-if="iconComponents[action.icon]"
            class="h-5 w-5"
          />
        </RouterLink>
      </template>

      <!-- Account dropdown -->
      <div
        data-account-menu
        class="relative ml-1 border-l border-slate-200 pl-3"
      >
        <button
          type="button"
          @click="isMenuOpen = !isMenuOpen"
          :aria-expanded="isMenuOpen"
          aria-haspopup="true"
          class="flex items-center gap-2 rounded-xl p-1.5 transition hover:bg-slate-50"
        >
          <div
            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-blue-100 text-sm font-bold text-blue-700"
          >
            {{ initials || "CB" }}
          </div>

          <div class="hidden max-w-32 text-left sm:block">
            <p class="truncate text-sm font-semibold text-slate-800">
              {{ displayName }}
            </p>

            <p class="text-xs capitalize text-slate-500">
              {{ role }}
            </p>
          </div>

          <ChevronDown
            class="hidden h-4 w-4 text-slate-400 transition-transform sm:block"
            :class="{ 'rotate-180': isMenuOpen }"
          />
        </button>

        <!-- Dropdown panel -->
        <Transition
          enter-active-class="transition duration-150 ease-out"
          enter-from-class="translate-y-1 opacity-0"
          enter-to-class="translate-y-0 opacity-100"
          leave-active-class="transition duration-100 ease-in"
          leave-from-class="translate-y-0 opacity-100"
          leave-to-class="translate-y-1 opacity-0"
        >
          <div
            v-if="isMenuOpen"
            class="absolute right-0 top-full z-50 mt-3 w-64 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xl"
          >
            <!-- User information -->
            <div class="border-b border-slate-100 p-4">
              <p class="truncate text-sm font-bold text-slate-900">
                {{ displayName }}
              </p>

              <p class="mt-1 truncate text-xs text-slate-500">
                {{ email }}
              </p>

              <span
                class="mt-3 inline-flex rounded-full bg-blue-50 px-2.5 py-1 text-[10px] font-bold capitalize text-blue-700"
              >
                {{ role }}
              </span>
            </div>

            <!-- Account options -->
            <div class="p-2">
              <button
                type="button"
                @click="isMenuOpen = false"
                class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-left text-sm font-medium text-slate-600 transition hover:bg-slate-50"
              >
                <UserRound class="h-4 w-4" />
                Account
              </button>

              <!-- Logout -->
              <button
                type="button"
                @click="handleLogout"
                :disabled="isLoggingOut"
                class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-left text-sm font-semibold text-red-600 transition hover:bg-red-50 disabled:cursor-not-allowed disabled:opacity-60"
              >
                <LoaderCircle
                  v-if="isLoggingOut"
                  class="h-4 w-4 animate-spin"
                />

                <LogOut v-else class="h-4 w-4" />

                {{ isLoggingOut ? "Logging out..." : "Log out" }}
              </button>
            </div>
          </div>
        </Transition>
      </div>
    </div>
  </header>
</template>
