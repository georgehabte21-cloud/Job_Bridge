<template>
  <div class="min-h-screen bg-slate-50 p-4 md:p-8 font-sans text-slate-800">
    <div class="max-w-7xl mx-auto space-y-6">
      <!-- Header -->
      <header
        class="flex flex-col md:flex-row md:items-center md:justify-between border-b border-slate-200 pb-5 gap-4"
      >
        <div>
          <div
            class="flex items-center gap-2 text-xs font-semibold tracking-wider text-slate-500 uppercase"
          >
            <span>Control Plane</span>
            <span class="text-slate-300">/</span>
            <span class="text-blue-600">Administrator Profile</span>
          </div>

          <h1 class="text-3xl font-bold tracking-tight text-slate-900 mt-1">
            My Profile
          </h1>

          <p class="text-sm text-slate-500 mt-1">
            Manage your personal information and account security.
          </p>
        </div>

        <div
          class="flex items-center self-start md:self-center gap-2 px-3 py-1.5 bg-blue-50 border border-blue-200 rounded-full text-xs font-medium text-blue-700"
        >
          <ShieldCheck class="w-4 h-4" />
          SECURE ADMINISTRATOR ACCOUNT
        </div>
      </header>

      <!-- Loading -->
      <div
        v-if="profileStore.loading && !profileStore.profile"
        class="bg-white rounded-xl border border-slate-200 p-10 flex justify-center items-center gap-3"
      >
        <LoaderCircle class="w-5 h-5 animate-spin text-blue-700" />
        <span class="text-sm text-slate-500">Loading your profile...</span>
      </div>

      <!-- Profile Content -->
      <template v-else-if="profileStore.profile">
        <!-- Profile Summary -->
        <section
          class="bg-white rounded-xl border border-slate-200 p-6 flex flex-col sm:flex-row items-center justify-between gap-6 shadow-sm"
        >
          <div
            class="flex flex-col sm:flex-row items-center gap-4 text-center sm:text-left"
          >
            <div
              class="h-16 w-16 bg-slate-900 text-white rounded-lg flex items-center justify-center font-bold text-xl uppercase"
            >
              {{ initials }}
            </div>

            <div>
              <div
                class="flex flex-wrap items-center justify-center sm:justify-start gap-2"
              >
                <h2 class="text-2xl font-bold text-slate-900">
                  {{ profileStore.profile.name }}
                </h2>

                <span
                  class="bg-blue-900 text-white text-[10px] uppercase font-bold tracking-widest px-2 py-0.5 rounded-full"
                >
                  {{ roleLabel }}
                </span>
              </div>

              <div
                class="flex flex-wrap items-center justify-center sm:justify-start gap-x-3 gap-y-1 text-sm text-slate-500 mt-1"
              >
                <span class="font-mono">
                  {{ profileStore.profile.email }}
                </span>

                <span class="text-slate-300 hidden sm:inline">•</span>

                <span
                  class="font-medium flex items-center gap-1"
                  :class="isActive ? 'text-teal-600' : 'text-red-600'"
                >
                  <span
                    class="h-1.5 w-1.5 rounded-full"
                    :class="isActive ? 'bg-teal-500' : 'bg-red-500'"
                  />
                  {{ profileStore.profile.status || "Unknown status" }}
                </span>
              </div>
            </div>
          </div>

          <div class="flex items-center gap-2 text-sm text-slate-500">
            <CalendarDays class="w-4 h-4" />
            Member since {{ formattedCreatedAt }}
          </div>
        </section>

        <!-- Feedback -->
        <div
          v-if="profileStore.error"
          class="flex items-start gap-2 p-4 bg-red-50 border border-red-200 rounded-lg text-sm text-red-700"
        >
          <AlertCircle class="w-5 h-5 shrink-0" />
          {{ profileStore.error }}
        </div>

        <div
          v-if="profileStore.successMessage"
          class="flex items-start gap-2 p-4 bg-teal-50 border border-teal-200 rounded-lg text-sm text-teal-700"
        >
          <CircleCheck class="w-5 h-5 shrink-0" />
          {{ profileStore.successMessage }}
        </div>

        <!-- Profile Sections -->
        <main class="grid grid-cols-1 lg:grid-cols-2 gap-6">
          <PersonalInformation
            :profile="profileStore.profile"
            :saving="profileStore.saving"
            @save="handleUpdateProfile"
          />

          <ChangePassword
            :saving="profileStore.saving"
            :success-message="profileStore.successMessage"
            @save="handleChangePassword"
          />

          <AccountInformation :profile="profileStore.profile" />
        </main>
      </template>

      <!-- Error / Empty State -->
      <div
        v-else
        class="bg-white rounded-xl border border-slate-200 p-8 text-center"
      >
        <AlertCircle class="w-8 h-8 text-red-500 mx-auto mb-3" />
        <h3 class="font-semibold text-slate-800">
          Unable to load your profile
        </h3>
        <p class="text-sm text-slate-500 mt-1">
          {{ profileStore.error || "Please try again." }}
        </p>

        <button
          @click="loadProfile"
          class="mt-4 px-4 py-2 bg-blue-900 text-white rounded-lg text-sm hover:bg-blue-800"
        >
          Try Again
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, onMounted } from "vue";
import {
  ShieldCheck,
  CalendarDays,
  CircleCheck,
  AlertCircle,
  LoaderCircle,
} from "lucide-vue-next";

import { useProfileStore } from "@/stores/profile";

import PersonalInformation from "@/components/admin/profile/PersonalInformation.vue";
import ChangePassword from "@/components/admin/profile/ChangePassword.vue";
import AccountInformation from "@/components/admin/profile/AccountInformation.vue";

const profileStore = useProfileStore();

const initials = computed(() => {
  const name = profileStore.profile?.name || "";

  return name
    .split(" ")
    .filter(Boolean)
    .slice(0, 2)
    .map((part) => part.charAt(0))
    .join("");
});

const roleLabel = computed(() => {
  const roles = profileStore.profile?.roles || [];

  return roles[0]?.name || "Administrator";
});

const isActive = computed(() => profileStore.profile?.status === "active");

const formattedCreatedAt = computed(() => {
  const date = profileStore.profile?.created_at;

  if (!date) return "Not available";

  return new Intl.DateTimeFormat("en", {
    year: "numeric",
    month: "short",
    day: "numeric",
  }).format(new Date(date));
});

async function loadProfile() {
  try {
    await profileStore.fetchProfile();
  } catch {
    // Error is already stored in the Pinia store.
  }
}

async function handleUpdateProfile(data) {
  try {
    await profileStore.updateProfile(data);
  } catch {
    // Error is displayed by the page.
  }
}

async function handleChangePassword(data) {
  try {
    await profileStore.changePassword(data);
  } catch {
    // Error is displayed by the page.
  }
}

onMounted(loadProfile);
</script>
