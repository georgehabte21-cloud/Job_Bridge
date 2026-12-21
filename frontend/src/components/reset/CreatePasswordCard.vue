<template>
  <div
    class="w-full max-w-xl bg-white rounded-2xl border border-gray-100 shadow-xl overflow-hidden text-center"
  >
    <div class="h-1.5 w-full bg-blue-800"></div>

    <div class="p-8 md:p-10 flex flex-col items-center">
      <!-- Expired or invalid link -->
      <template v-if="linkInvalid">
        <div
          class="w-16 h-16 bg-red-50 rounded-full flex items-center justify-center text-red-600 mb-6"
        >
          <ClockIcon class="w-6 h-6 stroke-[2.5]" />
        </div>

        <h2 class="text-2xl font-bold text-gray-900 md:text-3xl">
          Invalid or Expired Link
        </h2>

        <p class="text-sm text-gray-500 mt-2 max-w-sm leading-relaxed">
          This password reset link is missing, invalid, or expired. Please
          request a new recovery link.
        </p>

        <RouterLink
          to="/forgot-password"
          class="mt-6 w-full max-w-xs bg-[#031B4e] text-white py-3 rounded-lg font-semibold text-sm hover:bg-[#021235] transition-all shadow-sm"
        >
          Request New Link
        </RouterLink>
      </template>

      <!-- Success -->
      <template v-else-if="success">
        <div
          class="w-16 h-16 bg-emerald-50 rounded-full flex items-center justify-center text-emerald-600 mb-6"
        >
          <CheckCircle2Icon class="w-6 h-6 stroke-[2.5]" />
        </div>

        <h2 class="text-2xl font-bold text-gray-900 md:text-3xl">
          Password Updated
        </h2>

        <p class="text-sm text-gray-500 mt-2 max-w-sm leading-relaxed">
          Your password has been reset successfully. You can now sign in using
          your new password.
        </p>

        <RouterLink
          to="/login"
          class="mt-6 w-full max-w-xs bg-[#031B4e] text-white py-3 rounded-lg font-semibold text-sm hover:bg-[#021235] transition-all shadow-sm"
        >
          Proceed to Sign In
        </RouterLink>
      </template>

      <!-- Reset form -->
      <template v-else>
        <div
          class="relative w-16 h-16 bg-blue-50 rounded-full flex items-center justify-center text-blue-600 mb-5"
        >
          <LockIcon class="w-6 h-6 stroke-[2.5]" />
          <div
            class="absolute -bottom-1 -right-1 bg-emerald-600 text-white p-1 rounded-full border-2 border-white shadow-sm"
          >
            <ShieldCheckIcon class="w-3.5 h-3.5" />
          </div>
        </div>

        <h2 class="text-2xl font-bold text-gray-900 md:text-3xl">
          Create a New Password
        </h2>

        <p class="text-sm text-gray-500 mt-2 max-w-sm leading-relaxed">
          Choose a strong password to secure your CareerBridge account.
        </p>

        <form
          @submit.prevent="handleSubmit"
          class="w-full mt-8 space-y-5 text-left"
        >
          <div>
            <div class="flex justify-between items-center mb-1.5">
              <label class="block text-xs font-bold text-gray-700">
                New Password <span class="text-red-500">*</span>
              </label>
              <span class="text-xs text-gray-400">Min. 8 characters</span>
            </div>

            <div class="relative rounded-lg shadow-sm">
              <div
                class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400"
              >
                <LockIcon class="w-4 h-4" />
              </div>

              <input
                v-model="password"
                :type="showNewPassword ? 'text' : 'password'"
                placeholder="Enter new password"
                required
                minlength="8"
                autocomplete="new-password"
                class="block w-full pl-10 pr-10 py-2.5 bg-gray-50/40 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-transparent transition-all"
                :class="
                  passwordError
                    ? 'border-red-300 focus:ring-red-500'
                    : 'border-gray-200'
                "
                @input="clearErrors"
              />

              <button
                type="button"
                @click="showNewPassword = !showNewPassword"
                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-gray-600"
                :aria-label="
                  showNewPassword ? 'Hide password' : 'Show password'
                "
              >
                <EyeIcon v-if="!showNewPassword" class="w-4 h-4" />
                <EyeOffIcon v-else class="w-4 h-4" />
              </button>
            </div>

            <div class="flex justify-between text-[11px] text-gray-400 mt-1">
              <span>Security Strength:</span>
              <span
                :class="
                  password.length >= 8
                    ? 'text-emerald-600 font-bold'
                    : 'text-gray-400'
                "
              >
                {{
                  password.length >= 8 ? "Minimum length met" : "Enter password"
                }}
              </span>
            </div>
          </div>

          <div>
            <label class="block text-xs font-bold text-gray-700 mb-1.5">
              Confirm New Password <span class="text-red-500">*</span>
            </label>

            <div class="relative rounded-lg shadow-sm">
              <div
                class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400"
              >
                <LockIcon class="w-4 h-4" />
              </div>

              <input
                v-model="confirmPassword"
                :type="showConfirmPassword ? 'text' : 'password'"
                placeholder="Repeat your new password"
                required
                minlength="8"
                autocomplete="new-password"
                class="block w-full pl-10 pr-10 py-2.5 bg-gray-50/40 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-transparent transition-all"
                :class="
                  confirmPassword && confirmPassword !== password
                    ? 'border-red-300 focus:ring-red-500'
                    : 'border-gray-200'
                "
                @input="clearErrors"
              />

              <button
                type="button"
                @click="showConfirmPassword = !showConfirmPassword"
                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-gray-600"
                :aria-label="
                  showConfirmPassword ? 'Hide password' : 'Show password'
                "
              >
                <EyeIcon v-if="!showConfirmPassword" class="w-4 h-4" />
                <EyeOffIcon v-else class="w-4 h-4" />
              </button>
            </div>

            <p
              v-if="confirmPassword && confirmPassword !== password"
              class="text-xs font-semibold text-red-600 mt-1.5"
            >
              Passwords do not match.
            </p>
          </div>

          <p
            v-if="errorMessage"
            role="alert"
            class="text-sm font-medium text-red-600 bg-red-50 border border-red-100 rounded-lg p-3"
          >
            {{ errorMessage }}
          </p>

          <button
            type="submit"
            :disabled="loading"
            class="w-full bg-[#031B4e] text-white py-3 rounded-lg font-semibold text-sm hover:bg-[#021235] transition-all flex items-center justify-center gap-2 shadow-sm disabled:bg-slate-400 disabled:cursor-not-allowed"
          >
            <span v-if="loading">Updating Password...</span>
            <span v-else class="inline-flex items-center gap-2">
              Reset Password <ArrowRightIcon class="w-4 h-4" />
            </span>
          </button>
        </form>
      </template>
    </div>

    <div
      class="bg-slate-50 border-t border-gray-100 px-6 py-4 flex flex-wrap justify-between items-center gap-3 text-xs text-gray-400 font-medium"
    >
      <div class="flex items-center gap-1.5">
        <FingerprintIcon class="w-3.5 h-3.5" />
        <span>Secure Connection</span>
      </div>

      <div class="flex items-center gap-1.5">
        <ShieldAlertIcon class="w-3.5 h-3.5" />
        <span>Password Protection</span>
      </div>

      <div
        class="w-full md:w-auto text-center md:text-right border-t md:border-t-0 border-gray-200/60 pt-2 md:pt-0"
      >
        CareerBridge
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, ref } from "vue";
import { useRoute, RouterLink } from "vue-router";
import { useAuthStore } from "../../stores/auth";
import {
  LockIcon,
  ShieldCheckIcon,
  EyeIcon,
  EyeOffIcon,
  ArrowRightIcon,
  CheckCircle2Icon,
  ClockIcon,
  FingerprintIcon,
  ShieldAlertIcon,
} from "lucide-vue-next";

