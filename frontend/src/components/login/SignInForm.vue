<template>
  <div
    class="w-full max-w-xl bg-white p-8 md:p-10 rounded-2xl border border-gray-100 shadow-md"
  >
    <h2 class="text-2xl font-bold text-gray-900 md:text-3xl">Welcome Back</h2>

    <p class="text-sm text-gray-500 mt-1.5">
      Sign in to continue to your candidate or recruiter portal.
    </p>

    <div
      class="mt-6 flex gap-3 p-4 bg-blue-50/60 border border-blue-100/80 rounded-xl text-left"
    >
      <FileTextIcon class="w-5 h-5 text-blue-600 shrink-0 mt-0.5" />
      <div>
        <h4 class="text-xs font-bold text-blue-900">
          Applying for Senior Full-Stack Engineer at Stripe?
        </h4>
        <p class="text-xs text-blue-700/90 mt-0.5 leading-relaxed">
          Sign in to complete your submission without losing your drafted
          portfolio links.
        </p>
      </div>
    </div>

    <div
      v-if="successMessage"
      role="status"
      class="mt-5 rounded-lg border border-green-200 bg-green-50 p-3 text-sm text-green-800"
    >
      {{ successMessage }}
    </div>

    <p v-if="errors.email" class="mt-1 text-xs text-red-600">
      {{ errors.email }}
    </p>

    <form @submit.prevent="handleLogin" class="mt-6 space-y-5">
      <div>
        <label class="block text-xs font-bold text-gray-700 mb-1.5">
          Work or Personal Email <span class="text-red-500">*</span>
        </label>

        <div class="relative rounded-lg shadow-sm">
          <div
            class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400"
          >
            <MailIcon class="w-4 h-4" />
          </div>

          <input
            v-model.trim="form.email"
            type="email"
            autocomplete="username"
            placeholder="sarah.jenkins@company.com"
            required
            :aria-invalid="Boolean(errors.email)"
            class="block w-full pl-10 pr-4 py-2.5 bg-gray-50/40 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-transparent transition-all"
          />
        </div>
      </div>

      <div>
        <div class="flex justify-between items-center mb-1.5">
          <label class="block text-xs font-bold text-gray-700">
            Password <span class="text-red-500">*</span>
          </label>

          <RouterLink
            to="/forgot-password"
            class="text-xs font-semibold text-blue-600 hover:underline"
          >
            Forgot Password?
          </RouterLink>
        </div>

        <div class="relative rounded-lg shadow-sm">
          <div
            class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400"
          >
            <LockIcon class="w-4 h-4" />
          </div>

          <input
            v-model="form.password"
            :type="showPassword ? 'text' : 'password'"
            autocomplete="current-password"
            placeholder="Enter your password"
            required
            :aria-invalid="Boolean(errors.password)"
            class="block w-full pl-10 pr-10 py-2.5 bg-gray-50/40 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-transparent transition-all"
          />

          <button
            type="button"
            @click="showPassword = !showPassword"
            :aria-label="showPassword ? 'Hide password' : 'Show password'"
            class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-gray-600"
          >
            <EyeIcon v-if="!showPassword" class="w-4 h-4" />
            <EyeOffIcon v-else class="w-4 h-4" />
          </button>
        </div>

        <p v-if="errors.password" class="mt-1 text-xs text-red-600">
          {{ errors.password }}
        </p>
      </div>

      <div class="flex items-center justify-between pt-1">
        <label class="flex items-center gap-2.5 cursor-pointer select-none">
          <input
            type="checkbox"
            v-model="form.rememberMe"
            class="w-4 h-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500 transition-colors"
          />
          <span class="text-xs font-medium text-gray-600">
            Remember me on this device
          </span>
        </label>

        <span class="text-xs font-semibold text-gray-500">
          Secure sign in
        </span>
      </div>

      <button
        type="submit"
        :disabled="authStore.loading"
        class="w-full bg-[#031B4e] text-white py-3 rounded-lg font-semibold text-sm hover:bg-[#021235] transition-all mt-4 flex items-center justify-center gap-2 shadow-sm disabled:opacity-60 disabled:cursor-not-allowed"
      >
        <span v-if="authStore.loading">Signing in...</span>
        <template v-else>
          Sign In
          <ArrowRightIcon class="w-4 h-4" />
        </template>
      </button>
    </form>

    <div class="text-center mt-6 space-y-3">
      <div class="text-sm text-gray-600">
        Don't have an account?
        <RouterLink
          to="/register"
          class="text-blue-600 font-semibold hover:underline"
        >
          Create Account
        </RouterLink>
      </div>

      <div>
        <RouterLink
          to="/"
          class="inline-flex items-center gap-1 text-xs text-gray-500 font-medium hover:text-gray-800 transition-colors"
        >
          <ArrowLeftIcon class="w-3.5 h-3.5" />
          Explore open positions without signing in
        </RouterLink>
      </div>
    </div>
  </div>
</template>

<script setup>
import { reactive, ref } from "vue";
import { useRoute, useRouter, RouterLink } from "vue-router";
import { usePermissionStore } from "../../stores/permission";
import {
  MailIcon,
  LockIcon,
  EyeIcon,
  EyeOffIcon,
  ArrowRightIcon,
  ArrowLeftIcon,
  FileTextIcon,
} from "lucide-vue-next";
import { useAuthStore } from "../../stores/auth";

const authStore = useAuthStore();
const router = useRouter();
const route = useRoute();

const showPassword = ref(false);
const successMessage = ref("");

const form = reactive({
  email: "",
  password: "",
  rememberMe: true,
});

const errors = reactive({
  email: "",
  password: "",
  general: "",
});

function clearErrors() {
  errors.email = "";
  errors.password = "";
  errors.general = "";
  successMessage.value = "";
}

function displayLoginError(error) {
  const response = error.response?.data;
  const validationErrors = response?.errors ?? {};

  errors.email = validationErrors.email?.[0] ?? "";
  errors.password = validationErrors.password?.[0] ?? "";

  if (!errors.email && !errors.password) {
    errors.general =
      response?.message ||
      "Unable to sign in. Please check your details and try again.";
  }
}

async function handleLogin() {
  clearErrors();

  if (!form.email.trim() || !form.password) {
    errors.general = "Please enter your email address and password.";
    return;
  }

  try {
    await authStore.login({
      email: form.email,
      password: form.password,
      rememberMe: form.rememberMe,
    });

    console.log("Authenticated user:", authStore.user);
    console.log("Default route:", authStore.user?.default_route);
    console.log("Loaded roles:", usePermissionStore().roleSlugs);

    const requestedRedirect = route.query.redirect;
    const defaultRoute = authStore.user?.default_route;

    // Try the requested destination first.
    if (
      typeof requestedRedirect === "string" &&
      requestedRedirect.startsWith("/")
    ) {
      const resolved = router.resolve(requestedRedirect);

      if (resolved.matched.length > 0) {
        await router.replace(requestedRedirect);

        if (router.currentRoute.value.fullPath === requestedRedirect) {
          return;
        }
      }
    }

    // Otherwise, use the dashboard configured for the user's role.
    if (typeof defaultRoute === "string" && defaultRoute.startsWith("/")) {
      const resolved = router.resolve(defaultRoute);

      if (resolved.matched.length > 0) {
        await router.replace(defaultRoute);

        if (router.currentRoute.value.path === resolved.path) {
          return;
        }
      }
    }

    errors.general =
      "Login succeeded, but no accessible dashboard is configured for your account.";
  } catch (error) {
    console.error("Login or redirect error:", error);
    console.error("API response:", error.response?.data);

    displayLoginError(error);
  }
}
</script>
