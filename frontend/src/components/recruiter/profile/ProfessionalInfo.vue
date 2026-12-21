<template>
  <div
    class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-5"
  >
    <div class="flex gap-3">
      <div class="p-2 bg-slate-50 border border-slate-100 rounded-lg mt-0.5">
        <BriefcaseBusiness class="h-5 w-5 text-slate-500" />
      </div>

      <div>
        <h3 class="font-bold text-slate-900 text-base">
          Professional Information
        </h3>
        <p class="text-xs text-slate-500">
          Your professional role and recruiter biography.
        </p>
      </div>
    </div>

    <form class="space-y-4" @submit.prevent>
      <div>
        <label
          class="block text-xs font-semibold tracking-wide text-slate-500 mb-1"
        >
          Job Title
        </label>

        <input
          v-model="form.job_title"
          type="text"
          maxlength="255"
          placeholder="e.g. Human Resources Manager"
          class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 focus:bg-white"
        />
      </div>

      <div>
        <div class="flex items-center justify-between mb-1">
          <label
            class="block text-xs font-semibold tracking-wide text-slate-500"
          >
            Professional Biography
          </label>

          <span class="text-[10px] text-slate-400 font-mono">
            {{ form.bio.length }} / 3000
          </span>
        </div>

        <textarea
          v-model="form.bio"
          rows="4"
          maxlength="3000"
          placeholder="Write a short professional biography..."
          class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm bg-slate-50 resize-y focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 focus:bg-white"
        ></textarea>
      </div>
    </form>
  </div>
</template>

<script setup>
import { computed } from "vue";
import { BriefcaseBusiness } from "lucide-vue-next";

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
