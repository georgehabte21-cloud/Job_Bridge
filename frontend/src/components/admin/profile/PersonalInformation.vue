<template>
  <div
    class="bg-white rounded-xl border border-slate-200 shadow-sm flex flex-col justify-between"
  >
    <div class="p-6 space-y-6">
      <div class="flex items-start gap-3">
        <div class="p-2 bg-slate-100 rounded-lg text-slate-600">
          <UserRound class="w-5 h-5" />
        </div>

        <div>
          <h3 class="font-bold text-slate-900">Personal Information</h3>
          <p class="text-xs text-slate-500 mt-0.5">
            Update your administrator account information.
          </p>
        </div>
      </div>

      <form class="space-y-4" @submit.prevent="submit">
        <div>
          <label
            class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1"
          >
            Full Name
          </label>

          <div class="relative">
            <UserRound
              class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400"
            />

            <input
              v-model.trim="form.name"
              type="text"
              required
              maxlength="255"
              class="w-full pl-9 pr-4 py-2 border border-slate-200 rounded-lg text-sm bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white"
              placeholder="Enter your full name"
            />
          </div>
        </div>

        <div>
          <label
            class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1"
          >
            Email Address
          </label>

          <div class="relative">
            <Mail
              class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400"
            />

            <input
              :value="profile?.email || ''"
              type="email"
              disabled
              class="w-full pl-9 pr-4 py-2 border border-slate-200 rounded-lg text-sm bg-slate-100 text-slate-500 cursor-not-allowed"
            />

            <ShieldCheck
              class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-teal-500"
            />
          </div>

          <p class="text-[11px] text-slate-400 mt-1">
            Your email address is read-only on this page.
          </p>
        </div>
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
        :disabled="saving || !form.name"
        class="px-4 py-1.5 bg-blue-900 text-white rounded-lg text-sm font-medium hover:bg-blue-800 disabled:opacity-50 flex items-center gap-2"
      >
        <LoaderCircle v-if="saving" class="w-4 h-4 animate-spin" />
        <Save v-else class="w-4 h-4" />
        {{ saving ? "Saving..." : "Save Changes" }}
      </button>
    </div>
  </div>
</template>

<script setup>
import { reactive, watch } from "vue";
import {
  UserRound,
  Mail,
  ShieldCheck,
  Save,
  LoaderCircle,
} from "lucide-vue-next";

const props = defineProps({
  profile: {
    type: Object,
    default: null,
  },
  saving: {
    type: Boolean,
    default: false,
  },
});

const emit = defineEmits(["save"]);

const form = reactive({
  name: "",
});

function resetForm() {
  form.name = props.profile?.name || "";
}

function submit() {
  if (!form.name.trim()) return;

  emit("save", {
    name: form.name.trim(),
  });
}

watch(() => props.profile, resetForm, { immediate: true });
</script>
