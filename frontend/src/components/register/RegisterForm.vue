<template>
  <div
    class="w-full max-w-xl bg-white p-8 rounded-2xl border border-gray-100 shadow-md"
  >
    <h2 class="text-2xl font-bold text-gray-900">Create Your Account</h2>
    <p class="text-sm text-gray-500 mt-1">
      Join our network of verified professionals and fast-growing teams.
    </p>

    <div class="mt-6">
      <span
        class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-3"
      >
        I want to register as
      </span>

      <div class="grid grid-cols-2 gap-4">
        <button
          type="button"
          @click="
            role = 'seeker';
            clearMessages();
          "
          :class="
            role === 'seeker'
              ? 'border-emerald-500 bg-emerald-50/30 ring-1 ring-emerald-500'
              : 'border-gray-200'
          "
          class="relative p-4 border rounded-xl text-left transition-all flex flex-col justify-between group"
        >
          <div class="flex justify-between items-start w-full">
            <div
              :class="
                role === 'seeker'
                  ? 'bg-emerald-100 text-emerald-600'
                  : 'bg-gray-100 text-gray-500'
              "
              class="p-2 rounded-lg"
            >
              <UsersIcon class="w-5 h-5" />
            </div>
            <div
              v-if="role === 'seeker'"
              class="w-5 h-5 bg-emerald-500 text-white rounded-full flex items-center justify-center"
            >
              <CheckIcon class="w-3 h-3 stroke-[3]" />
            </div>
          </div>
          <div class="mt-4">
            <h4 class="font-semibold text-sm text-gray-900">Job Seeker</h4>
            <p class="text-xs text-gray-500 mt-0.5">
              Find high-growth roles and track applications
            </p>
          </div>
        </button>

        <button
          type="button"
          @click="
            role = 'recruiter';
            clearMessages();
          "
          :class="
            role === 'recruiter'
              ? 'border-blue-500 bg-blue-50/30 ring-1 ring-blue-500'
              : 'border-gray-200'
          "
          class="relative p-4 border rounded-xl text-left transition-all flex flex-col justify-between group"
        >
          <div class="flex justify-between items-start w-full">
            <div
              :class="
                role === 'recruiter'
                  ? 'bg-blue-100 text-blue-600'
                  : 'bg-gray-100 text-gray-500'
              "
              class="p-2 rounded-lg"
            >
              <Building2Icon class="w-5 h-5" />
            </div>
            <div
              v-if="role === 'recruiter'"
              class="w-5 h-5 bg-blue-500 text-white rounded-full flex items-center justify-center"
            >
              <CheckIcon class="w-3 h-3 stroke-[3]" />
            </div>
          </div>
          <div class="mt-4">
            <h4 class="font-semibold text-sm text-gray-900">Recruiter</h4>
            <p class="text-xs text-gray-500 mt-0.5">
              Publish roles, hire candidates & manage pipeline
            </p>
          </div>
        </button>
      </div>
    </div>

    <div
      v-if="successMessage"
      role="status"
      class="mt-5 rounded-lg bg-emerald-50 border border-emerald-200 p-3 text-sm text-emerald-800"
    >
      {{ successMessage }}
    </div>

    <div
      v-if="generalError"
      role="alert"
      class="mt-5 rounded-lg bg-red-50 border border-red-200 p-3 text-sm text-red-700"
    >
      {{ generalError }}
    </div>

    <form @submit.prevent="handleSubmit" class="mt-6 space-y-4" novalidate>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <InputField
            label="Full Name"
            v-model="form.name"
            placeholder="Sarah Jenkins"
            required
          >
            <template #icon>
              <UserIcon class="w-4 h-4" />
            </template>
          </InputField>
          <p v-if="errors.name" class="mt-1 text-xs text-red-600">
            {{ errors.name }}
          </p>
        </div>

        <div>
          <InputField
            label="Work / Personal Email"
            v-model="form.email"
            type="email"
            placeholder="sarah.jenkins@company.com"
            required
          >
            <template #icon>
              <MailIcon class="w-4 h-4" />
            </template>
          </InputField>
          <p v-if="errors.email" class="mt-1 text-xs text-red-600">
            {{ errors.email }}
          </p>
        </div>
      </div>
      <!-- Recruiter Company Details -->
      <div v-if="role === 'recruiter'" class="space-y-4">
        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-1.5">
            Company Name <span class="text-red-500">*</span>
          </label>
          <input
            v-model="form.company_name"
            type="text"
            placeholder="Your company name"
            required
            class="block w-full px-3 py-2.5 bg-gray-50/50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-600"
          />
          <p v-if="errors.company_name" class="mt-1 text-xs text-red-600">
            {{ errors.company_name }}
          </p>
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-1.5">
            Company Description
          </label>
          <textarea
            v-model="form.company_description"
            rows="3"
            placeholder="Briefly describe your company"
            class="block w-full px-3 py-2.5 bg-gray-50/50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-600"
          ></textarea>
          <p
            v-if="errors.company_description"
            class="mt-1 text-xs text-red-600"
          >
            {{ errors.company_description }}
          </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-semibold text-gray-700 mb-1.5">
              Company Website
            </label>
            <input
              v-model="form.company_website"
              type="url"
              placeholder="https://example.com"
              class="block w-full px-3 py-2.5 bg-gray-50/50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-600"
            />
            <p v-if="errors.company_website" class="mt-1 text-xs text-red-600">
              {{ errors.company_website }}
            </p>
          </div>

          <div>
            <label class="block text-xs font-semibold text-gray-700 mb-1.5">
              Industry
            </label>
            <input
              v-model="form.industry"
              type="text"
              placeholder="e.g. Technology"
              class="block w-full px-3 py-2.5 bg-gray-50/50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-600"
            />
            <p v-if="errors.industry" class="mt-1 text-xs text-red-600">
              {{ errors.industry }}
            </p>
          </div>
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <InputField
            label="Password"
            v-model="form.password"
            :type="showPassword ? 'text' : 'password'"
            placeholder="At least 8 characters"
            required
          >
            <template #icon>
              <LockIcon class="w-4 h-4" />
            </template>

            <template #right-icon>
              <button
                type="button"
                @click="showPassword = !showPassword"
                :aria-label="showPassword ? 'Hide password' : 'Show password'"
              >
                <EyeOffIcon v-if="showPassword" class="w-4 h-4" />
                <EyeIcon v-else class="w-4 h-4" />
              </button>
            </template>
          </InputField>

          <p v-if="errors.password" class="mt-1 text-xs text-red-600">
            {{ errors.password }}
          </p>
        </div>

        <div>
          <InputField
            label="Confirm Password"
            v-model="form.password_confirmation"
            :type="showConfirmPassword ? 'text' : 'password'"
            placeholder="Re-enter password"
            required
          >
            <template #icon>
              <LockIcon class="w-4 h-4" />
            </template>

            <template #right-icon>
              <button
                type="button"
                @click="showConfirmPassword = !showConfirmPassword"
                :aria-label="
                  showConfirmPassword
                    ? 'Hide confirm password'
                    : 'Show confirm password'
                "
              >
                <EyeOffIcon v-if="showConfirmPassword" class="w-4 h-4" />
                <EyeIcon v-else class="w-4 h-4" />
              </button>
            </template>
          </InputField>

          <p
            v-if="errors.password_confirmation"
            class="mt-1 text-xs text-red-600"
          >
            {{ errors.password_confirmation }}
          </p>
        </div>
      </div>

      <div class="flex items-start gap-2.5 mt-4">
        <input
          type="checkbox"
          v-model="form.agree"
          id="terms"
          class="mt-0.5 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
          required
        />
        <label for="terms" class="text-xs text-gray-500 leading-normal">
          I agree to the
          <a href="#" class="text-blue-600 underline">Terms of Service</a>,
          <a href="#" class="text-blue-600 underline">Privacy Policy</a>, and
          consent to electronic communication regarding my career alerts.
        </label>
      </div>

      <p v-if="errors.agree" class="text-xs text-red-600">
        {{ errors.agree }}
      </p>

      <button
        type="submit"
        :disabled="loading"
        class="w-full bg-[#031B4e] text-white py-3 rounded-lg font-semibold text-sm hover:bg-opacity-95 transition-all mt-6 flex items-center justify-center gap-2 disabled:opacity-60 disabled:cursor-not-allowed"
      >
        {{ loading ? "Creating Account..." : "Create Account" }}
        <ArrowRightIcon v-if="!loading" class="w-4 h-4" />
      </button>
    </form>

    <div class="text-center mt-4 text-sm text-gray-600">
      Already have an account?
      <RouterLink to="/login" class="text-blue-600 font-medium hover:underline">
        Sign In ↗
      </RouterLink>
    </div>
  </div>
