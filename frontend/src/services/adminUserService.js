import api from "../api/axios";

const adminUserService = {
  list(params = {}) {
    return api.get("/admin/users", { params });
  },
};

export default adminUserService;
