<template>
  <section
    class="space-y-5 rounded-xl border border-slate-200 bg-white p-6 shadow-sm"
  >
    <div class="flex gap-3">
      <div class="rounded-lg bg-slate-100 p-2 text-slate-600">
        <UserRound class="h-5 w-5" />
      </div>

      <div>
        <h3 class="text-base font-bold text-slate-900">Personal Information</h3>
        <p class="mt-0.5 text-xs text-slate-500">
          Your basic contact details visible to hiring employers.
        </p>
      </div>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
      <div>
        <label class="mb-1 block text-xs font-semibold text-slate-500"
          >Full Name</label
        >
        <input
          :value="modelValue.name"
          @input="update('name', $event.target.value)"
          type="text"
          autocomplete="name"
          class="profile-input"
          placeholder="Enter your full name"
        />
      </div>

      <div>
        <label class="mb-1 block text-xs font-semibold text-slate-500"
          >Email Address</label
        >
        <input
          :value="modelValue.email"
          @input="update('email', $event.target.value)"
          type="email"
          autocomplete="email"
          class="profile-input"
          placeholder="Enter your email"
        />
      </div>

      <div>
        <label class="mb-1 block text-xs font-semibold text-slate-500"
          >Phone Number</label
        >
        <input
          :value="modelValue.phone"
          @input="update('phone', $event.target.value)"
          type="tel"
          autocomplete="tel"
          class="profile-input"
          placeholder="Enter your phone number"
        />
      </div>

      <div>
        <label class="mb-1 block text-xs font-semibold text-slate-500"
          >Location</label
        >
        <input
          :value="modelValue.location"
          @input="update('location', $event.target.value)"
          type="text"
          autocomplete="address-level2"
          class="profile-input"
          placeholder="City, Country"
        />
      </div>
    </div>
  </section>
</template>

<script setup>
import { UserRound } from "lucide-vue-next";
const props = defineProps({
  modelValue: {
    type: Object,
    required: true,
  },
});

const emit = defineEmits(["update:modelValue"]);

function update(field, value) {
  emit("update:modelValue", {
    ...props.modelValue,
    [field]: value,
  });
}
</script>

<style scoped>
.profile-input {
  @apply w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-sm transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20;
}
</style>
