<template>
  <section
    class="space-y-4 rounded-xl border border-slate-200 bg-white p-6 shadow-sm"
  >
    <div class="flex gap-3">
      <div class="rounded-lg bg-slate-100 p-2 text-slate-600">
        <LockKeyhole class="h-5 w-5" />
      </div>

      <div>
        <h3 class="text-base font-bold text-slate-900">Account Security</h3>
        <p class="mt-0.5 text-xs text-slate-500">
          Update your account password.
        </p>
      </div>
    </div>

    <form class="space-y-3.5" @submit.prevent="updatePassword">
      <div>
        <label class="mb-1 block text-xs font-semibold text-slate-500">
          Current Password
        </label>
        <input
          v-model="form.current_password"
          type="password"
          autocomplete="current-password"
          required
          class="security-input"
          placeholder="Enter current password"
        />
      </div>

      <div>
        <label class="mb-1 block text-xs font-semibold text-slate-500">
          New Password
        </label>
        <input
          v-model="form.password"
          type="password"
          autocomplete="new-password"
          required
          minlength="8"
          class="security-input"
          placeholder="Enter new password"
        />
      </div>

      <div>
        <label class="mb-1 block text-xs font-semibold text-slate-500">
          Confirm New Password
        </label>
        <input
          v-model="form.password_confirmation"
          type="password"
          autocomplete="new-password"
          required
          minlength="8"
          class="security-input"
          placeholder="Confirm new password"
        />
      </div>

      <p v-if="localError" class="text-xs text-red-600">
        {{ localError }}
      </p>

      <button
        type="submit"
        :disabled="profileStore.saving"
        class="flex w-full items-center justify-center gap-2 rounded-lg bg-blue-950 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-blue-900 disabled:cursor-not-allowed disabled:opacity-50"
      >
        <LoaderCircle v-if="profileStore.saving" class="h-4 w-4 animate-spin" />
        <LockKeyhole v-else class="h-4 w-4" />

        {{ profileStore.saving ? "Updating..." : "Update Password" }}
      </button>
    </form>

    <p v-if="profileStore.successMessage" class="text-xs text-teal-700">
      {{ profileStore.successMessage }}
    </p>

    <p v-if="profileStore.error" class="text-xs text-red-600">
      {{ profileStore.error }}
    </p>
  </section>
</template>

<script setup>
import { reactive, ref } from "vue";
import { LockKeyhole, LoaderCircle } from "lucide-vue-next";
import { useProfileStore } from "../../../stores/profile";

const profileStore = useProfileStore();

const localError = ref("");

const form = reactive({
  current_password: "",
  password: "",
  password_confirmation: "",
});

async function updatePassword() {
  localError.value = "";
  profileStore.clearMessages();

  if (form.password !== form.password_confirmation) {
    localError.value = "The new password and confirmation do not match.";
    return;
  }

  try {
    await profileStore.changePassword({
      current_password: form.current_password,
      password: form.password,
      password_confirmation: form.password_confirmation,
    });

    form.current_password = "";
    form.password = "";
    form.password_confirmation = "";
  } catch (error) {
    // The profile store displays the backend validation message.
  }
}
</script>

<style scoped>
.security-input {
  @apply w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 font-mono text-sm transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20;
}
</style>
