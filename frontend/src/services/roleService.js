import api from "../api/axios";

export default {
  list(params = {}) {
    return api.get("/roles", { params });
  },

  get(id) {
    return api.get(`/roles/${id}`);
  },

  create(data) {
    return api.post("/roles", data);
  },

  update(id, data) {
    return api.put(`/roles/${id}`, data);
  },

  patch(id, data) {
    return api.patch(`/roles/${id}`, data);
  },

  delete(id) {
    return api.delete(`/roles/${id}`);
  },

  listPermissions(roleId) {
    return api.get(`/roles/${roleId}/permissions`);
  },

  assignPermissions(roleId, permissionIds) {
    return api.post(`/roles/${roleId}/permissions`, {
      permission_ids: permissionIds,
    });
  },

  removePermission(roleId, permissionId) {
    return api.delete(`/roles/${roleId}/permissions/${permissionId}`);
  },
};
