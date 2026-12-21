<script setup>
import { computed, reactive, ref, watch } from "vue";
import { useCategoryStore } from "@/stores/categoryStore";

const props = defineProps({
  open: {
    type: Boolean,
    default: false,
  },
  category: {
    type: Object,
    default: null,
  },
});

const emit = defineEmits(["close", "saved"]);
const categoryStore = useCategoryStore();

const form = reactive({
  name: "",
  description: "",
  is_active: true,
});

const validationErrors = ref({});
const submitError = ref("");

const isEditing = computed(() => Boolean(props.category?.id));

const slugPreview = computed(() =>
  form.name
    .trim()
    .toLowerCase()
    .normalize("NFD")
    .replace(/[\u0300-\u036f]/g, "")
    .replace(/[^a-z0-9]+/g, "-")
    .replace(/^-|-$/g, ""),
);

watch(
  () => [props.open, props.category],
  ([open, category]) => {
    if (!open) return;

    form.name = category?.name ?? "";
    form.description = category?.description ?? "";
    form.is_active = category ? Boolean(category.is_active) : true;

    validationErrors.value = {};
    submitError.value = "";
    categoryStore.clearError();
  },
  { immediate: true },
);

function close() {
  if (categoryStore.saving) return;
  emit("close");
}

async function saveCategory() {
  validationErrors.value = {};
  submitError.value = "";

  const name = form.name.trim();

  if (!name) {
    validationErrors.value.name = ["Category name is required."];
    return;
  }

  const data = {
    name,
    description: form.description.trim() || null,
    is_active: form.is_active,
  };

  try {
    if (isEditing.value) {
      await categoryStore.updateCategory(props.category.id, data);
    } else {
      await categoryStore.createCategory(data);
    }

    emit("saved");
    emit("close");
  } catch (error) {
    validationErrors.value = error.response?.data?.errors ?? {};
    submitError.value =
      error.response?.data?.message ||
      "Unable to save the category. Please check your input and try again.";
  }
}
</script>

<template>
  <Teleport to="body">
    <div
      v-if="open"
      class="fixed inset-0 z-[100] flex items-center justify-center bg-slate-950/50 p-4"
      @click.self="close"
      @keydown.esc="close"
    >
      <section
        role="dialog"
        aria-modal="true"
        aria-labelledby="category-dialog-title"
        class="flex max-h-[90vh] w-full max-w-xl flex-col overflow-hidden rounded-2xl bg-white shadow-2xl"
      >
        <!-- Header -->
        <div
          class="flex items-start justify-between border-b border-slate-100 px-6 py-5"
        >
          <div>
            <h2
              id="category-dialog-title"
              class="text-lg font-black text-slate-900"
            >
              {{ isEditing ? "Edit Category" : "Add Category" }}
            </h2>

            <p class="mt-1 text-xs text-slate-500">
              {{
                isEditing
                  ? "Update this category's information and status."
                  : "Create a new job classification."
              }}
            </p>
          </div>

          <button
            type="button"
            aria-label="Close dialog"
            class="rounded-lg px-3 py-1 text-xl text-slate-400 hover:bg-slate-100 hover:text-slate-700"
            :disabled="categoryStore.saving"
            @click="close"
          >
            &times;
          </button>
        </div>

        <!-- Form -->
        <form
          class="space-y-5 overflow-y-auto p-6"
          @submit.prevent="saveCategory"
        >
          <div
            v-if="submitError"
            role="alert"
            class="rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-700"
          >
            {{ submitError }}
          </div>

          <div>
            <label
              for="category-name"
              class="mb-1.5 block text-xs font-bold text-slate-600"
            >
              Category Name <span class="text-red-500">*</span>
            </label>

            <input
              id="category-name"
              v-model="form.name"
              type="text"
              maxlength="150"
              required
              autofocus
              placeholder="e.g. Engineering & Technology"
              class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
              :disabled="categoryStore.saving"
            />

            <p v-if="validationErrors.name" class="mt-1 text-xs text-red-600">
              {{ validationErrors.name[0] }}
            </p>
          </div>

          <div>
            <label class="mb-1.5 block text-xs font-bold text-slate-600">
              URL Slug Preview
            </label>

            <code
              class="block min-h-10 w-full rounded-lg border border-slate-200 bg-slate-100 px-3 py-2.5 text-sm text-blue-700"
            >
              {{ slugPreview || "category-name" }}
            </code>

            <p class="mt-1 text-[11px] text-slate-500">
              The server generates the saved slug from the category name.
            </p>
          </div>

          <div>
            <label
              for="category-description"
              class="mb-1.5 block text-xs font-bold text-slate-600"
            >
              Description
            </label>

            <textarea
              id="category-description"
              v-model="form.description"
              rows="4"
              maxlength="2000"
              placeholder="Describe the jobs that belong to this category..."
              class="w-full resize-y rounded-lg border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-700 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
              :disabled="categoryStore.saving"
            />

            <p
              v-if="validationErrors.description"
              class="mt-1 text-xs text-red-600"
            >
              {{ validationErrors.description[0] }}
            </p>
          </div>

          <label
            class="flex cursor-pointer items-center justify-between rounded-xl border border-slate-200 p-4"
          >
            <div>
              <span class="block text-sm font-bold text-slate-800">
                Active category
              </span>
              <span class="mt-1 block text-xs text-slate-500">
                Inactive categories won't appear in public category lists.
              </span>
            </div>

            <input
              v-model="form.is_active"
              type="checkbox"
              class="h-4 w-4 accent-blue-600"
              :disabled="categoryStore.saving"
            />
          </label>
        </form>

        <!-- Footer -->
        <div
          class="flex justify-end gap-3 border-t border-slate-100 bg-slate-50/70 px-6 py-4"
        >
          <button
            type="button"
            class="rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold text-slate-600 hover:bg-slate-100"
            :disabled="categoryStore.saving"
            @click="close"
          >
            Cancel
          </button>

          <button
            type="button"
            class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-bold text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-60"
            :disabled="categoryStore.saving"
            @click="saveCategory"
          >
            {{
              categoryStore.saving
                ? "Saving..."
                : isEditing
                  ? "Save Changes"
                  : "Create Category"
            }}
          </button>
        </div>
      </section>
    </div>
  </Teleport>
</template>
