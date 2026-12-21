<template>
  <div class="min-h-screen bg-[#F3F6FA] p-4 md:p-8">
    <div class="mx-auto max-w-6xl space-y-6">
      <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
          <button
            class="mb-3 text-sm font-medium text-[#163B72] hover:underline"
            @click="router.push({ name: 'adminrolespermissions' })"
          >
            ← Back to Role Management
          </button>

          <h1 class="text-2xl font-bold text-slate-800">Role Details</h1>
          <p class="mt-1 text-sm text-slate-500">
            View role information and its assigned permissions.
          </p>
        </div>

        <button
          v-if="role"
          class="rounded-lg bg-[#163B72] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#102e5a]"
          @click="openPermissions"
        >
          Manage Permissions
        </button>
      </div>

      <div v-if="loading" class="rounded-xl bg-white p-8 text-center">
        Loading role details...
      </div>

      <div v-else-if="error" class="rounded-xl bg-white p-6 text-red-600">
        {{ error }}
      </div>

      <template v-else-if="role">
        <section
          class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm"
        >
          <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
              <h2 class="text-xl font-bold text-slate-800">
                {{ role.name }}
              </h2>
              <p class="mt-1 text-sm text-slate-500">
                {{ role.slug }}
              </p>
              <p class="mt-4 text-sm text-slate-600">
                {{ role.description || "No description provided." }}
              </p>
            </div>

            <span
              class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-[#163B72]"
            >
              {{ role.users_count ?? 0 }} assigned users
            </span>
          </div>

          <div class="mt-6 grid gap-4 sm:grid-cols-2">
            <div class="rounded-lg bg-[#F3F6FA] p-4">
              <p class="text-sm text-slate-500">Assigned Users</p>
              <p class="mt-1 text-2xl font-bold text-slate-800">
                {{ role.users_count ?? 0 }}
              </p>
            </div>

            <div class="rounded-lg bg-[#F3F6FA] p-4">
              <p class="text-sm text-slate-500">Permissions</p>
              <p class="mt-1 text-2xl font-bold text-slate-800">
                {{ permissions.length }}
              </p>
            </div>
          </div>
        </section>

        <section
          class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm"
        >
          <div class="mb-5 flex items-center justify-between">
            <h2 class="text-lg font-bold text-slate-800">
              Assigned Permissions
            </h2>
            <span class="text-sm text-slate-500">
              {{ permissions.length }} permissions
            </span>
          </div>

          <div
            v-if="permissions.length"
            class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3"
          >
            <div
              v-for="permission in permissions"
              :key="permission.id"
              class="rounded-lg border border-slate-200 p-4"
            >
              <p class="font-semibold text-slate-800">
                {{ permission.name }}
              </p>
              <p class="mt-1 text-xs text-slate-500">
                {{ permission.slug }}
              </p>
              <p
                v-if="permission.description"
                class="mt-2 text-sm text-slate-600"
              >
                {{ permission.description }}
              </p>
            </div>
          </div>

          <p v-else class="py-8 text-center text-sm text-slate-500">
            This role does not have any permissions yet.
          </p>
        </section>
      </template>
    </div>
  </div>
</template>

<script setup>
import { onMounted, ref } from "vue";
import { useRoute, useRouter } from "vue-router";
import roleService from "@/services/roleService";
import { getApiData, getApiList, getErrorMessage } from "@/utils/aclHelpers";

const route = useRoute();
const router = useRouter();

const role = ref(null);
const permissions = ref([]);
const loading = ref(true);
const error = ref("");

async function loadRole() {
  loading.value = true;
  error.value = "";

  try {
    const [roleResponse, permissionsResponse] = await Promise.all([
      roleService.get(route.params.roleId),
      roleService.listPermissions(route.params.roleId),
    ]);

    const roleData = getApiData(roleResponse);
    const permissionData = getApiData(permissionsResponse);

    role.value = roleData?.role ?? roleData;

    // The role-permissions endpoint may return a paginator.
    permissions.value = getApiList(permissionsResponse);

    // Fallback if the role details endpoint already includes permissions.
    if (
      permissions.value.length === 0 &&
      Array.isArray(role.value?.permissions)
    ) {
      permissions.value = role.value.permissions;
    }

    // Some controllers return { data: { role, permissions } }.
    if (
      permissions.value.length === 0 &&
      Array.isArray(permissionData?.permissions)
    ) {
      permissions.value = permissionData.permissions;
    }
  } catch (err) {
    error.value = getErrorMessage(err, "Unable to load role details.");
  } finally {
    loading.value = false;
  }
}

function openPermissions() {
  router.push({
    name: "admin-manage-role-permissions",
    params: { roleId: route.params.roleId },
  });
}

onMounted(loadRole);
</script>
