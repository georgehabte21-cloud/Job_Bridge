import {
  LayoutDashboard,
  Users,
  Building2,
  BriefcaseBusiness,
  Tags,
  ClipboardList,
  Settings,
} from "lucide-vue-next";

export const adminSidebar = [
  {
    label: "Administration",
    items: [
      {
        label: "Dashboard",
        to: "/admin/dashboard",
        icon: LayoutDashboard,
      },
      {
        label: "Platform Settings",
        to: "/admin/setting",
        icon: Settings,
      },
      {
        label: "User Management",
        to: "/admin/users",
        icon: Users,
      },

      {
        label: "Job Moderation",
        to: "/admin/moderation",
        icon: BriefcaseBusiness,
      },

      {
        label: "Audit Logs",
        to: "/admin/audit-logs",
        icon: ClipboardList,
      },
      {
        label: "Profile",
        to: "/admin/profile",
        icon: Users,
      },
      {
        label: "Notifications",
        to: "/admin/notifications",
        icon: Tags,
      },
      {
        label: "Roles & Permissions",
        to: "/admin/roles-permissions",
        icon: Building2,
      },
    ],
  },
];
