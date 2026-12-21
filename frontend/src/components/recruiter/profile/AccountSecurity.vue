<template>
  <div
    class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-4"
  >
    <div class="flex gap-3 border-b border-slate-100 pb-3">
      <div class="p-2 bg-slate-50 border border-slate-100 rounded-lg">
        <ShieldCheck class="h-5 w-5 text-slate-500" />
      </div>

      <div>
        <h3 class="font-bold text-slate-900 text-base">Account Security</h3>
        <p class="text-xs text-slate-500">
          Change your account password securely.
        </p>
      </div>
    </div>

    <form class="space-y-4" @submit.prevent="handlePasswordUpdate">
      <div>
        <label class="block text-xs font-semibold text-slate-500 mb-1">
          Current Password
        </label>

        <input
          v-model="passwords.current"
          type="password"
          autocomplete="current-password"
          required
          class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
        />
      </div>

      <div>
        <label class="block text-xs font-semibold text-slate-500 mb-1">
          New Password
        </label>

        <input
          v-model="passwords.new"
          type="password"
          autocomplete="new-password"
          required
          class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
        />
      </div>

      <div>
        <label class="block text-xs font-semibold text-slate-500 mb-1">
          Confirm New Password
        </label>

        <input
          v-model="passwords.confirm"
          type="password"
          autocomplete="new-password"
          required
          class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
        />
      </div>

      <div
        class="space-y-1.5 text-[11px] font-medium bg-slate-50 border border-slate-100 p-3 rounded-lg"
      >
        <p :class="hasMinLength ? 'text-teal-700' : 'text-slate-400'">
          <CheckCircle2 class="inline h-3.5 w-3.5 mr-1" />
          At least 8 characters and one number
        </p>

        <p :class="hasSpecialChar ? 'text-teal-700' : 'text-slate-400'">
          <CheckCircle2 class="inline h-3.5 w-3.5 mr-1" />
          At least one special character
        </p>

        <p
          :class="
            passwords.new === passwords.confirm && passwords.confirm
              ? 'text-teal-700'
              : 'text-slate-400'
          "
        >
          <CheckCircle2 class="inline h-3.5 w-3.5 mr-1" />
          Passwords must match
        </p>
      </div>

      <p v-if="successMessage" class="text-sm text-teal-700">
        {{ successMessage }}
      </p>

      <p v-if="errorMessage" class="text-sm text-rose-700">
        {{ errorMessage }}
      </p>

      <button
        type="submit"
        :disabled="!isValid || loading"
        class="w-full py-2 bg-blue-900 text-white rounded-lg text-xs font-semibold hover:bg-blue-800 disabled:opacity-50 disabled:cursor-not-allowed transition"
      >
        {{ loading ? "Updating..." : "Update Password" }}
      </button>
    </form>
  </div>
</template>

<script setup>
import { reactive, computed, ref } from "vue";
import { CheckCircle2, ShieldCheck } from "lucide-vue-next";
import { useProfileStore } from "@/stores/profile";

const profileStore = useProfileStore();

const loading = ref(false);
const successMessage = ref("");
const errorMessage = ref("");

const passwords = reactive({
  current: "",
  new: "",
  confirm: "",
});

const hasMinLength = computed(() => {
  return passwords.new.length >= 8 && /\d/.test(passwords.new);
});

const hasSpecialChar = computed(() => {
  return /[^A-Za-z0-9]/.test(passwords.new);
});

const passwordsMatch = computed(() => {
  return passwords.confirm.length > 0 && passwords.new === passwords.confirm;
});

const isDifferentPassword = computed(() => {
  return passwords.new.length > 0 && passwords.new !== passwords.current;
});

const isValid = computed(() => {
  return (
    passwords.current.length > 0 &&
    hasMinLength.value &&
    hasSpecialChar.value &&
    passwordsMatch.value &&
    isDifferentPassword.value
  );
});

async function handlePasswordUpdate() {
  if (!isValid.value || loading.value) return;

  loading.value = true;
  errorMessage.value = "";
  successMessage.value = "";

  try {
    const response = await profileStore.changePassword({
      current_password: passwords.current,
      password: passwords.new,
      password_confirmation: passwords.confirm,
    });

    passwords.current = "";
    passwords.new = "";
    passwords.confirm = "";

    successMessage.value =
      response?.message || "Your password was updated successfully.";
  } catch (error) {
    const errors = error.response?.data?.errors;

    if (errors) {
      errorMessage.value = Object.values(errors).flat()[0];
    } else {
      errorMessage.value =
        error.response?.data?.message ||
        profileStore.error ||
        "Unable to update your password. Please try again.";
    }
  } finally {
    loading.value = false;
  }
}
</script>
