import { defineStore } from "pinia";
import { ref, computed } from "vue";

import {
  getManagedJobs,
  getRecruiterCompany,
  getJobCategories,
  createJob,
  updateJob,
  publishJob,
  closeJob,
} from "@/services/recruiterJobService";

const unwrap = (response) => response?.data ?? response;

export const useRecruiterJobStore = defineStore("recruiterJobs", () => {
  const jobs = ref([]);
  const company = ref(null);
  const categories = ref([]);

  const loading = ref(false);
  const saving = ref(false);
  const error = ref("");

  const search = ref("");
  const selectedStatus = ref("all");
  const selectedType = ref("all");
  const currentPage = ref(1);
  const lastPage = ref(1);
  const total = ref(0);

  const counts = computed(() => ({
    all: jobs.value.length,
    published: jobs.value.filter((job) => job.status === "published").length,
    draft: jobs.value.filter((job) => job.status === "draft").length,
    closed: jobs.value.filter((job) => job.status === "closed").length,
  }));

  const filteredJobs = computed(() => {
    let result = jobs.value;

    if (selectedStatus.value !== "all") {
      result = result.filter((job) => job.status === selectedStatus.value);
    }

    if (selectedType.value !== "all") {
      result = result.filter(
        (job) => job.employment_type === selectedType.value,
      );
    }

    const term = search.value.trim().toLowerCase();

    if (term) {
      result = result.filter((job) =>
        [job.title, job.location, job.slug, job.category?.name]
          .filter(Boolean)
          .some((value) => String(value).toLowerCase().includes(term)),
      );
    }

    return result;
  });

  async function fetchJobs(page = 1) {
    loading.value = true;
    error.value = "";

    try {
      const response = unwrap(await getManagedJobs({ page }));
      const payload = response?.data ?? response;

      jobs.value = Array.isArray(payload) ? payload : [];
      currentPage.value = response?.current_page ?? page;
      lastPage.value = response?.last_page ?? 1;
      total.value = response?.total ?? jobs.value.length;
    } catch (err) {
      error.value =
        err.response?.data?.message || "Unable to load your job listings.";
      jobs.value = [];
    } finally {
      loading.value = false;
    }
  }

  async function fetchCompany(companyId) {
    if (!companyId) {
      company.value = null;
      return;
    }

    const response = unwrap(await getRecruiterCompany(companyId));
    company.value = response?.data ?? response;
  }

  async function fetchCategories() {
    const response = unwrap(await getJobCategories());
    const payload = response?.data ?? response;
    categories.value = Array.isArray(payload) ? payload : [];
  }

  async function saveJob(payload, jobId = null) {
    saving.value = true;
    error.value = "";

    try {
      if (jobId) {
        await updateJob(jobId, payload);
      } else {
        await createJob(payload);
      }

      await fetchJobs(currentPage.value);
      return true;
    } catch (err) {
      error.value =
        err.response?.data?.message || "Unable to save the job listing.";
      throw err;
    } finally {
      saving.value = false;
    }
  }

  async function publish(jobId) {
    await publishJob(jobId);
    await fetchJobs(currentPage.value);
  }

  async function close(jobId) {
    await closeJob(jobId);
    await fetchJobs(currentPage.value);
  }

  function setStatus(status) {
    selectedStatus.value = status;
  }

  function resetFilters() {
    search.value = "";
    selectedStatus.value = "all";
    selectedType.value = "all";
  }

  return {
    jobs,
    company,
    categories,
    loading,
    saving,
    error,
    search,
    selectedStatus,
    selectedType,
    currentPage,
    lastPage,
    total,
    counts,
    filteredJobs,
    fetchJobs,
    fetchCompany,
    fetchCategories,
    saveJob,
    publish,
    close,
    setStatus,
    resetFilters,
  };
});