</template>

<script setup>
import { reactive, ref } from "vue";
import { RouterLink } from "vue-router";
import {
  UsersIcon,
  CheckIcon,
  Building2Icon,
  UserIcon,
  MailIcon,
  LockIcon,
  EyeIcon,
  EyeOffIcon,
  ArrowRightIcon,
} from "lucide-vue-next";
import { useAuthStore } from "../../stores/auth";
import InputField from "./InputField.vue";
import { useRouter } from "vue-router";
const router = useRouter();
const authStore = useAuthStore();

const role = ref("seeker");
const loading = ref(false);
const showPassword = ref(false);
const showConfirmPassword = ref(false);
const successMessage = ref("");
const generalError = ref("");
const errors = reactive({});

const form = reactive({
  name: "",
  email: "",
  password: "",
  password_confirmation: "",
  company_name: "",
  company_description: "",
  company_website: "",
  industry: "",
  agree: false,
});

function clearMessages() {
  successMessage.value = "";
  generalError.value = "";
  Object.keys(errors).forEach((key) => delete errors[key]);
}

function getErrorMessage(error) {
  const data = error.response?.data;

  if (data?.errors) {
    for (const [field, messages] of Object.entries(data.errors)) {
      errors[field] = Array.isArray(messages) ? messages[0] : messages;
    }
  }

  return data?.message || "Registration failed. Please try again.";
}

