import api from "@/api/axios";

const jobSeekerDashboardService = {
  getDashboard() {
    return api.get("/jobseeker/dashboard/analytics");
  },
};

export default jobSeekerDashboardService;
