import { createRouter, createWebHistory } from "vue-router";
import { useAuthStore } from "../stores/auth";
import { usePermissionStore } from "../stores/permission";

import publicRoutes from "./routes/publicRoutes";
import authRoutes from "./routes/authRoutes";
import dashboardRoutes from "./routes/dashboardRoutes";
import recruiterRoutes from "./routes/recruiterRoutes";
import jobSeekerRoutes from "./routes/jobSeekerRoutes";
import adminRoutes from "./routes/adminRoutes";

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),

  routes: [
    ...publicRoutes,
    ...authRoutes,
    ...dashboardRoutes,
    ...recruiterRoutes,
    ...jobSeekerRoutes,
    ...adminRoutes,
  ],

  scrollBehavior() {
    return { top: 0 };
  },
});

router.beforeEach(async (to) => {
  const authStore = useAuthStore();
  const requiresAuth = to.matched.some((record) => record.meta.requiresAuth);

  if (!authStore.token) {
    return requiresAuth
      ? {
          name: "Login",
          query: { redirect: to.fullPath },
        }
      : true;
  }

  // Refresh user, roles, and permissions from Laravel when needed.
  if (!authStore.user) {
    try {
      await authStore.initialize();
    } catch {
      return requiresAuth
        ? {
            name: "Login",
            query: { redirect: to.fullPath },
          }
        : true;
    }
  }

  if (!requiresAuth) {
    return true;
  }

  if (!authStore.user) {
    return {
      name: "Login",
      query: { redirect: to.fullPath },
    };
  }

  const permissionStore = usePermissionStore();
  const records = to.matched;

  const requiredPermissions = [
    ...new Set(records.flatMap((record) => record.meta.permissions ?? [])),
  ];

  const requiredAnyPermissions = [
    ...new Set(records.flatMap((record) => record.meta.anyPermissions ?? [])),
  ];

  // Use these for exceptional pages that genuinely require a specific role.
  const requiredRoles = [
    ...new Set(records.flatMap((record) => record.meta.roles ?? [])),
  ];

  if (
    requiredPermissions.length &&
    !permissionStore.hasAllPermissions(requiredPermissions)
  ) {
    return { name: "Home" };
  }

  if (
    requiredAnyPermissions.length &&
    !permissionStore.hasAnyPermission(requiredAnyPermissions)
  ) {
    return { name: "Home" };
  }

  if (
    requiredRoles.length &&
    !requiredRoles.some((role) => permissionStore.hasRole(role))
  ) {
    return { name: "Home" };
  }

  return true;
});

export default router;
