import {
  LayoutDashboard,
  Building2,
  BriefcaseBusiness,
  Users,
} from "lucide-vue-next";

export const recruiterSidebar = [
  {
    label: "Overview",
    items: [
      {
        label: "Dashboard",
        to: "/recruiter/dashboard",
        icon: LayoutDashboard,
      },
    ],
  },
  {
    label: "Recruitment",
    items: [
      {
        label: "Company Profile",
        to: "/recruiter/company",
        icon: Building2,
      },
      {
        label: "Manage Jobs",
        to: "/recruiter/jobmanegment",
        icon: BriefcaseBusiness,
      },
      {
        label: "Applicants",
        to: "/recruiter/applicants",
        icon: Users,
      },
      {
        label: "My Profile",
        to: "/recruiter/profile",
        icon: Users,
      },
      {
        label: "Notifications",
        to: "/recruiter/notifications",
        icon: Users,
      },
    ],
  },
];
