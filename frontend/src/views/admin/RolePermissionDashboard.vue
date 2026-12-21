<template>
  <div
    class="min-h-screen bg-slate-50 font-sans text-slate-800 p-4 md:p-8 space-y-6"
  >
    <!-- Header -->
    <header
      class="flex flex-col lg:flex-row lg:items-center lg:justify-between pb-2 gap-4"
    >
      <div>
        <div
          class="flex items-center gap-2 text-xs font-semibold tracking-wider text-slate-400 uppercase"
        >
          <span>Dashboard</span>
          <svg
            class="h-3 w-3 text-slate-300"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M9 5l7 7-7 7"
            />
          </svg>
          <span class="text-blue-600">Access Control</span>
        </div>

        <h1 class="text-3xl font-bold tracking-tight text-slate-900 mt-1">
          Role & Permission Management
        </h1>

        <p class="text-sm text-slate-500 mt-1">
          Manage user roles, permissions, and access across the CareerBridge
          platform.
        </p>
      </div>

      <!-- Action buttons -->
      <div class="flex flex-wrap items-center gap-2.5">
        <button
          type="button"
          @click="openCreateModal"
          class="px-4 py-2 bg-blue-900 hover:bg-blue-800 text-white text-xs font-semibold rounded-lg flex items-center gap-1.5 shadow-sm transition"
        >
          <svg
            xmlns="http://www.w3.org/2000/svg"
            class="h-4 w-4"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
            stroke-width="2"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              d="M12 4v16m8-8H4"
            />
          </svg>
          Create Role
        </button>

        <button
          type="button"
          @click="openPermissionManagement"
          class="px-3 py-2 bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 text-xs font-semibold rounded-lg flex items-center gap-1.5 shadow-sm transition"
        >
          <svg
            xmlns="http://www.w3.org/2000/svg"
            class="h-4 w-4 text-slate-400"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
            stroke-width="2"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"
            />
          </svg>
          Add Permission
        </button>

        <button
          type="button"
          @click="openAssignRole"
          class="w-full sm:w-auto px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold rounded-lg flex items-center justify-center gap-1.5 shadow-sm transition"
        >
          <svg
            xmlns="http://www.w3.org/2000/svg"
            class="h-4 w-4 text-slate-400"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
            stroke-width="2"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              d="M18 9v3m0 0v3m0-3h3m-3 0H9m4-4a3 3 0 11-6 0 3 3 0 016 0zm-6 8a6 6 0 00-6 6h12a6 6 0 00-6-6z"
            />
          </svg>
          Assign Role to User
        </button>
      </div>
    </header>

    <!-- Global messages -->
    <div
      v-if="error"
      class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700"
    >
      {{ error }}
    </div>

    <div
      v-if="success"
      class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700"
    >
      {{ success }}
    </div>

    <!-- Existing telemetry component -->
    <PerformanceTelemetry />

    <!-- Main layout -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
      <!-- Left: Role registry -->
      <div class="lg:col-span-7 space-y-6">
        <!-- Search toolbar -->
        <div
          class="flex flex-col sm:flex-row items-center gap-3 bg-white border border-slate-200 p-4 rounded-xl shadow-sm"
        >
          <div
            class="flex items-center gap-1 text-xs font-bold text-slate-500 uppercase tracking-wide shrink-0"
          >
            <span>System Roles</span>

            <span
              class="bg-slate-100 text-slate-600 px-1.5 py-0.5 rounded-md font-black"
            >
              {{ roles.length }} Loaded
            </span>
          </div>

          <div class="relative w-full sm:flex-1">
            <span
              class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400"
            >
              <svg
                xmlns="http://www.w3.org/2000/svg"
                class="h-3.5 w-3.5"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
                />
              </svg>
            </span>

            <input
              v-model="search"
              type="text"
              placeholder="Search roles by name, slug or description..."
              class="w-full pl-9 pr-4 py-1.5 border border-slate-200 rounded-lg text-xs bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:bg-white transition"
            />
          </div>

          <button
            type="button"
            @click="loadRoles"
            :disabled="loading"
            class="px-3 py-1.5 bg-white border border-slate-200 text-slate-600 rounded-lg text-xs font-medium hover:bg-slate-50 flex items-center gap-1 shrink-0 disabled:opacity-50"
          >
            <svg
              class="h-3.5 w-3.5"
              fill="none"
              viewBox="0 0 24 24"
              stroke="currentColor"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M4 4v5h5M20 20v-5h-5M5 9a7 7 0 0112-3l3 3M4 15l3 3a7 7 0 0012-3"
              />
            </svg>
            Refresh
          </button>
        </div>

        <!-- Role loading -->
        <div v-if="loading" class="py-8 text-center text-slate-500">
          Loading roles from the database...
        </div>

        <!-- Role cards -->
        <div v-else-if="filteredRoles.length" class="space-y-4">
          <RoleConfigurationCard
            v-for="role in filteredRoles"
            :key="role.id"
            :title="role.name"
            :slug="role.slug"
            :description="role.description"
            :users-count="role.users_count ?? 0"
            :perms-text="role.permissions_count ?? 0"
            :tier="role.slug === 'system-admin' ? 'Critical' : 'Standard'"
            :protected-status="role.slug === 'system-admin'"
            :is-selected="selectedRole?.id === role.id"
            @select="selectRole(role)"
            @edit="openEditModal(role)"
            @manage-permissions="manageRolePermissions(role)"
            @delete="deleteRole(role)"
          />
        </div>

        <!-- No results -->
        <div
          v-else
          class="rounded-xl border border-slate-200 bg-white p-8 text-center text-slate-500"
        >
          {{
            search
              ? "No roles match your search."
              : "No roles found in the database."
          }}
        </div>

        <!-- Pagination -->
        <div
          v-if="pagination.lastPage > 1"
          class="flex items-center justify-between rounded-xl border border-slate-200 bg-white p-4"
        >
          <span class="text-xs text-slate-500">
            Page {{ pagination.currentPage }} of {{ pagination.lastPage }}
          </span>

          <div class="flex gap-2">
            <button
              type="button"
              :disabled="pagination.currentPage <= 1 || loading"
              class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs disabled:opacity-40"
              @click="changePage(pagination.currentPage - 1)"
            >
              Previous
            </button>

            <button
              type="button"
              :disabled="
                pagination.currentPage >= pagination.lastPage || loading
              "
              class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs disabled:opacity-40"
              @click="changePage(pagination.currentPage + 1)"
            >
              Next
            </button>
          </div>
        </div>
      </div>

      <!-- Right: Dynamic selected role inspector -->
      <aside class="lg:col-span-5">
        <RightInspectorPanel
          :role="selectedRole"
          :permissions="selectedPermissions"
          :permissions-loading="permissionsLoading"
          @close="clearSelection"
          @manage-permissions="manageRolePermissions"
          @edit="openEditModal"
        />
      </aside>
    </div>

    <!-- Create/Edit Role Modal -->
    <div
      v-if="showRoleModal"
      class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4"
      @click.self="closeRoleModal"
    >
      <div class="w-full max-w-lg rounded-xl bg-white p-6 shadow-xl">
        <div class="mb-5 flex items-center justify-between">
          <div>
            <h2 class="text-xl font-bold text-slate-800">
              {{ editingRole ? "Edit Role" : "Create Role" }}
            </h2>
            <p class="mt-1 text-xs text-slate-500">
              Configure a role for the CareerBridge platform.
            </p>
          </div>

          <button
            type="button"
            class="text-2xl text-slate-400 hover:text-slate-700"
            @click="closeRoleModal"
          >
            ×
          </button>
        </div>

        <form class="space-y-4" @submit.prevent="saveRole">
          <div>
            <label class="mb-1 block text-sm font-semibold text-slate-700">
              Role Name
            </label>

            <input
              v-model="roleForm.name"
              type="text"
              required
              maxlength="100"
              placeholder="Example: Content Moderator"
              class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm outline-none focus:border-[#0F9F8F]"
            />
          </div>

          <div>
            <label class="mb-1 block text-sm font-semibold text-slate-700">
              Role Slug
            </label>

            <input
              v-model="roleForm.slug"
              type="text"
              required
              maxlength="100"
              placeholder="content-moderator"
              class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm outline-none focus:border-[#0F9F8F]"
            />

            <p class="mt-1 text-xs text-slate-500">
              Use lowercase letters, numbers, and hyphens.
            </p>
          </div>

          <div>
            <label class="mb-1 block text-sm font-semibold text-slate-700">
              Description
            </label>

            <textarea
              v-model="roleForm.description"
              rows="3"
              placeholder="Describe the purpose of this role..."
              class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm outline-none focus:border-[#0F9F8F]"
            />
          </div>
          <div>
            <label class="mb-1 block text-sm font-semibold text-slate-700">
              Default Route
            </label>

            <input
              v-model="roleForm.default_route"
              type="text"
              maxlength="255"
              placeholder="/admin/dashboard"
              class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm outline-none focus:border-[#0F9F8F]"
            />

            <p class="mt-1 text-xs text-slate-500">
              Enter the frontend route where users with this role should go
              after login.
            </p>
          </div>

          <div
            v-if="modalError"
            class="rounded-lg bg-red-50 p-3 text-sm text-red-700"
          >
            {{ modalError }}
          </div>

          <div class="flex justify-end gap-3 pt-2">
            <button
              type="button"
              class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700"
              @click="closeRoleModal"
            >
              Cancel
            </button>

            <button
              type="submit"
              :disabled="saving"
              class="rounded-lg bg-[#163B72] px-5 py-2.5 text-sm font-semibold text-white disabled:opacity-50"
            >
              {{
                saving
                  ? "Saving..."
                  : editingRole
                    ? "Update Role"
                    : "Create Role"
              }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, onMounted, reactive, ref } from "vue";
import { useRouter } from "vue-router";

import roleService from "@/services/roleService";

import PerformanceTelemetry from "@/components/admin/acl/PerformanceTelemetry.vue";
import RoleConfigurationCard from "@/components/admin/acl/RoleConfigurationCard.vue";
import RightInspectorPanel from "@/components/admin/acl/RightInspectorPanel.vue";

const router = useRouter();

/* ---------------------------------
   State
--------------------------------- */

const roles = ref([]);
const selectedRole = ref(null);
const selectedPermissions = ref([]);

const loading = ref(false);
const permissionsLoading = ref(false);
const saving = ref(false);

const error = ref("");
const success = ref("");
const modalError = ref("");

const search = ref("");

const showRoleModal = ref(false);
const editingRole = ref(null);

const pagination = reactive({
  currentPage: 1,
  lastPage: 1,
  total: 0,
});

const emptyRoleForm = () => ({
  name: "",
  slug: "",
  description: "",
  default_route: "",
});

const roleForm = reactive(emptyRoleForm());

/* ---------------------------------
   API response helpers
--------------------------------- */

function getPayload(response) {
  return response?.data?.data ?? response?.data ?? null;
}

function getPaginatedRows(response) {
  const root = response?.data;

  // Standard Laravel paginator:
  // { data: [...], current_page: 1, last_page: 3, total: 30 }
  if (Array.isArray(root?.data)) {
    return {
      rows: root.data,
      currentPage: Number(root.current_page ?? 1),
      lastPage: Number(root.last_page ?? 1),
      total: Number(root.total ?? root.data.length),
    };
  }

  // Wrapped paginator:
  // { data: { data: [...], current_page: 1, ... } }
  if (Array.isArray(root?.data?.data)) {
    const paginator = root.data;

    return {
      rows: paginator.data,
      currentPage: Number(paginator.current_page ?? 1),
      lastPage: Number(paginator.last_page ?? 1),
      total: Number(paginator.total ?? paginator.data.length),
    };
  }

  // Simple array response
  if (Array.isArray(root)) {
    return {
      rows: root,
      currentPage: 1,
      lastPage: 1,
      total: root.length,
    };
  }

  return {
    rows: [],
    currentPage: 1,
    lastPage: 1,
    total: 0,
  };
}

function getPermissionRows(response) {
  const payload = getPayload(response);

  // Supports { permissions: [...] }.
  const permissionPayload = payload?.permissions ?? payload;

  if (Array.isArray(permissionPayload)) {
    return permissionPayload;
  }

  // Supports { permissions: { data: [...] } }.
  if (Array.isArray(permissionPayload?.data)) {
    return permissionPayload.data;
  }

  // Supports a direct paginator.
  if (Array.isArray(payload?.data)) {
    return payload.data;
  }

  return [];
}

function getErrorMessage(err, fallback) {
  const validationErrors = err.response?.data?.errors;

  if (validationErrors) {
    return Object.values(validationErrors).flat().join(" ");
  }

  return err.response?.data?.message || fallback;
}

/* ---------------------------------
   Computed roles
--------------------------------- */

const filteredRoles = computed(() => {
  const query = search.value.trim().toLowerCase();

  if (!query) return roles.value;

  return roles.value.filter((role) => {
    const searchableText = [role.name, role.slug, role.description]
      .filter(Boolean)
      .join(" ")
      .toLowerCase();

    return searchableText.includes(query);
  });
});

/* ---------------------------------
   Load roles
--------------------------------- */

async function loadRoles(page = 1) {
  loading.value = true;
  error.value = "";
  success.value = "";

  try {
    const response = await roleService.list({
      page,
    });

    const result = getPaginatedRows(response);

    roles.value = result.rows;

    pagination.currentPage = result.currentPage;
    pagination.lastPage = result.lastPage;
    pagination.total = result.total;

    // Keep the current selection if it is still in the loaded page.
    if (selectedRole.value) {
      const refreshedRole = roles.value.find(
        (role) => role.id === selectedRole.value.id,
      );

      if (refreshedRole) {
        selectedRole.value = refreshedRole;
        await loadSelectedPermissions(refreshedRole.id);
      } else {
        clearSelection();
      }
    } else if (roles.value.length > 0) {
      await selectRole(roles.value[0]);
    }
  } catch (err) {
    error.value = getErrorMessage(err, "Unable to load roles.");
  } finally {
    loading.value = false;
  }
}

/* ---------------------------------
   Load selected role permissions
--------------------------------- */

async function loadSelectedPermissions(roleId) {
  permissionsLoading.value = true;
  selectedPermissions.value = [];

  try {
    const response = await roleService.listPermissions(roleId);

    selectedPermissions.value = getPermissionRows(response);
  } catch (err) {
    error.value = getErrorMessage(
      err,
      "Unable to load the selected role's permissions.",
    );
  } finally {
    permissionsLoading.value = false;
  }
}

/* ---------------------------------
   Select role
--------------------------------- */

async function selectRole(role) {
  selectedRole.value = role;
  await loadSelectedPermissions(role.id);
}

function clearSelection() {
  selectedRole.value = null;
  selectedPermissions.value = [];
}

/* ---------------------------------
   Navigation
--------------------------------- */

function openPermissionManagement() {
  router.push({
    name: "admin-permission-management",
  });
}

function openAssignRole() {
  router.push({
    name: "admin-assign-role",
  });
}

function manageRolePermissions(role) {
  router.push({
    name: "admin-manage-role-permissions",
    params: {
      roleId: role.id,
    },
  });
}

/* ---------------------------------
   Create and edit role
--------------------------------- */

function openCreateModal() {
  editingRole.value = null;
  Object.assign(roleForm, emptyRoleForm());

  modalError.value = "";
  showRoleModal.value = true;
}

function openEditModal(role) {
  if (role.slug === "system-admin") {
    error.value = "The System Administrator role cannot be edited.";
    return;
  }

  editingRole.value = role;

  Object.assign(roleForm, {
    name: role.name || "",
    slug: role.slug || "",
    description: role.description || "",
    default_route: role.default_route || "",
  });

  modalError.value = "";
  showRoleModal.value = true;
}

function closeRoleModal() {
  showRoleModal.value = false;
  editingRole.value = null;
  modalError.value = "";
  Object.assign(roleForm, emptyRoleForm());
}

async function saveRole() {
  saving.value = true;
  modalError.value = "";
  error.value = "";
  success.value = "";

  const payload = {
    name: roleForm.name.trim(),
    slug: roleForm.slug.trim(),
    description: roleForm.description.trim() || null,
    default_route: roleForm.default_route.trim() || null,
  };

  try {
    if (editingRole.value) {
      await roleService.update(editingRole.value.id, payload);
      success.value = "Role updated successfully.";
    } else {
      await roleService.create(payload);
      success.value = "Role created successfully.";
    }

    closeRoleModal();
    await loadRoles(pagination.currentPage);
  } catch (err) {
    modalError.value = getErrorMessage(err, "Unable to save role.");
  } finally {
    saving.value = false;
  }
}

/* ---------------------------------
   Delete role
--------------------------------- */

async function deleteRole(role) {
  if (role.slug === "system-admin") {
    error.value = "The System Administrator role is protected.";
    return;
  }

  const confirmed = window.confirm(
    `Are you sure you want to delete the "${role.name}" role?`,
  );

  if (!confirmed) return;

  error.value = "";
  success.value = "";

  try {
    await roleService.delete(role.id);

    if (selectedRole.value?.id === role.id) {
      clearSelection();
    }

    success.value = "Role deleted successfully.";

    await loadRoles(pagination.currentPage);
  } catch (err) {
    error.value = getErrorMessage(err, "Unable to delete this role.");
  }
}

/* ---------------------------------
   Pagination
--------------------------------- */

async function changePage(page) {
  if (page < 1 || page > pagination.lastPage) return;

  clearSelection();
  await loadRoles(page);
}
onMounted(() => {
  loadRoles();
});
</script>
