<script setup>
import { onMounted, ref, onBeforeUnmount, watch } from "vue";
import { useCategoryStore } from "@/stores/categoryStore";

const categoryStore = useCategoryStore();

const emit = defineEmits(["edit", "delete"]);
const props = defineProps({
  filters: {
    type: Object,
    default: () => ({ search: "", status: "all" }),
  },
});

watch(
  () => [props.filters.search, props.filters.status],
  () => loadCategories(1),
);
const openMenuId = ref(null);

function toggleMenu(id) {
  openMenuId.value = openMenuId.value === id ? null : id;
}

function closeMenu() {
  openMenuId.value = null;
}

function handleEdit(category) {
  closeMenu();
  emit("edit", category);
}

function handleDelete(category) {
  closeMenu();
  emit("delete", category);
}

function handleOutsideClick(event) {
  if (!event.target.closest("[data-category-menu]")) {
    closeMenu();
  }
}

onMounted(() => {
  document.addEventListener("click", handleOutsideClick);
});

onBeforeUnmount(() => {
  document.removeEventListener("click", handleOutsideClick);
});

onMounted(() => {
  loadCategories(1);
});

async function loadCategories(page) {
  try {
    const params = { page };

    if (props.filters.search) {
      params.search = props.filters.search;
    }

    if (props.filters.status !== "all") {
      params.status = props.filters.status;
    }

    await categoryStore.fetchCategories(params);
  } catch {

  }
}

function formatDate(value) {
  if (!value) return "—";

  const date = new Date(value);

  if (Number.isNaN(date.getTime())) return "—";

  return new Intl.DateTimeFormat(undefined, {
    year: "numeric",
    month: "short",
    day: "2-digit",
  }).format(date);
}

function editCategory(category) {
  emit("edit", category);
}

function deleteCategory(category) {
  emit("delete", category);
}
</script>

