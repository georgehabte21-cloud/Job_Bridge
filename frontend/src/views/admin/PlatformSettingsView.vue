<script setup>
import { ref } from "vue";

const categoryFilters = ref({
  search: "",
  status: "all",
});

function updateCategoryFilters(filters) {
  categoryFilters.value = { ...filters };
}
import SettingsStatsGrid from "@/components/admin/settings/SettingsStatsGrid.vue";
import TaxonomyFilterBar from "@/components/admin/settings/TaxonomyFilterBar.vue";
import TaxonomyTable from "@/components/admin/settings/TaxonomyTable.vue";
import CategoryEditDrawer from "@/components/admin/settings/CategoryEditDrawer.vue";
import { useCategoryStore } from "@/stores/categoryStore";

const categoryStore = useCategoryStore();

const showCategoryForm = ref(false);
const selectedCategory = ref(null);
const categoryToDelete = ref(null);
const deleteError = ref("");

function openCreateForm() {
  selectedCategory.value = null;
  showCategoryForm.value = true;
}

function openEditForm(category) {
  selectedCategory.value = category;
  showCategoryForm.value = true;
}

function closeCategoryForm() {
  showCategoryForm.value = false;
  selectedCategory.value = null;
}

function askDelete(category) {
  categoryToDelete.value = category;
  deleteError.value = "";
}

function cancelDelete() {
  if (categoryStore.saving) return;
  categoryToDelete.value = null;
  deleteError.value = "";
}

async function confirmDelete() {
  if (!categoryToDelete.value) return;

  deleteError.value = "";

  try {
    await categoryStore.deleteCategory(categoryToDelete.value.id);
    categoryToDelete.value = null;
  } catch (error) {
    deleteError.value =
      error.response?.data?.message ||
      "Unable to delete this category. Please try again.";
  }
}
</script>

<template>
  <div
    class="relative flex min-h-screen overflow-x-hidden bg-slate-100 font-sans text-slate-800"
  >
    <div class="flex min-w-0 flex-1 flex-col pb-24">
      <main class="mx-auto w-full max-w-[1400px] flex-1 space-y-6 p-8">
        <div
          class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between"
        >
          <div>
            <h1 class="text-2xl font-black tracking-tight text-slate-900">
              Categories & Platform Settings
            </h1>

            <p class="mt-1 text-xs text-slate-500">
              Manage job classifications and configurable platform behavior.
            </p>
          </div>

          <div class="flex items-center gap-2">
            <button
              type="button"
              class="flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-4 py-2 text-xs font-bold text-slate-700 transition-colors hover:bg-slate-50"
              @click="categoryStore.fetchCategories().catch(() => {})"
            >
              <svg
                class="h-4 w-4 text-slate-400"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"
                />
              </svg>
              Refresh Categories
            </button>

            <button
              type="button"
              class="flex items-center gap-1 rounded-lg bg-blue-600 px-4 py-2 text-xs font-bold text-white transition-colors hover:bg-blue-700"
              @click="openCreateForm"
            >
              <svg
                class="h-4 w-4"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M12 4v16m8-8H4"
                />
              </svg>
              Add Category
            </button>
          </div>
        </div>

        <SettingsStatsGrid />

        <div
          class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm"
        >
          <TaxonomyFilterBar @filter-change="updateCategoryFilters" />

          <TaxonomyTable
            :filters="categoryFilters"
            @edit="openEditForm"
            @delete="askDelete"
          />
        </div>
      </main>
    </div>

    <!-- Add/Edit popup -->
    <CategoryEditDrawer
      :open="showCategoryForm"
      :category="selectedCategory"
      @close="closeCategoryForm"
      @saved="closeCategoryForm"
    />

    <!-- Delete confirmation popup -->
    <Teleport to="body">
      <div
        v-if="categoryToDelete"
        class="fixed inset-0 z-[110] flex items-center justify-center bg-slate-950/50 p-4"
        @click.self="cancelDelete"
      >
        <section
          role="alertdialog"
          aria-modal="true"
          aria-labelledby="delete-dialog-title"
          class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl"
        >
          <div
            class="mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-red-50"
          >
            <svg
              class="h-6 w-6 text-red-600"
              fill="none"
              viewBox="0 0 24 24"
              stroke="currentColor"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="1.8"
                d="M12 9v3m0 4h.01M10.3 3.9 2.9 17a2 2 0 0 0 1.7 3h14.8a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"
              />
            </svg>
          </div>

          <h2
            id="delete-dialog-title"
            class="text-lg font-black text-slate-900"
          >
            Delete category?
          </h2>

          <p class="mt-2 text-sm leading-6 text-slate-600">
            Are you sure you want to delete
            <strong class="text-slate-900"> {{ categoryToDelete.name }} </strong
            >? This action cannot be undone.
          </p>

          <p
            v-if="deleteError"
            role="alert"
            class="mt-4 rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-700"
          >
            {{ deleteError }}
          </p>

          <div class="mt-6 flex justify-end gap-3">
            <button
              type="button"
              class="rounded-lg border border-slate-200 px-4 py-2.5 text-sm font-bold text-slate-600 hover:bg-slate-50 disabled:opacity-50"
              :disabled="categoryStore.saving"
              @click="cancelDelete"
            >
              Cancel
            </button>

            <button
              type="button"
              class="rounded-lg bg-red-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-red-700 disabled:cursor-not-allowed disabled:opacity-60"
              :disabled="categoryStore.saving"
              @click="confirmDelete"
            >
              {{ categoryStore.saving ? "Deleting..." : "Yes, Delete" }}
            </button>
          </div>
        </section>
      </div>
    </Teleport>
  </div>
</template>
