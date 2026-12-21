import DashboardLayout from "../../components/dashboard/DashboardLayout.vue";
import SeekerDashboardView from "../../views/job-seeker/SeekerDashboardView.vue";
import JobExplorerFeedView from "@/views/job-seeker/JobExplorerFeedView.vue";
import MyApplicationsFeedView from "@/views/job-seeker/MyApplicationsFeedView.vue";
import SeekerJobDetailView from "@/views/job-seeker/SeekerJobDetailView.vue";
import UserProfileView from "@/views/job-seeker/UserProfileView.vue";
import NotificationsCenterView from "@/views/NotificationsCenterView.vue";
export default [
  {
    path: "/seeker",
    component: DashboardLayout,
    props: { role: "jobseeker" },
    meta: {
      requiresAuth: true,
      roles: ["job-seeker"],
    },
    children: [
      {
        path: "dashboard",
        name: "seekerdashboard",
        component: SeekerDashboardView,
      },
      
      {
        path: "application",
        name: "Applications",
        component: MyApplicationsFeedView,
      },
      {
        path: "jobs",
        name: "Jobs",
        component: JobExplorerFeedView,
      },
      {
        path: "jobs/:slug",
        name: "SeekerJobDetail",
        component: SeekerJobDetailView,
      },
      
      {
        path: "profile",
        name: "Profile",
        component: UserProfileView,
      },
      {
        path: "notifications",
        name: "Notifications",
        component: NotificationsCenterView,
      }
    ],
  },
];
