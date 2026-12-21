<template>
  <div
    class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-5"
  >
    <div class="flex gap-3">
      <div class="p-2 bg-slate-50 border border-slate-100 rounded-lg mt-0.5">
        <UserRound class="h-5 w-5 text-slate-500" />
      </div>

      <div>
        <h3 class="font-bold text-slate-900 text-base">Personal Information</h3>
        <p class="text-xs text-slate-500">
          Your personal recruiter credentials and contact information.
        </p>
      </div>
    </div>

    <form class="grid grid-cols-1 sm:grid-cols-2 gap-4" @submit.prevent>
      <div>
        <label
          class="block text-xs font-semibold tracking-wide text-slate-500 mb-1"
        >
          Full Name
        </label>

        <input
          v-model="form.name"
          type="text"
          maxlength="255"
          class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 focus:bg-white"
        />
      </div>

      <div>
        <label
          class="block text-xs font-semibold tracking-wide text-slate-500 mb-1"
        >
          Email Address
        </label>

        <input
          :value="form.email"
          type="email"
          disabled
          class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm bg-slate-100 text-slate-500 cursor-not-allowed"
        />
        <p class="text-[11px] text-slate-400 mt-1">
          Your registered email address.
        </p>
      </div>

      <div class="sm:col-span-2">
        <label
          class="block text-xs font-semibold tracking-wide text-slate-500 mb-1"
        >
          Phone Number
        </label>

        <input
          v-model="form.phone"
          type="tel"
          maxlength="30"
          placeholder="Enter your phone number"
          class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 focus:bg-white"
        />
      </div>
    </form>
  </div>
</template>

<script setup>
import { computed } from "vue";
import { UserRound } from "lucide-vue-next";

const props = defineProps({
  modelValue: {
    type: Object,
    required: true,
  },
});

const emit = defineEmits(["update:modelValue"]);

const form = computed({
  get: () => props.modelValue,
  set: (value) => emit("update:modelValue", value),
});
</script>
