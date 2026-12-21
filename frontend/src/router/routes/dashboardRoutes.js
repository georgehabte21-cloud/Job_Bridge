import Dashboard from "../../views/dashboard.vue";

export default [
  {
    path: "/dashboard",
    name: "Dashboard",
    component: Dashboard,
    meta: { requiresAuth: true },
  },
];
