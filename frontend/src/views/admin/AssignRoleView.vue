<template>
  <div class="space-y-6">
    <!-- Page heading -->
    <button
      class="mb-3 text-sm font-medium text-[#163B72] hover:underline"
      @click="router.push({ name: 'adminrolespermissions' })"
    >
      ← Back to Role Management
    </button>
    <div>
      <h1 class="text-2xl font-bold text-slate-800">Assign Roles to User</h1>
      <p class="mt-1 text-sm text-slate-500">
        Search for a user and manage their assigned roles.
      </p>
    </div>

    <!-- Messages -->
    <div
      v-if="error"
      class="rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-700"
    >
      {{ error }}
    </div>

    <div
      v-if="success"
      class="rounded-lg border border-green-200 bg-green-50 p-3 text-sm text-green-700"
    >
      {{ success }}
    </div>

    <!-- Search users -->
    <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
      <h2 class="mb-4 text-lg font-semibold text-slate-800">1. Find a User</h2>

      <form
        class="flex flex-col gap-3 sm:flex-row"
        @submit.prevent="searchUsers"
      >
        <input
          v-model="search"
          type="text"
          placeholder="Search by user name or email..."
          maxlength="100"
          class="min-w-0 flex-1 rounded-lg border border-slate-300 px-4 py-3 text-sm outline-none focus:border-[#0F9F8F]"
        />

        <button
          type="submit"
          :disabled="loadingUsers"
          class="rounded-lg bg-[#163B72] px-5 py-3 text-sm font-semibold text-white disabled:opacity-50"
        >
          {{ loadingUsers ? "Searching..." : "Search Users" }}
        </button>
      </form>

      <div v-if="loadingUsers" class="mt-4 text-sm text-slate-500">
        Loading users...
      </div>

      <div v-else-if="users.length" class="mt-4 space-y-2">
        <label class="block text-sm font-medium text-slate-700">
          Select a user
        </label>

        <select
          v-model="selectedUserId"
          @change="handleUserSelection"
          class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm outline-none focus:border-[#0F9F8F]"
        >
          <option value="">Choose a user...</option>

          <option v-for="user in users" :key="user.id" :value="String(user.id)">
            {{ user.name }} — {{ user.email }}
          </option>
        </select>

        <p class="text-xs text-slate-500">
          Showing {{ users.length }} user(s) from the current search results.
        </p>
      </div>

      <p v-else class="mt-4 text-sm text-slate-500">
        No users found. Try another search.
      </p>
    </section>

    <!-- Selected user and role assignment -->
    <section
      v-if="selectedUser"
      class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm"
    >
      <div class="border-b border-slate-100 pb-4">
        <h2 class="text-lg font-semibold text-slate-800">
          2. Manage User Roles
        </h2>

        <div class="mt-3">
          <p class="font-semibold text-slate-800">
            {{ selectedUser.name }}
          </p>
          <p class="text-sm text-slate-500">
            {{ selectedUser.email }}
          </p>
          <p class="mt-1 text-xs text-slate-400">
            User ID: {{ selectedUser.id }}
          </p>
        </div>
      </div>

      <div v-if="loadingUser" class="py-6 text-sm text-slate-500">
        Loading assigned roles...
      </div>

      <div v-else class="mt-5">
        <div class="mb-4 flex items-center justify-between">
          <h3 class="font-semibold text-slate-800">Available Roles</h3>

          <span class="text-sm text-slate-500">
            {{ selectedRoleIds.length }} selected
          </span>
        </div>

        <div v-if="loadingRoles" class="text-sm text-slate-500">
          Loading roles...
        </div>

        <div v-else-if="roles.length" class="grid gap-3 sm:grid-cols-2">
          <label
            v-for="role in roles"
            :key="role.id"
            class="flex cursor-pointer items-start gap-3 rounded-lg border border-slate-200 p-4 transition hover:border-[#0F9F8F]"
          >
            <input
              v-model="selectedRoleIds"
              type="checkbox"
              :value="Number(role.id)"
              class="mt-1 h-4 w-4 accent-[#0F9F8F]"
            />

            <span class="min-w-0">
              <span class="block font-semibold text-slate-800">
                {{ role.name }}
              </span>

              <span class="mt-1 block text-xs text-slate-500">
                {{ role.slug }}
              </span>

              <span
                v-if="role.description"
                class="mt-1 block text-xs text-slate-500"
              >
                {{ role.description }}
              </span>
            </span>
          </label>
        </div>

        <p v-else class="text-sm text-slate-500">No roles are available.</p>

        <div class="mt-6 flex flex-wrap justify-end gap-3">
          <button
            type="button"
            @click="resetSelection"
            :disabled="saving || loadingUser"
            class="rounded-lg border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 disabled:opacity-50"
          >
            Reset
          </button>

          <button
            type="button"
            @click="saveRoles"
            :disabled="saving || loadingUser || loadingRoles"
            class="rounded-lg bg-[#163B72] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#102e5a] disabled:opacity-50"
          >
            {{ saving ? "Saving..." : "Save Role Changes" }}
          </button>
        </div>
      </div>
    </section>
  </div>
</template>

<script setup>
import { onMounted, ref } from "vue";
import adminUserService from "@/services/adminUserService";
import roleService from "@/services/roleService";
import userRoleService from "@/services/userRoleService";
import { useRouter } from "vue-router";
const router = useRouter();
const users = ref([]);
const roles = ref([]);

const search = ref("");
const selectedUserId = ref("");
const selectedUser = ref(null);

const selectedRoleIds = ref([]);
const initialRoleIds = ref([]);

const loadingUsers = ref(false);
const loadingRoles = ref(false);
const loadingUser = ref(false);
const saving = ref(false);

const error = ref("");
const success = ref("");

function getRows(response) {
  const root = response?.data;
  const payload = root?.data ?? root;

  if (Array.isArray(payload)) {
    return payload;
  }

  if (Array.isArray(payload?.data)) {
    return payload.data;
  }

  return [];
}

function getMessage(err, fallback) {
  return (
    err?.response?.data?.message ||
    err?.response?.data?.errors?.role_ids?.[0] ||
    fallback
  );
}

async function searchUsers() {
  loadingUsers.value = true;
  error.value = "";
  success.value = "";

  try {
    const response = await adminUserService.list({
      search: search.value.trim() || undefined,
      per_page: 50,
    });

    users.value = getRows(response);

    // Clear the selected user if they are not in the new results.
    if (
      selectedUserId.value &&
      !users.value.some(
        (user) => Number(user.id) === Number(selectedUserId.value),
      )
    ) {
      clearSelectedUser();
    }
  } catch (err) {
    users.value = [];
    error.value = getMessage(err, "Unable to retrieve users.");
  } finally {
    loadingUsers.value = false;
  }
}

async function loadRoles() {
  loadingRoles.value = true;

  try {
    const response = await roleService.list({
      per_page: 100,
    });

    roles.value = getRows(response);
  } catch (err) {
    error.value = getMessage(err, "Unable to retrieve roles.");
  } finally {
    loadingRoles.value = false;
  }
}

function clearSelectedUser() {
  selectedUserId.value = "";
  selectedUser.value = null;
  selectedRoleIds.value = [];
  initialRoleIds.value = [];
}

async function handleUserSelection() {
  error.value = "";
  success.value = "";

  const user = users.value.find(
    (item) => Number(item.id) === Number(selectedUserId.value),
  );

  if (!user) {
    clearSelectedUser();
    return;
  }

  selectedUser.value = user;
  selectedRoleIds.value = [];
  initialRoleIds.value = [];

  await loadUserRoles();
}

async function loadUserRoles() {
  if (!selectedUserId.value) return;

  loadingUser.value = true;
  error.value = "";

  try {
    const response = await userRoleService.list(Number(selectedUserId.value));

    const data = response.data?.data ?? response.data;

    // UserRoleController returns { user: {...}, roles: [...] }.
    if (data?.user) {
      selectedUser.value = {
        ...selectedUser.value,
        ...data.user,
      };
    }

    const assignedRoles = Array.isArray(data?.roles) ? data.roles : [];

    const ids = assignedRoles
      .map((role) => Number(role.id))
      .filter((id) => Number.isInteger(id) && id > 0);

    initialRoleIds.value = [...ids];
    selectedRoleIds.value = [...ids];
  } catch (err) {
    error.value = getMessage(err, "Unable to load this user's assigned roles.");
  } finally {
    loadingUser.value = false;
  }
}

function resetSelection() {
  selectedRoleIds.value = [...initialRoleIds.value];
  error.value = "";
  success.value = "";
}

async function saveRoles() {
  if (!selectedUserId.value || !selectedUser.value) return;

  saving.value = true;
  error.value = "";
  success.value = "";

  const userId = Number(selectedUserId.value);

  const original = new Set(initialRoleIds.value);
  const selected = new Set(selectedRoleIds.value.map(Number));

  const rolesToAdd = [...selected].filter((id) => !original.has(id));
  const rolesToRemove = [...original].filter((id) => !selected.has(id));

  try {
    // Backend requires role_ids to contain at least one item.
    // Therefore, only call assign when there are new roles.
    if (rolesToAdd.length > 0) {
      await userRoleService.assign(userId, rolesToAdd);
    }

    // Remove roles that were unchecked.
    for (const roleId of rolesToRemove) {
      await userRoleService.remove(userId, roleId);
    }

    // Refresh the actual roles from the backend.
    await loadUserRoles();

    if (!error.value) {
      success.value = "User roles updated successfully.";
    }
  } catch (err) {
    const saveError = getMessage(
      err,
      "Unable to save all role changes. Please reload the user's roles and check again.",
    );

    await loadUserRoles();
    error.value = saveError;
  } finally {
    saving.value = false;
  }
}

onMounted(async () => {
  await Promise.all([loadRoles(), searchUsers()]);
});
</script>