async function handleSubmit() {
  clearMessages();

  if (form.password !== form.password_confirmation) {
    errors.password_confirmation = "The passwords do not match.";
    return;
  }

  if (form.password.length < 8) {
    errors.password = "The password must be at least 8 characters.";
    return;
  }

  if (!form.agree) {
    errors.agree = "Please accept the terms to continue.";
    return;
  }

  loading.value = true;

  try {
    const payload = {
      name: form.name.trim(),
      email: form.email.trim(),
      password: form.password,
      password_confirmation: form.password_confirmation,
    };

    if (role.value === "recruiter") {
      Object.assign(payload, {
        company_name: form.company_name.trim(),
        company_description: form.company_description.trim() || null,
        company_website: form.company_website.trim() || null,
        industry: form.industry.trim() || null,
      });
    }

    const result =
      role.value === "recruiter"
        ? await authStore.registerRecruiter(payload)
        : await authStore.register(payload);

    successMessage.value =
      result?.message ||
      (role.value === "recruiter"
        ? "Recruiter registration submitted successfully."
        : "Your account was created successfully.");

    await new Promise((resolve) => setTimeout(resolve, 3000));

    await router.push("/login");

    form.name = "";
    form.email = "";
    form.password = "";
    form.password_confirmation = "";
    form.agree = false;
  } catch (error) {
    generalError.value = getErrorMessage(error);
  } finally {
    loading.value = false;
  }
}
</script>
