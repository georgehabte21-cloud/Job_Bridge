import api from "../api/axios";

export default {
  list(params = {}) {
    return api.get("/permissions", { params });
  },

  get(id) {
    return api.get(`/permissions/${id}`);
  },

  create(data) {
    return api.post("/permissions", data);
  },

  update(id, data) {
    return api.put(`/permissions/${id}`, data);
  },

  patch(id, data) {
    return api.patch(`/permissions/${id}`, data);
  },

  delete(id) {
    return api.delete(`/permissions/${id}`);
  },
};
