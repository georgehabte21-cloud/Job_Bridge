import { computed, ref } from "vue";
import { defineStore } from "pinia";
import categoryService from "../services/categoryService";

function getPayload(response) {
  return response.data?.data ?? response.data;
}

function getErrorMessage(error) {
  return (
    error.response?.data?.message ||
    "Something went wrong while processing categories."
  );
}

export const useCategoryStore = defineStore("category", () => {
  const categories = ref([]);
  const loading = ref(false);
  const saving = ref(false);
  const error = ref(null);
  const currentFilters = ref({
    search: "",
    status: "all",
  });

  // Laravel pagination information.
  const pagination = ref({
    current_page: 1,
    last_page: 1,
    per_page: 15,
    total: 0,
  });

  const totalCategories = computed(() => pagination.value.total);

  const activeCategories = computed(() =>
    categories.value.filter((category) => category.is_active),
  );

  const inactiveCategories = computed(() =>
    categories.value.filter((category) => !category.is_active),
  );

  async function fetchCategories(params = {}) {
    currentFilters.value = {
      search: params.search ?? "",
      status: params.status ?? "all",
    };
    loading.value = true;
    error.value = null;

    try {
      const response = await categoryService.getAll(params);
      const result = response.data;

      // Laravel paginated resource collections use data + meta.
      categories.value = result.data ?? [];

      if (result.meta) {
        pagination.value = {
          current_page: result.meta.current_page ?? 1,
          last_page: result.meta.last_page ?? 1,
          per_page: result.meta.per_page ?? 15,
          total: result.meta.total ?? categories.value.length,
        };
      } else {
        pagination.value = {
          current_page: 1,
          last_page: 1,
          per_page: categories.value.length || 15,
          total: categories.value.length,
        };
      }

      return categories.value;
    } catch (err) {
      error.value = getErrorMessage(err);
      throw err;
    } finally {
      loading.value = false;
    }
  }

  async function fetchActiveCategories() {
    loading.value = true;
    error.value = null;

    try {
      const response = await categoryService.getActive();
      const result = getPayload(response);

      return Array.isArray(result) ? result : [];
    } catch (err) {
      error.value = getErrorMessage(err);
      throw err;
    } finally {
      loading.value = false;
    }
  }

  async function fetchCategory(id) {
    error.value = null;

    try {
      const response = await categoryService.getById(id);
      return getPayload(response);
    } catch (err) {
      error.value = getErrorMessage(err);
      throw err;
    }
  }

  async function createCategory(data) {
    saving.value = true;
    error.value = null;

    try {
      const response = await categoryService.create(data);
      await fetchCategories({
        ...currentFilters.value,
        page: pagination.value.current_page,
      });

      return getPayload(response);
    } catch (err) {
      error.value = getErrorMessage(err);
      throw err;
    } finally {
      saving.value = false;
    }
  }

  async function updateCategory(id, data) {
    saving.value = true;
    error.value = null;

    try {
      const response = await categoryService.update(id, data);
      await fetchCategories({
        ...currentFilters.value,
        page: pagination.value.current_page,
      });

      return getPayload(response);
    } catch (err) {
      error.value = getErrorMessage(err);
      throw err;
    } finally {
      saving.value = false;
    }
  }

  async function deleteCategory(id) {
    saving.value = true;
    error.value = null;

    try {
      const response = await categoryService.delete(id);

      // If the last row on a page was deleted, move to the previous page.
      const nextPage =
        categories.value.length === 1 && pagination.value.current_page > 1
          ? pagination.value.current_page - 1
          : pagination.value.current_page;

      await fetchCategories({
        ...currentFilters.value,
        page: nextPage,
      });

      return response.data;
    } catch (err) {
      error.value = getErrorMessage(err);
      throw err;
    } finally {
      saving.value = false;
    }
  }

  function clearError() {
    error.value = null;
  }

  return {
    categories,
    loading,
    saving,
    error,
    pagination,
    totalCategories,
    activeCategories,
    inactiveCategories,
    fetchCategories,
    fetchActiveCategories,
    fetchCategory,
    createCategory,
    updateCategory,
    deleteCategory,
    clearError,
  };
});