const route = useRoute();
const authStore = useAuthStore();

const password = ref("");
const confirmPassword = ref("");
const showNewPassword = ref(false);
const showConfirmPassword = ref(false);
const loading = ref(false);
const success = ref(false);
const linkInvalid = ref(false);
const errorMessage = ref("");
const passwordError = ref(false);

const token = computed(() =>
  typeof route.query.token === "string" ? route.query.token : "",
);

const email = computed(() =>
  typeof route.query.email === "string" ? route.query.email : "",
);

if (!token.value || !email.value) {
  linkInvalid.value = true;
}

function clearErrors() {
  errorMessage.value = "";
  passwordError.value = false;
}

async function handleSubmit() {
  clearErrors();

  if (!token.value || !email.value) {
    linkInvalid.value = true;
    return;
  }

  if (password.value.length < 8) {
    passwordError.value = true;
    errorMessage.value = "Your password must contain at least 8 characters.";
    return;
  }

  if (password.value !== confirmPassword.value) {
    errorMessage.value = "Passwords do not match.";
    return;
  }

  loading.value = true;

  try {
    await authStore.resetPassword({
      token: token.value,
      email: email.value,
      password: password.value,
      password_confirmation: confirmPassword.value,
    });

    success.value = true;
    password.value = "";
    confirmPassword.value = "";
  } catch (error) {
    const status = error.response?.status;
    const data = error.response?.data;
    const validationErrors = data?.errors;

    if (
      status === 422 &&
      (validationErrors?.token ||
        validationErrors?.email ||
        data?.message?.toLowerCase().includes("token"))
    ) {
      linkInvalid.value = true;
    } else if (status === 422 && validationErrors) {
      errorMessage.value =
        Object.values(validationErrors).flat()[0] ||
        "Please check your password and try again.";
    } else if (status === 429) {
      errorMessage.value = "Too many attempts. Please wait and try again.";
    } else {
      errorMessage.value =
        data?.message || "Unable to reset your password. Please try again.";
    }
  } finally {
    loading.value = false;
  }
}
</script>
