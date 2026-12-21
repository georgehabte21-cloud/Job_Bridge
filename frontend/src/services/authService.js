import api from "../api/axios";

export default {
  register(data) {
    return api.post("/auth/register", data);
  },

  registerRecruiter(data) {
    return api.post("/auth/register/recruiter", data);
  },

  login(data) {
    return api.post("/auth/login", data);
  },

  currentUser() {
    return api.get("/user");
  },

  logout() {
    return api.post("/logout");
  },

  forgotPassword(data) {
    return api.post("/auth/forgot-password", data);
  },

  resetPassword(data) {
    return api.post("/auth/reset-password", data);
  },

  changePassword(data) {
    return api.put("/change-password", data);
  },
};
