<script setup>
import { computed, onMounted, ref } from "vue";
import roleService from "@/services/roleService";
import permissionService from "@/services/permissionService";

const loading = ref(true);
const error = ref("");

const roles = ref([]);
const totalRoles = ref(null);
const totalPermissions = ref(null);

// Read Laravel paginator responses and normal array responses.
function extractResult(response) {
  const body = response?.data ?? response;

  // Standard Laravel paginator:
  // { data: [...], total: 5 }
  if (Array.isArray(body?.data)) {
    return {
      rows: body.data,
      total: Number(body.total ?? body.meta?.total ?? body.data.length),
    };
  }

  // Wrapped paginator:
  // { data: { data: [...], total: 5 } }
  if (Array.isArray(body?.data?.data)) {
    return {
      rows: body.data.data,
      total: Number(
        body.data.total ?? body.data.meta?.total ?? body.data.data.length,
      ),
    };
  }

  // Simple array response
  if (Array.isArray(body)) {
    return {
      rows: body,
      total: body.length,
    };
  }

  return {
    rows: [],
    total: Number(body?.total ?? body?.meta?.total ?? 0),
  };
}

// Total user-role relationships across the returned roles.
const assignedUsers = computed(() => {
  return roles.value.reduce(
    (total, role) => total + Number(role.users_count ?? 0),
    0,
  );
});

// Total role-permission relationships across the returned roles.
const assignments = computed(() => {
  return roles.value.reduce(
    (total, role) => total + Number(role.permissions_count ?? 0),
    0,
  );
});

async function loadStatistics() {
  loading.value = true;
  error.value = "";

  try {
    const results = await Promise.allSettled([
      roleService.list(),
      permissionService.list(),
    ]);

    const rolesResult = results[0];
    const permissionsResult = results[1];

    if (rolesResult.status === "fulfilled") {
      const result = extractResult(rolesResult.value);

      roles.value = result.rows;
      totalRoles.value = result.total;
    } else {
      roles.value = [];
      totalRoles.value = null;
    }

    if (permissionsResult.status === "fulfilled") {
      const result = extractResult(permissionsResult.value);
      totalPermissions.value = result.total;
    } else {
      totalPermissions.value = null;
    }

    if (
      rolesResult.status === "rejected" ||
      permissionsResult.status === "rejected"
    ) {
      error.value =
        "Some statistics could not be loaded. Check your API permissions and connection.";
    }
  } catch (err) {
    console.error("Failed to load RBAC statistics:", err);
    error.value = "Unable to load RBAC statistics.";
  } finally {
    loading.value = false;
  }
}

onMounted(loadStatistics);
</script>

<template>
  <div class="space-y-3">
    <div
      v-if="error"
      class="flex items-center justify-between gap-3 rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-700"
    >
      <span>{{ error }}</span>

      <button
        type="button"
        @click="loadStatistics"
        class="font-semibold underline"
      >
        Retry
      </button>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
      <!-- Total Roles -->
      <div
        class="bg-white border border-slate-200 rounded-xl p-4 shadow-sm flex items-center justify-between"
      >
        <div>
          <span
            class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider"
          >
            Total Roles
          </span>

          <span
            class="block text-2xl font-black text-slate-900 tracking-tight mt-0.5"
          >
            {{ loading ? "..." : (totalRoles ?? "—") }}
          </span>

          <p class="text-[10px] text-slate-400 mt-1 font-medium">
            Roles configured in the system
          </p>
        </div>

        <div
          class="p-2.5 bg-slate-50 rounded-xl text-slate-400 border border-slate-100"
        >
          <svg
            xmlns="http://www.w3.org/2000/svg"
            class="h-5 w-5"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"
            />
          </svg>
        </div>
      </div>

      <!-- Total Permissions -->
      <div
        class="bg-white border border-slate-200 rounded-xl p-4 shadow-sm flex items-center justify-between"
      >
        <div>
          <span
            class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider"
          >
            Total Permissions
          </span>

          <span
            class="block text-2xl font-black text-slate-900 tracking-tight mt-0.5"
          >
            {{ loading ? "..." : (totalPermissions ?? "—") }}
          </span>

          <p class="text-[10px] text-slate-400 mt-1 font-medium">
            Permissions registered in the system
          </p>
        </div>

        <div
          class="p-2.5 bg-slate-50 rounded-xl text-slate-400 border border-slate-100"
        >
          <svg
            xmlns="http://www.w3.org/2000/svg"
            class="h-5 w-5"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"
            />
          </svg>
        </div>
      </div>

      <!-- Assigned Users -->
      <div
        class="bg-white border border-slate-200 rounded-xl p-4 shadow-sm flex items-center justify-between"
      >
        <div>
          <span
            class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider"
          >
            Assigned Users
          </span>

          <span
            class="block text-2xl font-black text-slate-900 tracking-tight mt-0.5"
          >
            {{ loading ? "..." : totalRoles === null ? "—" : assignedUsers }}
          </span>

          <p class="text-[10px] text-slate-400 mt-1 font-medium">
            Total user-role assignments
          </p>
        </div>

        <div
          class="p-2.5 bg-slate-50 rounded-xl text-slate-400 border border-slate-100"
        >
          <svg
            xmlns="http://www.w3.org/2000/svg"
            class="h-5 w-5"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"
            />
          </svg>
        </div>
      </div>

      <!-- Permission Assignments -->
      <div
        class="bg-white border border-slate-200 rounded-xl p-4 shadow-sm flex items-center justify-between"
      >
        <div>
          <span
            class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider"
          >
            Assignments
          </span>

          <span
            class="block text-2xl font-black text-slate-900 tracking-tight mt-0.5"
          >
            {{ loading ? "..." : totalRoles === null ? "—" : assignments }}
          </span>

          <p class="text-[10px] text-slate-400 mt-1 font-medium">
            Total role-permission assignments
          </p>
        </div>

        <div
          class="p-2.5 bg-slate-50 rounded-xl text-slate-400 border border-slate-100"
        >
          <svg
            xmlns="http://www.w3.org/2000/svg"
            class="h-5 w-5"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"
            />
          </svg>
        </div>
      </div>
    </div>
  </div>
</template>
