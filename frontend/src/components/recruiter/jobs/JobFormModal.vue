<script setup>
import { reactive, watch } from "vue";

const props = defineProps({
  show: Boolean,
  job: { type: Object, default: null },
  company: { type: Object, default: null },
  categories: { type: Array, default: () => [] },
  saving: Boolean,
});

const emit = defineEmits(["close", "submit"]);

const emptyForm = () => ({
  company_id: props.company?.id ?? "",
  job_category_id: "",
  title: "",
  description: "",
  responsibilities: "",
  requirements: "",
  location: "",
  employment_type: "full_time",
  workplace_type: "onsite",
  salary_min: "",
  salary_max: "",
  salary_currency: "ETB",
  starts_at: "",
  closes_at: "",
});

const form = reactive(emptyForm());

watch(
  () => [props.show, props.job, props.company],
  () => {
    if (!props.show) return;

    Object.assign(form, emptyForm());

    if (props.job) {
      Object.assign(form, {
        ...props.job,
        company_id: props.job.company_id ?? props.company?.id ?? "",
        job_category_id: props.job.job_category_id ?? "",
        starts_at: props.job.starts_at?.slice(0, 10) ?? "",
        closes_at: props.job.closes_at?.slice(0, 10) ?? "",
        salary_min: props.job.salary_min ?? "",
        salary_max: props.job.salary_max ?? "",
      });
    }
  },
  { immediate: true },
);

const submit = () => {
  emit("submit", {
    ...form,
    company_id: Number(form.company_id),
    job_category_id: Number(form.job_category_id),
    salary_min: form.salary_min === "" ? null : Number(form.salary_min),
    salary_max: form.salary_max === "" ? null : Number(form.salary_max),
  });
};
</script>

<template>
  <div
    v-if="show"
    class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/50 p-3 sm:p-6"
    @click.self="emit('close')"
  >
    <section
      class="max-h-[92vh] w-full max-w-3xl overflow-y-auto rounded-2xl bg-white shadow-2xl"
    >
      <header
        class="sticky top-0 z-10 flex items-center justify-between border-b border-slate-100 bg-white px-5 py-4"
      >
        <div>
          <h2 class="text-lg font-black text-slate-900">
            {{ job ? "Edit job listing" : "Create a job listing" }}
          </h2>
          <p class="mt-1 text-xs text-slate-500">
            Provide the details candidates need to understand this position.
          </p>
        </div>

        <button
          @click="emit('close')"
          class="rounded-lg px-3 py-2 text-slate-500 hover:bg-slate-100"
          aria-label="Close modal"
        >
          ✕
        </button>
      </header>

      <form @submit.prevent="submit" class="space-y-5 p-5">
        <div class="rounded-xl bg-slate-50 p-3">
          <p class="text-[11px] font-bold uppercase text-slate-400">Company</p>
          <p class="mt-1 text-sm font-bold text-slate-800">
            {{ company?.name || "Company not loaded" }}
          </p>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
          <label
            class="space-y-1.5 text-xs font-semibold text-slate-600 sm:col-span-2"
          >
            Job title *
            <input
              v-model="form.title"
              required
              maxlength="200"
              class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-blue-500"
              placeholder="e.g. Frontend Developer"
            />
          </label>

          <label class="space-y-1.5 text-xs font-semibold text-slate-600">
            Job category *
            <select
              v-model="form.job_category_id"
              required
              class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm"
            >
              <option value="">Select category</option>
              <option
                v-for="category in categories"
                :key="category.id"
                :value="category.id"
              >
                {{ category.name }}
              </option>
            </select>
          </label>

          <label class="space-y-1.5 text-xs font-semibold text-slate-600">
            Employment type *
            <select
              v-model="form.employment_type"
              required
              class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm"
            >
              <option value="full_time">Full-time</option>
              <option value="part_time">Part-time</option>
              <option value="contract">Contract</option>
              <option value="internship">Internship</option>
              <option value="temporary">Temporary</option>
            </select>
          </label>

          <label class="space-y-1.5 text-xs font-semibold text-slate-600">
            Workplace type *
            <select
              v-model="form.workplace_type"
              required
              class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm"
            >
              <option value="onsite">On-site</option>
              <option value="remote">Remote</option>
              <option value="hybrid">Hybrid</option>
            </select>
          </label>

          <label class="space-y-1.5 text-xs font-semibold text-slate-600">
            Location
            <input
              v-model="form.location"
              class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm"
              placeholder="e.g. Addis Ababa"
            />
          </label>

          <label
            class="space-y-1.5 text-xs font-semibold text-slate-600 sm:col-span-2"
          >
            Job description *
            <textarea
              v-model="form.description"
              required
              rows="4"
              class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm"
              placeholder="Describe the role..."
            />
          </label>

          <label
            class="space-y-1.5 text-xs font-semibold text-slate-600 sm:col-span-2"
          >
            Responsibilities
            <textarea
              v-model="form.responsibilities"
              rows="3"
              class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm"
            />
          </label>

          <label
            class="space-y-1.5 text-xs font-semibold text-slate-600 sm:col-span-2"
          >
            Requirements
            <textarea
              v-model="form.requirements"
              rows="3"
              class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm"
            />
          </label>

          <label class="space-y-1.5 text-xs font-semibold text-slate-600">
            Minimum salary
            <input
              v-model="form.salary_min"
              type="number"
              min="0"
              class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm"
            />
          </label>

          <label class="space-y-1.5 text-xs font-semibold text-slate-600">
            Maximum salary
            <input
              v-model="form.salary_max"
              type="number"
              min="0"
              class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm"
            />
          </label>

          <label class="space-y-1.5 text-xs font-semibold text-slate-600">
            Start date *
            <input
              v-model="form.starts_at"
              type="date"
              required
              class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm"
            />
          </label>

          <label class="space-y-1.5 text-xs font-semibold text-slate-600">
            Closing date *
            <input
              v-model="form.closes_at"
              type="date"
              required
              :min="form.starts_at"
              class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm"
            />
          </label>
        </div>

        <footer
          class="flex flex-col-reverse gap-2 border-t border-slate-100 pt-4 sm:flex-row sm:justify-end"
        >
          <button
            type="button"
            @click="emit('close')"
            class="rounded-lg border border-slate-200 px-4 py-2.5 text-sm font-bold text-slate-600"
          >
            Cancel
          </button>

          <button
            type="submit"
            :disabled="saving || !company?.id"
            class="rounded-lg bg-blue-700 px-5 py-2.5 text-sm font-bold text-white hover:bg-blue-800 disabled:cursor-not-allowed disabled:opacity-50"
          >
            {{ saving ? "Saving..." : job ? "Save changes" : "Create draft" }}
          </button>
        </footer>
      </form>
    </section>
  </div>
</template>
