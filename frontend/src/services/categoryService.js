import api from "../api/axios";

export default {
  // Admin: paginated categories with search/status filters.
  getAll(params = {}) {
    return api.get("/admin/job-categories", { params });
  },

  // Public: active categories.
  getActive() {
    return api.get("/job-categories");
  },

  // Admin: one category.
  getById(id) {
    return api.get(`/admin/job-categories/${id}`);
  },

  // Admin: create category.
  create(data) {
    return api.post("/admin/job-categories", data);
  },

  // Admin: update category.
  update(id, data) {
    return api.put(`/admin/job-categories/${id}`, data);
  },

  // Admin: delete category.
  delete(id) {
    return api.delete(`/admin/job-categories/${id}`);
  },

  // Admin: real database statistics.
  getStatistics() {
    return api.get("/admin/job-categories/statistics");
  },
};
