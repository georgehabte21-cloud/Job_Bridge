import api from "../api/axios";

export const getManagedJobs = async (params = {}) => {
  const response = await api.get("/recruiter/job-listings", { params });
  return response.data;
};

export const getRecruiterCompany = async (companyId) => {
  const response = await api.get(`/recruiter/companies/${companyId}`);
  return response.data;
};

export const getJobCategories = async () => {
  const response = await api.get("/job-categories");
  return response.data;
};

export const createJob = async (payload) => {
  const response = await api.post("/recruiter/job-listings", payload);
  return response.data;
};

export const updateJob = async (jobId, payload) => {
  const response = await api.put(`/recruiter/job-listings/${jobId}`, payload);
  return response.data;
};

export const publishJob = async (jobId) => {
  const response = await api.post(`/recruiter/job-listings/${jobId}/publish`);
  return response.data;
};

export const closeJob = async (jobId) => {
  const response = await api.post(`/recruiter/job-listings/${jobId}/close`);
  return response.data;
};
