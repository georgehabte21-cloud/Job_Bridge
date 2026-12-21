import api from "../api/axios";

const profileService = {
  // Shared profile
  getProfile() {
    return api.get("/profile");
  },

  updateProfile(data) {
    return api.put("/profile", data);
  },

  // Job Seeker profile
  updateJobSeekerProfile(data) {
    return api.put("/jobseeker/profile", data);
  },

  uploadCv(file) {
    const formData = new FormData();
    formData.append("cv", file);

    return api.post("/jobseeker/profile/cv", formData);
  },

  downloadCv() {
    return api.get("/jobseeker/profile/cv", {
      responseType: "blob",
    });
  },

  deleteCv() {
    return api.delete("/jobseeker/profile/cv");
  },

  // Recruiter profile
  updateRecruiterProfile(data) {
    return api.put("/recruiter/profile", data);
  },

  // Recruiter company
  getCompany(companyId) {
    return api.get(`/recruiter/companies/${companyId}`);
  },

  updateCompany(companyId, data) {
    return api.patch(`/recruiter/companies/${companyId}`, data);
  },

  uploadCompanyLogo(companyId, file) {
    const formData = new FormData();

    formData.append("_method", "PATCH");
    formData.append("logo", file);

    return api.post(`/recruiter/companies/${companyId}`, formData);
  },

  resubmitCompany(companyId) {
    return api.post(`/recruiter/companies/${companyId}/resubmit`);
  },

  // Shared account security
  changePassword(data) {
    return api.put("/change-password", data);
  },
};

export default profileService;
