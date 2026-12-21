
import api from "../api/axios";

export const getPublicJobs = async (params = {}) => {
  const response = await api.get("/job-listings", { params });
  return response.data;
};

export const getPublicJobBySlug = async (slug) => {
  const response = await api.get(
    `/job-listings/${encodeURIComponent(slug)}`,
  );
  return response.data;
};

export const getPublicJobCategories = async () => {
  const response = await api.get("/job-categories");
  return response.data;
};
