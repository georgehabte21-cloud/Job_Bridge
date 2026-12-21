<template>
  <div class="min-h-screen bg-[#F3F6FA] p-4 md:p-8">
    <div class="mx-auto max-w-6xl space-y-6">
      <div>
        <button
          class="mb-3 text-sm font-medium text-[#163B72] hover:underline"
          @click="goBack"
        >
          ← Back to Role Details
        </button>

        <h1 class="text-2xl font-bold text-slate-800">
          Manage Role Permissions
        </h1>
        <p class="mt-1 text-sm text-slate-500">
          Select the permissions this role should have.
        </p>
      </div>

      <div v-if="loading" class="rounded-xl bg-white p-8 text-center">
        Loading permissions...
      </div>

      <div v-else class="space-y-5">
        <div class="rounded-xl border border-slate-200 bg-white p-5">
          <p class="text-sm text-slate-500">Selected Role</p>
          <h2 class="mt-1 text-lg font-bold text-slate-800">
            {{ role?.name || "Role" }}
          </h2>
          <p class="text-sm text-slate-500">
            {{ role?.slug }}
          </p>
        </div>

        <div
          v-if="error"
          class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700"
        >
          {{ error }}
        </div>

        <div
          v-if="success"
          class="rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-700"
        >
          {{ success }}
        </div>

        <section class="rounded-xl border border-slate-200 bg-white p-5">
          <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
            <div>
              <h2 class="font-bold text-slate-800">Available Permissions</h2>
              <p class="mt-1 text-sm text-slate-500">
                {{ selectedIds.length }} selected out of
                {{ permissions.length }}
              </p>
            </div>

            <button
              type="button"
              class="text-sm font-semibold text-[#163B72] hover:underline"
              @click="toggleAll"
            >
              {{ allSelected ? "Clear selection" : "Select all loaded" }}
            </button>
          </div>

          <div v-if="permissions.length" class="grid gap-3 md:grid-cols-2">
            <label
              v-for="permission in permissions"
              :key="permission.id"
              class="flex cursor-pointer items-start gap-3 rounded-lg border border-slate-200 p-4 hover:border-[#0F9F8F]"
            >
              <input
                v-model="selectedIds"
                type="checkbox"
                :value="Number(permission.id)"
                class="mt-1 h-4 w-4 accent-[#0F9F8F]"
              />

              <span>
                <span class="block font-semibold text-slate-800">
                  {{ permission.name }}
                </span>

                <span class="mt-1 block text-xs text-slate-500">
                  {{ permission.slug }}
                </span>

                <span
                  v-if="permission.description"
                  class="mt-2 block text-sm text-slate-600"
                >
                  {{ permission.description }}
                </span>
              </span>
            </label>
          </div>

          <p v-else class="py-8 text-center text-sm text-slate-500">
            No permissions were found.
          </p>

          <div class="mt-6 flex flex-wrap justify-end gap-3">
            <button
              type="button"
              class="rounded-lg border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-700"
              @click="goBack"
            >
              Cancel
            </button>

            <button
              type="button"
              :disabled="saving || loading"
              class="rounded-lg bg-[#163B72] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#102e5a] disabled:opacity-50"
              @click="savePermissions"
            >
              {{ saving ? "Saving..." : "Save Permissions" }}
            </button>
          </div>
        </section>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, onMounted, ref } from "vue";
import { useRoute, useRouter } from "vue-router";
import roleService from "@/services/roleService";
import permissionService from "@/services/permissionService";
import { getApiData, getApiList, getErrorMessage } from "@/utils/aclHelpers";

const route = useRoute();
const router = useRouter();

const role = ref(null);
const permissions = ref([]);
const selectedIds = ref([]);

const loading = ref(true);
const saving = ref(false);

const error = ref("");
const success = ref("");

const allSelected = computed(
  () =>
    permissions.value.length > 0 &&
    permissions.value.every((permission) =>
      selectedIds.value.includes(Number(permission.id)),
    ),
);

// Load role, available permissions, and assigned permissions.
async function loadData() {
  loading.value = true;
  error.value = "";

  try {
    const roleId = Number(route.params.roleId);

    const [roleResponse, assignedResponse, availableResponse] =
      await Promise.all([
        roleService.get(roleId),
        roleService.listPermissions(roleId),
        permissionService.list({ per_page: 100 }),
      ]);

    // Load selected role details.
    const roleData = getApiData(roleResponse);
    role.value = roleData?.role ?? roleData;

    // Load all available permissions.
    permissions.value = getApiList(availableResponse);

    // Extract permissions already assigned to this role.
    const assignedData = getApiData(assignedResponse);

    let assigned = [];

    if (Array.isArray(assignedData)) {
      assigned = assignedData;
    } else if (Array.isArray(assignedData?.permissions)) {
      assigned = assignedData.permissions;
    } else if (Array.isArray(assignedData?.permissions?.data)) {
      assigned = assignedData.permissions.data;
    } else if (Array.isArray(assignedData?.data)) {
      assigned = assignedData.data;
    }

    selectedIds.value = assigned
      .map((permission) => Number(permission.id))
      .filter((id) => Number.isInteger(id) && id > 0);
  } catch (err) {
    error.value = getErrorMessage(err, "Unable to load role permissions.");
  } finally {
    loading.value = false;
  }
}

// Select or clear all available permissions.
function toggleAll() {
  if (allSelected.value) {
    selectedIds.value = [];
  } else {
    selectedIds.value = permissions.value.map((permission) =>
      Number(permission.id),
    );
  }
}

// Save selected permissions.
async function savePermissions() {
  saving.value = true;
  error.value = "";
  success.value = "";

  try {
    const roleId = Number(route.params.roleId);

    await roleService.assignPermissions(roleId, selectedIds.value);

    await loadData();

    if (!error.value) {
      success.value = "Role permissions saved successfully.";
    }
  } catch (err) {
    error.value = getErrorMessage(err, "Unable to save role permissions.");
  } finally {
    saving.value = false;
  }
}

function goBack() {
  router.push({
    name: "admin-role-details",
    params: {
      roleId: route.params.roleId,
    },
  });
}

onMounted(loadData);
</script>
