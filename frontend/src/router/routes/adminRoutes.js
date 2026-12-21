import DashboardLayout from "../../components/dashboard/DashboardLayout.vue";
import AdminDashboardView from "../../views/admin/AdminDashboardView.vue";
import PlatformSettingsView from "../../views/admin/PlatformSettingsView.vue";
import ModerationIndexView from "@/views/admin/ModerationIndexView.vue";
import AdminProfileView from "@/views/admin/AdminProfileView.vue";
import NotificationsCenterView from "@/views/NotificationsCenterView.vue";
import RolePermissionDashboardView from "@/views/admin/RolePermissionDashboard.vue";
import RoleDetailsView from "../../views/admin/RoleDetailsView.vue";
import ManageRolePermissionsView from "../../views/admin/ManageRolePermissionsView.vue";
import AssignRoleView from "../../views/admin/AssignRoleView.vue";
import PermissionManagementView from "../../views/admin/PermissionManagementView.vue";
export default [
  {
    path: "/admin",
    component: DashboardLayout,
    props: { role: "admin" },
    meta: {
      requiresAuth: true,
      roles: ["system-admin"],
    },
    children: [
      {
        path: "dashboard",
        name: "admindashboard",
        component: AdminDashboardView,
      },
      {
        path: "setting",
        name: "adminsetting",
        component: PlatformSettingsView,
      },
      {
        path: "moderation",
        name: "moderation",
        component: ModerationIndexView,
      },
      {
        path: "profile",
        name: "adminprofile",
        component: AdminProfileView,
      },
      {
        path: "notifications",
        name: "adminnotifications",
        component: NotificationsCenterView,
      },
      {
        path: "roles-permissions",
        name: "adminrolespermissions",
        component: RolePermissionDashboardView,
      },
      {
        path: "roles-permissions/roles/:roleId",
        name: "admin-role-details",
        component: RoleDetailsView,
      },
      {
        path: "roles-permissions/roles/:roleId/permissions",
        name: "admin-manage-role-permissions",
        component: ManageRolePermissionsView,
      },
      {
        path: "roles-permissions/assign-role",
        name: "admin-assign-role",
        component: AssignRoleView,
      },
      {
        path: "roles-permissions/permissions",
        name: "admin-permission-management",
        component: PermissionManagementView,
      },
    ],
  },
];
