import {
  LayoutDashboard,
  Search,
  Users,
  FileText,
  UserRound,
} from "lucide-vue-next";

export const jobSeekerSidebar = [
  {
    label: "My Career",
    items: [
      {
        label: "Dashboard",
        to: "/seeker/dashboard",
        icon: LayoutDashboard,
      },
      {
        label: "Browse Jobs",
        to: "/seeker/jobs",
        icon: Search,
      },
      {
        label: "My Application",
        to: "/seeker/application",
        icon: FileText,
      },

      {
        label: "My Profile",
        to: "/seeker/profile",
        icon: UserRound,
      },
      {
        label: "Notifications",
        to: "/seeker/notifications",
        icon: Users,
      },
    ],
  },
];
