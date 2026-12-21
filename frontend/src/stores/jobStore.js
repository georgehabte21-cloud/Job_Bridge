import { defineStore } from "pinia";
import { reactive, ref } from "vue";
import {
  getPublicJobs,
  getPublicJobCategories,
  getPublicJobBySlug,
} from "../services/jobService";

export const useJobStore = defineStore("jobs", () => {
  const jobs = ref([]);
  const categories = ref([]);
  const loading = ref(false);
  const categoriesLoading = ref(false);
  const error = ref("");
  const selectedJob = ref(null);
  const detailLoading = ref(false);
  const detailError = ref("");

  const pagination = ref({
    current_page: 1,
    last_page: 1,
    per_page: 15,
    total: 0,
    from: null,
    to: null,
  });

  const filters = reactive({
    search: "",
    category_id: "",
    location: "",
    employment_type: "",
    workplace_type: "",
    salary_min: "",
    salary_max: "",
  });

  async function fetchCategories() {
    if (categories.value.length || categoriesLoading.value) return;

    categoriesLoading.value = true;

    try {
      const response = await getPublicJobCategories();
      categories.value = Array.isArray(response)
        ? response
        : (response.data ?? []);
    } catch {
      categories.value = [];
    } finally {
      categoriesLoading.value = false;
    }
  }

  async function fetchJobs(options = {}) {
    loading.value = true;
    error.value = "";

    const page = options.page ?? pagination.value.current_page;
    const params = { page };

    for (const [key, value] of Object.entries(filters)) {
      if (value !== "" && value !== null && value !== undefined) {
        params[key] = value;
      }
    }

    try {
      const response = await getPublicJobs(params);

      jobs.value = response.data ?? [];

      const meta = response.meta ?? {};

      pagination.value = {
        current_page: meta.current_page ?? 1,
        last_page: meta.last_page ?? 1,
        per_page: meta.per_page ?? 15,
        total: meta.total ?? jobs.value.length,
        from: meta.from ?? null,
        to: meta.to ?? null,
      };

      return response;
    } catch (err) {
      jobs.value = [];
      error.value =
        err.response?.data?.message || "Unable to load jobs. Please try again.";
      return null;
    } finally {
      loading.value = false;
    }
  }

  async function applyFilters() {
    return fetchJobs({ page: 1 });
  }

  async function goToPage(page) {
    if (
      page < 1 ||
      page > pagination.value.last_page ||
      page === pagination.value.current_page
    ) {
      return;
    }

    await fetchJobs({ page });
  }

  async function resetFilters() {
    Object.keys(filters).forEach((key) => {
      filters[key] = "";
    });

    return fetchJobs({ page: 1 });
  }

  async function removeFilter(key) {
    if (Object.prototype.hasOwnProperty.call(filters, key)) {
      filters[key] = "";
      await fetchJobs({ page: 1 });
    }
  }
  async function fetchJobBySlug(slug) {
    detailLoading.value = true;
    detailError.value = "";
    selectedJob.value = null;

    try {
      const response = await getPublicJobBySlug(slug);
      selectedJob.value = response.data ?? null;

      if (!selectedJob.value) {
        detailError.value = "Job details could not be found.";
      }

      return selectedJob.value;
    } catch (err) {
      if (err.response?.status === 404) {
        detailError.value =
          "This job is unavailable, expired, or no longer published.";
      } else {
        detailError.value =
          err.response?.data?.message ||
          "Unable to load job details. Please try again.";
      }

      return null;
    } finally {
      detailLoading.value = false;
    }
  }

  return {
    jobs,
    categories,
    loading,
    categoriesLoading,
    error,
    pagination,
    filters,
    fetchCategories,
    fetchJobs,
    applyFilters,
    goToPage,
    resetFilters,
    removeFilter,
    selectedJob,
    detailLoading,
    detailError,
    fetchJobBySlug,
  };
});
