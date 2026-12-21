<template>
  <div
    class="flex flex-col sm:flex-row items-center justify-between gap-4 border-b border-slate-200 pb-3"
  >
    <!-- Status filters -->
    <div
      class="flex items-center gap-2 self-start sm:self-center overflow-x-auto w-full sm:w-auto no-scrollbar"
    >
      <button
        v-for="filter in filters"
        :key="filter.value"
        type="button"
        @click="selectStatus(filter.value)"
        class="px-3 py-1.5 rounded-full font-semibold text-xs transition shadow-sm flex items-center gap-1.5 whitespace-nowrap"
        :class="
          notificationStore.status === filter.value
            ? 'bg-white border border-slate-300 text-slate-800'
            : 'bg-white border border-slate-200 text-slate-600 hover:border-slate-300'
        "
      >
        {{ filter.label }}

        <span
          class="px-1.5 py-0.5 rounded text-[10px] font-bold"
          :class="
            filter.value === 'unread'
              ? 'bg-teal-50 text-teal-700'
              : 'bg-slate-100 text-slate-500'
          "
        >
          {{ filter.count }}
        </span>
      </button>
    </div>

    <!-- Category and reset controls -->
    <div class="flex items-center gap-2 w-full sm:w-auto justify-end">
      <div class="relative">
        <button
          type="button"
          @click="categoryMenuOpen = !categoryMenuOpen"
          class="px-3 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-50 flex items-center gap-4 shadow-sm"
        >
          <span class="flex items-center gap-1.5">
            <svg
              xmlns="http://www.w3.org/2000/svg"
              class="h-3.5 w-3.5 text-slate-400"
              fill="none"
              viewBox="0 0 24 24"
              stroke="currentColor"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"
              />
            </svg>

            {{ selectedCategoryLabel }}
          </span>

          <svg
            xmlns="http://www.w3.org/2000/svg"
            class="h-3 w-3 text-slate-400"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M19 9l-7 7-7-7"
            />
          </svg>
        </button>

        <div
          v-if="categoryMenuOpen"
          class="absolute right-0 top-full mt-2 z-20 min-w-44 bg-white border border-slate-200 rounded-lg shadow-lg p-1"
        >
          <button
            v-for="category in categories"
            :key="category.value"
            type="button"
            @click="selectCategory(category.value)"
            class="block w-full text-left px-3 py-2 rounded-md text-xs hover:bg-slate-50"
            :class="
              selectedCategory === category.value
                ? 'text-teal-700 font-bold bg-teal-50'
                : 'text-slate-600'
            "
          >
            {{ category.label }}
          </button>
        </div>
      </div>

      <button
        type="button"
        @click="resetFilters"
        class="px-2.5 py-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800 transition flex items-center gap-1"
      >
        <svg
          xmlns="http://www.w3.org/2000/svg"
          class="h-3.5 w-3.5 text-slate-400"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M4 4v5h.582m15.356 2A8.001 8.001 0 1121.212 8H18"
          />
        </svg>
        Reset
      </button>
    </div>
  </div>
</template>

<script setup>
import { computed, ref } from "vue";
import { useNotificationStore } from "../../stores/notification";

const emit = defineEmits(["category-change", "reset"]);

const notificationStore = useNotificationStore();

const categoryMenuOpen = ref(false);
const selectedCategory = ref("all");

const filters = computed(() => [
  {
    label: "All",
    value: "all",
    count: notificationStore.totalCount,
  },
  {
    label: "Unread",
    value: "unread",
    count: notificationStore.unreadCount,
  },
  {
    label: "Read",
    value: "read",
    count: Math.max(
      0,
      notificationStore.totalCount - notificationStore.unreadCount,
    ),
  },
]);

const categories = [
  { label: "All Categories", value: "all" },
  { label: "Applications", value: "application" },
  { label: "Company", value: "company" },
  { label: "Security", value: "security" },
  { label: "Account", value: "account" },
];

const selectedCategoryLabel = computed(
  () =>
    categories.find((item) => item.value === selectedCategory.value)?.label ??
    "All Categories",
);

async function selectStatus(value) {
  try {
    await notificationStore.setStatus(value);
  } catch (error) {
    console.error("Could not filter notifications:", error);
  }
}

function selectCategory(value) {
  selectedCategory.value = value;
  categoryMenuOpen.value = false;
  emit("category-change", value);
}

async function resetFilters() {
  selectedCategory.value = "all";
  categoryMenuOpen.value = false;

  try {
    await notificationStore.setStatus("all");
    emit("reset");
    emit("category-change", "all");
  } catch (error) {
    console.error("Could not reset notification filters:", error);
  }
}
</script>
