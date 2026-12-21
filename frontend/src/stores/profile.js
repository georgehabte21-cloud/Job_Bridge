import { computed, ref } from "vue";
import { defineStore } from "pinia";

import profileService from "../services/profileService";
import { useAuthStore } from "./auth";

function getPayload(response) {
  return response.data?.data ?? response.data;
}

function getErrorMessage(error) {
  const response = error.response?.data;

  if (response?.errors) {
    const firstError = Object.values(response.errors).flat()[0];

    if (firstError) return firstError;
  }

  return (
    response?.message ||
    error.message ||
    "Something went wrong. Please try again."
  );
}

export const useProfileStore = defineStore("profile", () => {
  // State
  const profile = ref(null);

  const loading = ref(false);
  const saving = ref(false);
  const uploading = ref(false);

  const error = ref(null);
  const successMessage = ref(null);

  // Computed properties
  const user = computed(() => profile.value);

  const company = computed(() => profile.value?.company ?? null);

  const jobSeekerProfile = computed(
    () => profile.value?.job_seeker_profile ?? null,
  );

  const recruiterProfile = computed(
    () => profile.value?.recruiter_profile ?? null,
  );

  const roles = computed(() => profile.value?.roles ?? []);

  const hasCv = computed(() => Boolean(jobSeekerProfile.value?.cv_path));

  const companyApprovalStatus = computed(
    () => company.value?.approval_status ?? null,
  );

  // Internal helpers
  function updateLocalProfile(data) {
    if (!data) return;

    profile.value = {
      ...(profile.value ?? {}),
      ...data,
    };

    const authStore = useAuthStore();

    if (authStore.user) {
      authStore.user = {
        ...authStore.user,
        ...data,
      };
    }
  }

  function getCompanyId(companyId = null) {
    const id = companyId ?? company.value?.id;

    if (!id) {
      throw new Error("No company information found.");
    }

    return id;
  }

  async function execute(action, message) {
    error.value = null;
    successMessage.value = null;
    saving.value = true;

    try {
      const response = await action();
      successMessage.value = message;

      return getPayload(response);
    } catch (err) {
      error.value = getErrorMessage(err);
      throw err;
    } finally {
      saving.value = false;
    }
  }

  // Retrieve complete profile
  async function fetchProfile() {
    loading.value = true;
    error.value = null;

    try {
      const response = await profileService.getProfile();
      const data = getPayload(response);

      profile.value = data;

      const authStore = useAuthStore();

      if (data) {
        authStore.user = data;
      }

      return profile.value;
    } catch (err) {
      error.value = getErrorMessage(err);
      throw err;
    } finally {
      loading.value = false;
    }
  }

  // Update shared information: name and email
  async function updateProfile(data) {
    return execute(async () => {
      const response = await profileService.updateProfile(data);

      updateLocalProfile(getPayload(response));

      return response;
    }, "Personal information updated successfully.");
  }

  // Job Seeker
  async function updateJobSeekerProfile(data) {
    return execute(async () => {
      const response = await profileService.updateJobSeekerProfile(data);

      await fetchProfile();

      return response;
    }, "Job Seeker profile updated successfully.");
  }

  async function uploadCv(file) {
    error.value = null;
    successMessage.value = null;
    uploading.value = true;

    try {
      const response = await profileService.uploadCv(file);

      await fetchProfile();

      successMessage.value = "CV uploaded successfully.";

      return getPayload(response);
    } catch (err) {
      error.value = getErrorMessage(err);
      throw err;
    } finally {
      uploading.value = false;
    }
  }

  async function downloadCv() {
    error.value = null;

    try {
      const response = await profileService.downloadCv();

      return response.data;
    } catch (err) {
      error.value = getErrorMessage(err);
      throw err;
    }
  }

  async function deleteCv() {
    return execute(async () => {
      const response = await profileService.deleteCv();

      await fetchProfile();

      return response;
    }, "CV deleted successfully.");
  }

  // Recruiter
  async function updateRecruiterProfile(data) {
    return execute(async () => {
      const response = await profileService.updateRecruiterProfile(data);

      await fetchProfile();

      return response;
    }, "Recruiter profile updated successfully.");
  }

  // Recruiter company
  async function fetchCompany(companyId = null) {
    error.value = null;
    loading.value = true;

    try {
      const id = getCompanyId(companyId);

      const response = await profileService.getCompany(id);
      const data = getPayload(response);

      if (profile.value) {
        profile.value.company = data;
      }

      return data;
    } catch (err) {
      error.value = getErrorMessage(err);
      throw err;
    } finally {
      loading.value = false;
    }
  }

  async function updateCompany(data, companyId = null) {
    return execute(async () => {
      const id = getCompanyId(companyId);

      const response = await profileService.updateCompany(id, data);

      await fetchCompany(id);

      return response;
    }, "Company information updated successfully.");
  }

  async function uploadCompanyLogo(file, companyId = null) {
    error.value = null;
    successMessage.value = null;
    uploading.value = true;

    try {
      const id = getCompanyId(companyId);

      const response = await profileService.uploadCompanyLogo(id, file);

      await fetchCompany(id);

      successMessage.value = "Company logo updated successfully.";

      return getPayload(response);
    } catch (err) {
      error.value = getErrorMessage(err);
      throw err;
    } finally {
      uploading.value = false;
    }
  }

  async function resubmitCompany(companyId = null) {
    return execute(async () => {
      const id = getCompanyId(companyId);

      const response = await profileService.resubmitCompany(id);

      await fetchCompany(id);

      return response;
    }, "Company application resubmitted successfully.");
  }

  // Shared password management
  async function changePassword(data) {
    return execute(
      () => profileService.changePassword(data),
      "Password changed successfully.",
    );
  }

  // Clear messages
  function clearMessages() {
    error.value = null;
    successMessage.value = null;
  }

  // Reset profile state
  function clearProfile() {
    profile.value = null;
    loading.value = false;
    saving.value = false;
    uploading.value = false;
    clearMessages();
  }

  return {
    // State
    profile,
    loading,
    saving,
    uploading,
    error,
    successMessage,

    // Computed
    user,
    company,
    jobSeekerProfile,
    recruiterProfile,
    roles,
    hasCv,
    companyApprovalStatus,

    // Actions
    fetchProfile,
    updateProfile,

    updateJobSeekerProfile,
    uploadCv,
    downloadCv,
    deleteCv,

    updateRecruiterProfile,

    fetchCompany,
    updateCompany,
    uploadCompanyLogo,
    resubmitCompany,

    changePassword,

    clearMessages,
    clearProfile,
  };
});
