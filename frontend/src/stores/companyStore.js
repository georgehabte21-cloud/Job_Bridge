import { defineStore } from "pinia";
import { ref, reactive } from "vue";
import companyService from "../services/companyService";

function normalizeList(responseData) {
  // Laravel ResourceCollection: { data: [...], meta: {...} }
  if (Array.isArray(responseData?.data)) {
    return {
      items: responseData.data,
      meta: responseData.meta ?? {},
    };
  }

  // Direct array response: [...]
  if (Array.isArray(responseData)) {
    return {
      items: responseData,
      meta: {},
    };
  }

  return {
    items: [],
    meta: {},
  };
}

export const useCompanyStore = defineStore("company", () => {
  const companies = ref([]);
  const loading = ref(false);
  const error = ref(null);

  const pagination = reactive({
    current_page: 1,
    last_page: 1,
    per_page: 12,
    total: 0,
  });

  async function fetchCompanies(filters = {}) {
    loading.value = true;
    error.value = null;

    try {
      const response = await companyService.getCompanies(filters);
      const result = normalizeList(response.data);

      companies.value = result.items;

      pagination.current_page =
        result.meta.current_page ?? Number(filters.page ?? 1);

      pagination.last_page = result.meta.last_page ?? 1;
      pagination.per_page = result.meta.per_page ?? result.items.length;

      pagination.total = result.meta.total ?? result.items.length;

      return result.items;
    } catch (err) {
      error.value =
        err.response?.data?.message ??
        err.message ??
        "Unable to load companies. Please try again.";

      companies.value = [];
      pagination.current_page = 1;
      pagination.last_page = 1;
      pagination.total = 0;

      return null;
    } finally {
      loading.value = false;
    }
  }

  function clearCompanies() {
    companies.value = [];
    error.value = null;

    pagination.current_page = 1;
    pagination.last_page = 1;
    pagination.per_page = 12;
    pagination.total = 0;
  }

  return {
    companies,
    loading,
    error,
    pagination,
    fetchCompanies,
    clearCompanies,
  };
});
