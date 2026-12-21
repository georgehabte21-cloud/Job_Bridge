<template>
  <section
    class="space-y-5 rounded-xl border border-slate-200 bg-white p-6 shadow-sm"
  >
    <div class="flex gap-3">
      <div class="rounded-lg bg-slate-100 p-2 text-slate-600">
        <BriefcaseBusiness class="h-5 w-5" />
      </div>

      <div>
        <h3 class="text-base font-bold text-slate-900">
          Professional Background
        </h3>
        <p class="mt-0.5 text-xs text-slate-500">
          Your professional title, experience, education, and skills.
        </p>
      </div>
    </div>

    <div class="space-y-4">
      <div>
        <label class="mb-1 block text-xs font-semibold text-slate-500">
          Professional Title
        </label>
        <input
          :value="modelValue.professional_title"
          @input="update('professional_title', $event.target.value)"
          type="text"
          class="profile-input"
          placeholder="Example: Junior Software Developer"
        />
      </div>

      <div>
        <label class="mb-1 block text-xs font-semibold text-slate-500">
          Professional Biography
        </label>
        <textarea
          :value="modelValue.bio"
          @input="update('bio', $event.target.value)"
          rows="4"
          maxlength="500"
          class="profile-input resize-y"
          placeholder="Write a short professional biography..."
        ></textarea>

        <p class="mt-1 text-right text-xs text-slate-400">
          {{ (modelValue.bio || "").length }} / 500 characters
        </p>
      </div>

      <div>
        <label class="mb-1 block text-xs font-semibold text-slate-500">
          Technical Skills
        </label>

        <div class="flex flex-wrap gap-2">
          <span
            v-for="(skill, index) in modelValue.skills"
            :key="`${skill}-${index}`"
            class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-slate-100 px-3 py-1 text-xs font-medium text-slate-700"
          >
            {{ skill }}

            <button
              type="button"
              @click="removeSkill(index)"
              class="text-slate-400 hover:text-red-600"
              :aria-label="`Remove ${skill}`"
            >
              <X class="h-3 w-3" />
            </button>
          </span>

          <span
            v-if="!modelValue.skills?.length"
            class="text-xs text-slate-400"
          >
            No skills added yet.
          </span>
        </div>

        <div class="mt-3 flex gap-2">
          <input
            v-model="newSkill"
            @keydown.enter.prevent="addSkill"
            type="text"
            class="profile-input"
            placeholder="Enter a skill, e.g. Laravel"
          />

          <button
            type="button"
            @click="addSkill"
            class="shrink-0 rounded-lg bg-blue-950 px-4 text-sm font-medium text-white hover:bg-blue-900"
          >
            Add
          </button>
        </div>
      </div>

      <div class="grid grid-cols-1 gap-4 pt-2 sm:grid-cols-2">
        <div>
          <label class="mb-1 block text-xs font-semibold text-slate-500">
            Education
          </label>
          <textarea
            :value="modelValue.education"
            @input="update('education', $event.target.value)"
            rows="4"
            class="profile-input resize-y"
            placeholder="Degree, institution, and graduation year"
          ></textarea>
        </div>

        <div>
          <label class="mb-1 block text-xs font-semibold text-slate-500">
            Work Experience
          </label>
          <textarea
            :value="modelValue.experience"
            @input="update('experience', $event.target.value)"
            rows="4"
            class="profile-input resize-y"
            placeholder="Job title, company, and experience details"
          ></textarea>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
import { ref } from "vue";
import { BriefcaseBusiness, X } from "lucide-vue-next";

const props = defineProps({
  modelValue: {
    type: Object,
    required: true,
  },
});

const emit = defineEmits(["update:modelValue"]);

const newSkill = ref("");

function update(field, value) {
  emit("update:modelValue", {
    ...props.modelValue,
    [field]: value,
  });
}

function addSkill() {
  const skill = newSkill.value.trim();

  if (!skill) return;

  const currentSkills = props.modelValue.skills ?? [];

  if (
    currentSkills.some((item) => item.toLowerCase() === skill.toLowerCase())
  ) {
    newSkill.value = "";
    return;
  }

  update("skills", [...currentSkills, skill]);
  newSkill.value = "";
}

function removeSkill(index) {
  const updatedSkills = [...(props.modelValue.skills ?? [])];
  updatedSkills.splice(index, 1);
  update("skills", updatedSkills);
}
</script>

<style scoped>
.profile-input {
  @apply w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-sm transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20;
}
</style>
