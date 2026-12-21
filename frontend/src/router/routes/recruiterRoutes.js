import DashboardLayout from "../../components/dashboard/DashboardLayout.vue";
import RecruiterDashboardView from "../../views/recruiter/RecruiterDashboardView.vue";
import JobManagementView from "../../views/recruiter/JobManagementView.vue";
import ApplicantProfileView from "@/views/recruiter/ApplicantProfileView.vue";
import ApplicantManagement from "@/views/recruiter/ApplicantManagement.vue";
import RecruiterProfileView from "@/views/recruiter/RecruiterProfileView.vue";
import NotificationsCenterView from "@/views/NotificationsCenterView.vue";
export default [
  {
    path: "/recruiter",
    component: DashboardLayout,
    props: { role: "recruiter" },
    meta: {
      requiresAuth: true,
      roles: ["recruiter"],
    },
    children: [
      {
        path: "dashboard",
        name: "recruiterdashboard",
        component: RecruiterDashboardView,
      },
      {
        path: "jobmanegment",
        name: "jobmanegment",
        component: JobManagementView,
      },

      // All applicants across the recruiter's jobs
      {
        path: "applicants",
        name: "ApplicantManagement",
        component: ApplicantManagement,
      },

      // Applicants belonging to one selected job
      {
        path: "jobs/:jobListingId/applicants",
        name: "JobApplicants",
        component: ApplicantManagement,
        props: true,
      },

      // Individual applicant profile
      {
        path: "jobs/:jobListingId/applicants/:applicationId",
        name: "ApplicantProfile",
        component: ApplicantProfileView,
        props: true,
      },
      {
        path: "profile",
        name: "profile",
        component: RecruiterProfileView,
      },
      {
        path: "notifications",
        name: "notifications",
        component: NotificationsCenterView,
      },
    ],
  },
];
