<template>
  <div
    class="w-full max-w-xl bg-white rounded-2xl border border-gray-100 shadow-xl overflow-hidden text-center"
  >
    <div class="h-1.5 w-full bg-blue-800"></div>

    <div class="p-8 md:p-10 flex flex-col items-center">
      <div
        class="relative w-16 h-16 bg-blue-50 rounded-full flex items-center justify-center text-blue-600 mb-6"
      >
        <RotateCcwIcon class="w-6 h-6 stroke-[2.5]" />
        <div
          class="absolute -bottom-1 -right-1 bg-emerald-600 text-white p-1 rounded-full border-2 border-white shadow-sm"
        >
          <ShieldCheckIcon class="w-3.5 h-3.5" />
        </div>
      </div>

      <template v-if="sent">
        <h2 class="text-2xl font-bold text-[#031B4e] md:text-3xl">
          Check Your Email
        </h2>

        <p class="text-sm text-gray-500 mt-2 max-w-sm leading-relaxed mx-auto">
          If an account matches
          <span class="font-bold text-gray-800">{{ email }}</span
          >, password reset instructions will be sent to that address.
        </p>

        <div
          class="w-full mt-6 p-4 bg-emerald-50 border border-emerald-100 rounded-xl text-emerald-800 text-xs font-medium flex items-center gap-2 text-left"
        >
          <ShieldCheckIcon class="w-4 h-4 text-emerald-600 shrink-0" />
          If you don't receive the email, check your spam folder or try again
          later.
        </div>

        <button
          type="button"
          @click="sent = false"
          class="mt-5 text-sm font-semibold text-blue-700 hover:underline"
        >
          Try another email address
        </button>
      </template>

      <template v-else>
        <h2 class="text-2xl font-bold text-gray-900 md:text-3xl">
          Forgot Your Password?
        </h2>

        <p class="text-sm text-gray-500 mt-2 max-w-sm leading-relaxed mx-auto">
          Enter the email address associated with your account. If an account
          matches, we'll send reset instructions.
        </p>

        <form
          @submit.prevent="handleSubmit"
          class="w-full mt-8 space-y-5 text-left"
        >
          <div>
            <div class="flex justify-between items-center mb-1.5">
              <label class="block text-xs font-bold text-gray-700">
                Work or Personal Email
                <span class="text-red-500">*</span>
              </label>
              <span class="text-xs font-semibold text-gray-400">
                Reset link valid for 60m
              </span>
            </div>

            <div class="relative rounded-lg shadow-sm">
              <div
                class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400"
              >
                <AtSignIcon class="w-4 h-4" />
              </div>

              <input
                v-model.trim="email"
                type="email"
                autocomplete="email"
                :disabled="loading"
                placeholder="you@example.com"
                required
                :aria-invalid="Boolean(errorMessage)"
                class="block w-full pl-10 pr-10 py-2.5 bg-gray-50/40 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-transparent transition-all disabled:opacity-60"
              />

              <button
                v-if="email && !loading"
                type="button"
                @click="email = ''"
                aria-label="Clear email"
                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-gray-600"
              >
                <XCircleIcon class="w-4 h-4" />
              </button>
            </div>

            <p
              v-if="errorMessage"
              role="alert"
              class="text-xs font-semibold text-red-600 mt-2"
            >
              {{ errorMessage }}
            </p>
          </div>

          <button
            type="submit"
            :disabled="loading"
            class="w-full bg-[#031B4e] text-white py-3 rounded-lg font-semibold text-sm hover:bg-[#021235] transition-all flex items-center justify-center gap-2 shadow-sm disabled:bg-slate-400 disabled:cursor-not-allowed"
          >
            <span v-if="loading">Sending Request...</span>
            <span v-else class="inline-flex items-center gap-2">
              Send Reset Link
              <ArrowRightIcon class="w-4 h-4" />
            </span>
          </button>
        </form>
      </template>

      <div class="mt-6 pt-1">
        <RouterLink
          to="/login"
          class="inline-flex items-center gap-1.5 text-sm font-semibold text-gray-500 hover:text-gray-900 transition-colors"
        >
          <ArrowLeftIcon class="w-4 h-4" />
          Back to Sign In
        </RouterLink>
      </div>
    </div>

    <div
      class="bg-slate-50 border-t border-gray-100 px-8 py-3.5 flex justify-between items-center text-xs text-gray-400 font-medium"
    >
      <div class="flex items-center gap-1.5">
        <LockIcon class="w-3.5 h-3.5 text-gray-400" />
        <span>Secure Connection</span>
      </div>
      <div>Password Recovery</div>
    </div>
  </div>
</template>

<script setup>
import { ref } from "vue";
import { RouterLink } from "vue-router";
import {
  RotateCcwIcon,
  ShieldCheckIcon,
  AtSignIcon,
  XCircleIcon,
  ArrowRightIcon,
  ArrowLeftIcon,
  LockIcon,
} from "lucide-vue-next";
import { useAuthStore } from "../../stores/auth";

const authStore = useAuthStore();

const email = ref("");
const loading = ref(false);
const sent = ref(false);
const errorMessage = ref("");

async function handleSubmit() {
  errorMessage.value = "";

  if (!email.value.trim()) {
    errorMessage.value = "Please enter your email address.";
    return;
  }

  loading.value = true;

  try {
    await authStore.forgotPassword({
      email: email.value.trim(),
    });

    // The backend deliberately uses a generic response.
    sent.value = true;
  } catch (error) {
    const status = error.response?.status;
    const response = error.response?.data;

    if (status === 429) {
      errorMessage.value =
        response?.message ||
        "Please wait before requesting another reset link.";
    } else if (response?.errors?.email?.[0]) {
      errorMessage.value = response.errors.email[0];
    } else {
      errorMessage.value =
        response?.message ||
        "We couldn't process your request. Please try again.";
    }
  } finally {
    loading.value = false;
  }
}
</script>
