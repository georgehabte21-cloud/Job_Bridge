import api from "../api/axios";

const userRoleService = {
  list(userId) {
    return api.get(`/users/${userId}/roles`);
  },

  assign(userId, roleIds) {
    return api.post(`/users/${userId}/roles`, {
      role_ids: Array.isArray(roleIds) ? roleIds : [roleIds],
    });
  },

  remove(userId, roleId) {
    return api.delete(`/users/${userId}/roles/${roleId}`);
  },
};

export default userRoleService;
