import api from "../api/axios";

export default {
  // Get the logged-in recruiter's company application status
  applicationStatus() {
    return api.get("/company/application-status");
  },

  // Get pending company applications for administrators
  pendingApplications() {
    return api.get("/admin/company-applications/pending");
  },

  // Approve a company application
  approve(id) {
    return api.post(`/admin/company-applications/${id}/approve`);
  },

  // Reject a company application
  reject(id, rejectionReason) {
    return api.post(`/admin/company-applications/${id}/reject`, {
      rejection_reason: rejectionReason,
    });
  },

  // Get approved companies for the public directory.
  getCompanies(filters = {}) {
    const params = {};

    if (filters.search?.trim()) {
      params.search = filters.search.trim();
    }

    if (filters.industry?.trim()) {
      params.industry = filters.industry.trim();
    }

    if (filters.active_hiring === true) {
      params.active_hiring = "true";
    }

    if (filters.page) {
      params.page = filters.page;
    }

    return api.get("/companies", { params });
  },

  // Get one approved company and its public open jobs.
  getCompanyBySlug(slug) {
    if (!slug) {
      return Promise.reject(new Error("Company slug is required."));
    }

    return api.get(`/companies/${encodeURIComponent(slug)}`);
  },
};
