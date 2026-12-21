import { computed, ref } from "vue";
import { defineStore } from "pinia";

export const usePermissionStore = defineStore("permission", () => {
  const permissions = ref([]);
  const roles = ref([]);

  const permissionSlugs = computed(() =>
    permissions.value
      .map((permission) =>
        typeof permission === "string" ? permission : permission.slug,
      )
      .filter(Boolean),
  );

  const roleSlugs = computed(() =>
    roles.value
      .map((role) => (typeof role === "string" ? role : role.slug))
      .filter(Boolean),
  );

  function loadFromUser(user) {
    roles.value = user?.roles ?? [];

    const directPermissions = user?.permissions ?? [];
    const rolePermissions = roles.value.flatMap(
      (role) => role.permissions ?? [],
    );

    const combined = [...directPermissions, ...rolePermissions];
    const unique = new Map();

    for (const permission of combined) {
      const slug =
        typeof permission === "string" ? permission : permission.slug;

      if (slug) unique.set(slug, permission);
    }

    permissions.value = [...unique.values()];
  }

  function hasPermission(slug) {
    return permissionSlugs.value.includes(slug);
  }

  function hasAnyPermission(slugs = []) {
    return slugs.some((slug) => hasPermission(slug));
  }

  function hasAllPermissions(slugs = []) {
    return slugs.every((slug) => hasPermission(slug));
  }

  function hasRole(slug) {
    return roleSlugs.value.includes(slug);
  }

  function clear() {
    roles.value = [];
    permissions.value = [];
  }

  return {
    roles,
    permissions,
    permissionSlugs,
    roleSlugs,
    loadFromUser,
    hasPermission,
    hasAnyPermission,
    hasAllPermissions,
    hasRole,
    clear,
  };
});
