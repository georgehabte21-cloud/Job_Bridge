<template>
  <div
    class="bg-white rounded-xl border border-slate-200 shadow-sm flex flex-col justify-between"
  >
    <div class="p-6 space-y-6">
      <div class="flex gap-3">
        <div class="p-2 bg-slate-100 rounded-lg text-slate-600">
          <LockKeyhole class="w-5 h-5" />
        </div>

        <div>
          <h3 class="font-bold text-slate-900">Change Password</h3>
          <p class="text-xs text-slate-500 mt-0.5">
            Keep your administrator account secure.
          </p>
        </div>
      </div>

      <form class="space-y-4" @submit.prevent="submit">
        <div>
          <label
            class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1"
          >
            Current Password
          </label>

          <div class="relative">
            <KeyRound
              class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400"
            />

            <input
              v-model="form.current_password"
              type="password"
              autocomplete="current-password"
              required
              class="w-full pl-9 pr-4 py-2 border border-slate-200 rounded-lg text-sm bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white"
              placeholder="Enter current password"
            />
          </div>
        </div>

        <div>
          <label
            class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1"
          >
            New Password
          </label>

          <div class="relative">
            <LockKeyhole
              class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400"
            />

            <input
              v-model="form.password"
              type="password"
              autocomplete="new-password"
              minlength="8"
              required
              class="w-full pl-9 pr-4 py-2 border border-slate-200 rounded-lg text-sm bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white"
              placeholder="Enter new password"
            />
          </div>

          <p class="text-[11px] text-slate-400 mt-1">
            Use at least 8 characters.
          </p>
        </div>

        <div>
          <label
            class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1"
          >
            Confirm New Password
          </label>

          <div class="relative">
            <ShieldCheck
              class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400"
            />

            <input
              v-model="form.password_confirmation"
              type="password"
              autocomplete="new-password"
              required
              class="w-full pl-9 pr-4 py-2 border border-slate-200 rounded-lg text-sm bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white"
              placeholder="Confirm new password"
            />
          </div>
        </div>

        <p v-if="localError" class="text-xs text-red-600">
          {{ localError }}
        </p>
      </form>
    </div>

    <div
      class="bg-slate-50 px-6 py-4 rounded-b-xl border-t border-slate-100 flex items-center justify-end gap-3"
    >
      <button
        type="button"
        @click="resetForm"
        :disabled="saving"
        class="px-4 py-1.5 text-sm font-medium text-slate-600 hover:text-slate-800 disabled:opacity-50"
      >
        Cancel
      </button>

      <button
        type="button"
        @click="submit"
        :disabled="saving"
        class="px-4 py-1.5 bg-blue-900 text-white rounded-lg text-sm font-medium hover:bg-blue-800 disabled:opacity-50 flex items-center gap-2"
      >
        <LoaderCircle v-if="saving" class="w-4 h-4 animate-spin" />
        <LockKeyhole v-else class="w-4 h-4" />
        {{ saving ? "Updating..." : "Update Password" }}
      </button>
    </div>
  </div>
</template>

<script setup>
import { reactive, ref, watch } from "vue";
import {
  LockKeyhole,
  KeyRound,
  ShieldCheck,
  LoaderCircle,
} from "lucide-vue-next";

const props = defineProps({
  saving: {
    type: Boolean,
    default: false,
  },
  successMessage: {
    type: String,
    default: null,
  },
});

const emit = defineEmits(["save"]);

const form = reactive({
  current_password: "",
  password: "",
  password_confirmation: "",
});

const localError = ref("");

function resetForm() {
  form.current_password = "";
  form.password = "";
  form.password_confirmation = "";
  localError.value = "";
}

function submit() {
  localError.value = "";

  if (!form.current_password || !form.password || !form.password_confirmation) {
    localError.value = "Please complete all password fields.";
    return;
  }

  if (form.password.length < 8) {
    localError.value = "Your new password must contain at least 8 characters.";
    return;
  }

  if (form.password !== form.password_confirmation) {
    localError.value = "The new password confirmation does not match.";
    return;
  }

  emit("save", { ...form });
}

watch(
  () => props.successMessage,
  (message) => {
    if (message === "Password changed successfully.") {
      resetForm();
    }
  },
);
</script>