<template>
  <div class="overflow-x-auto">
    <table class="w-full text-left border-collapse text-xs">
      <thead>
        <tr
          class="border-b border-slate-100 text-slate-400 font-bold uppercase tracking-wider bg-slate-50/20"
        >
          <th class="p-4 pl-6">Category Name</th>
          <th class="p-4">Identifier / Slug</th>
          <th class="p-4">Description</th>
          <th class="p-4">Associated Jobs</th>
          <th class="p-4">Status</th>
          <th class="p-4">Last Update</th>
          <th class="p-4 pr-6 text-right">Actions</th>
        </tr>
      </thead>

      <tbody class="divide-y divide-slate-100 text-slate-600 font-medium">
        <!-- Loading -->
        <tr v-if="categoryStore.loading">
          <td colspan="7" class="p-10 text-center text-slate-500">
            Loading categories from the server...
          </td>
        </tr>

        <!-- API error -->
        <tr v-else-if="categoryStore.error">
          <td colspan="7" class="p-8 text-center">
            <p class="text-red-600 font-semibold">
              {{ categoryStore.error }}
            </p>

            <button
              type="button"
              class="mt-3 rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
              @click="loadCategories(categoryStore.pagination.current_page)"
            >
              Try Again
            </button>
          </td>
        </tr>

        <!-- Empty results -->
        <tr v-else-if="categoryStore.categories.length === 0">
          <td colspan="7" class="p-10 text-center text-slate-500">
            No categories found.
          </td>
        </tr>

        <!-- Real database records -->
        <tr
          v-for="cat in categoryStore.categories"
          v-else
          :key="cat.id"
          class="transition-colors hover:bg-slate-50/50"
        >
          <td class="p-4 pl-6">
            <button
              type="button"
              class="block text-left text-sm font-bold text-slate-900 hover:text-blue-600"
              @click="editCategory(cat)"
            >
              {{ cat.name }}
            </button>

            <span class="mt-0.5 block text-[10px] text-slate-400">
              Job category
            </span>
          </td>

          <td class="p-4">
            <code
              class="rounded border border-slate-200 bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-blue-700"
            >
              {{ cat.slug }}
            </code>
          </td>

          <td class="max-w-xs p-4 text-slate-500">
            <span class="block truncate" :title="cat.description || ''">
              {{ cat.description || "No description" }}
            </span>
          </td>

          <td
            class="p-4 font-bold text-slate-500"
            title="Job count is not currently included in the API response"
          >
            —
          </td>

          <td class="p-4">
            <span
              :class="[
                cat.is_active
                  ? 'bg-emerald-50 text-emerald-700'
                  : 'bg-red-50 text-red-700',
                'inline-block rounded px-2 py-0.5 text-[9px] font-bold uppercase tracking-wider',
              ]"
            >
              {{ cat.is_active ? "Active" : "Inactive" }}
            </span>
          </td>

          <td class="p-4 text-[11px] text-slate-400">
            {{ formatDate(cat.updated_at) }}
          </td>

          <td class="p-4 pr-6 text-right">
            <div class="relative inline-block text-left" data-category-menu>
              <!-- Three-dot button -->
              <button
                type="button"
                class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 transition-colors hover:bg-slate-100 hover:text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500"
                :aria-expanded="openMenuId === cat.id"
                :aria-label="`Actions for ${cat.name}`"
                @click.stop="toggleMenu(cat.id)"
              >
                <svg
                  class="h-5 w-5"
                  fill="currentColor"
                  viewBox="0 0 24 24"
                  aria-hidden="true"
                >
                  <circle cx="12" cy="5" r="1.8" />
                  <circle cx="12" cy="12" r="1.8" />
                  <circle cx="12" cy="19" r="1.8" />
                </svg>
              </button>

              <!-- Dropdown menu -->
              <div
                v-if="openMenuId === cat.id"
                class="absolute right-0 z-30 mt-2 w-40 origin-top-right rounded-xl border border-slate-200 bg-white py-1 text-left shadow-lg"
              >
                <button
                  type="button"
                  class="flex w-full items-center gap-3 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50"
                  @click="handleEdit(cat)"
                >
                  <svg
                    class="h-4 w-4 text-blue-600"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                  >
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="1.8"
                      d="m16.862 4.487 2.651 2.651M5 19l4-.8L19.5 7.7a1.875 1.875 0 0 0-2.65-2.65L6.35 15.55 5 19Z"
                    />
                  </svg>
                  Edit category
                </button>

                <div class="my-1 border-t border-slate-100"></div>

                <button
                  type="button"
                  class="flex w-full items-center gap-3 px-4 py-2.5 text-sm text-red-600 hover:bg-red-50"
                  :disabled="categoryStore.saving"
                  @click="handleDelete(cat)"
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
                      stroke-width="1.8"
                      d="M4 7h16M10 11v6m4-6v6M5.5 7l1 13h11l1-13M9 7V4h6v3"
                    />
                  </svg>
                  Delete category
                </button>
              </div>
            </div>
          </td>
        </tr>
      </tbody>
    </table>

    <!-- Real Laravel pagination -->
    <div
      v-if="
        !categoryStore.loading &&
        !categoryStore.error &&
        categoryStore.pagination.total > 0
      "
      class="flex flex-col gap-3 border-t border-slate-100 bg-slate-50/30 p-4 text-[11px] font-bold text-slate-500 sm:flex-row sm:items-center sm:justify-between"
    >
      <span>
        Showing
        {{
          (categoryStore.pagination.current_page - 1) *
            categoryStore.pagination.per_page +
          1
        }}–{{
          Math.min(
            categoryStore.pagination.current_page *
              categoryStore.pagination.per_page,
            categoryStore.pagination.total,
          )
        }}
        of {{ categoryStore.pagination.total }} categories
      </span>

      <div class="flex items-center gap-1">
        <button
          type="button"
          class="flex h-8 items-center rounded border border-slate-200 px-3 hover:bg-white disabled:cursor-not-allowed disabled:opacity-40"
          :disabled="
            categoryStore.loading || categoryStore.pagination.current_page <= 1
          "
          @click="loadCategories(categoryStore.pagination.current_page - 1)"
        >
          Previous
        </button>

        <button
          v-for="page in categoryStore.pagination.last_page"
          :key="page"
          type="button"
          :class="[
            'h-8 min-w-8 rounded px-2',
            page === categoryStore.pagination.current_page
              ? 'bg-blue-600 text-white'
              : 'border border-transparent text-slate-600 hover:border-slate-200 hover:bg-white',
          ]"
          :disabled="categoryStore.loading"
          @click="loadCategories(page)"
        >
          {{ page }}
        </button>

        <button
          type="button"
          class="flex h-8 items-center rounded border border-slate-200 px-3 hover:bg-white disabled:cursor-not-allowed disabled:opacity-40"
          :disabled="
            categoryStore.loading ||
            categoryStore.pagination.current_page >=
              categoryStore.pagination.last_page
          "
          @click="loadCategories(categoryStore.pagination.current_page + 1)"
        >
          Next
        </button>
      </div>
    </div>
  </div>
</template>
