<template>
  <div
    class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 space-y-5 relative"
  >
    <!-- Empty selection -->
    <div v-if="!role" class="py-12 text-center">
      <div
        class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-xl bg-slate-100 text-slate-400"
      >
        <svg
          class="h-6 w-6"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M12 15v2m0-6h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
          />
        </svg>
      </div>

      <h3 class="font-bold text-slate-800">No Role Selected</h3>
      <p class="mt-2 text-xs text-slate-500">
        Select a role from the registry to inspect its permissions.
      </p>
    </div>

    <template v-else>
      <!-- Header -->
      <div
        class="flex items-start justify-between border-b border-slate-100 pb-4"
      >
        <div>
          <span
            class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded bg-blue-50 text-blue-700 text-[10px] font-black uppercase tracking-wide"
          >
            <span
              class="h-1.5 w-1.5 bg-blue-600 rounded-full animate-pulse"
            ></span>
            Inspection Mode
          </span>

          <h3 class="font-extrabold text-slate-900 text-lg mt-1">
            Selected Role: {{ role.name }}
          </h3>

          <p class="text-[11px] text-slate-400 font-mono mt-0.5">
            Database-managed RBAC | slug: {{ role.slug }}
          </p>
        </div>

        <button
          type="button"
          aria-label="Clear selected role"
          title="Clear selection"
          class="text-slate-400 hover:text-slate-600 p-1 rounded-md hover:bg-slate-50 transition"
          @click="emit('close')"
        >
          <svg
            xmlns="http://www.w3.org/2000/svg"
            class="h-4 w-4"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M6 18L18 6M6 6l12 12"
            />
          </svg>
        </button>
      </div>

      <!-- Mini statistics -->
      <div class="grid grid-cols-2 gap-3">
        <div
          class="bg-slate-50 border border-slate-100 p-3 rounded-xl flex items-center gap-3"
        >
          <div class="p-2 bg-white rounded-lg text-slate-400 shadow-sm">
            <svg
              class="h-4 w-4"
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

          <div>
            <span
              class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider"
            >
              Members
            </span>
            <span class="block font-black text-slate-900 text-xs mt-0.5">
              {{ role.users_count ?? 0 }} Assigned Users
            </span>
          </div>
        </div>

        <div
          class="bg-slate-50 border border-slate-100 p-3 rounded-xl flex items-center gap-3"
        >
          <div class="p-2 bg-white rounded-lg text-slate-400 shadow-sm">
            <svg
              class="h-4 w-4"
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

          <div>
            <span
              class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider"
            >
              Privileges
            </span>
            <span class="block font-black text-blue-700 text-xs mt-0.5">
              {{ permissions.length }} Granted Perms
            </span>
          </div>
        </div>
      </div>

      <!-- Actions -->
      <div class="flex items-center gap-2 border-b border-slate-100 pb-4">
        <button
          type="button"
          class="flex-1 py-1.5 bg-blue-900 hover:bg-blue-800 text-white text-xs font-bold rounded-lg shadow-sm transition flex items-center justify-center gap-1"
          @click="emit('manage-permissions', role)"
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
              d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"
            />
          </svg>
          Manage Permissions Matrix
        </button>

        <button
          type="button"
          :disabled="isProtected"
          class="px-3 py-1.5 border border-slate-200 text-slate-700 hover:bg-slate-50 text-xs font-bold rounded-lg transition flex items-center gap-1 disabled:opacity-40 disabled:cursor-not-allowed"
          @click="emit('edit', role)"
        >
          <svg
            class="h-3.5 w-3.5 text-slate-400"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"
            />
          </svg>
          Edit Role
        </button>
      </div>

      <!-- Permission groups -->
      <div class="space-y-4">
        <div
          class="flex items-center justify-between text-xs text-slate-400 font-bold uppercase tracking-wider"
        >
          <span>Categorized Permission Scope</span>
          <span class="font-mono text-[11px] text-blue-600">
            {{ permissions.length }} Granted
          </span>
        </div>

        <div
          v-if="permissionsLoading"
          class="py-8 text-center text-xs text-slate-500"
        >
          Loading assigned permissions...
        </div>

        <div v-else-if="permissionGroups.length" class="space-y-3">
          <div
            v-for="group in permissionGroups"
            :key="group.key"
            class="border border-slate-200 rounded-xl p-3 bg-slate-50/50 space-y-2"
          >
            <div
              class="flex items-center justify-between text-xs font-bold text-slate-800"
            >
              <div class="flex items-center gap-1.5">
                <svg
                  class="h-4 w-4 text-slate-400"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke="currentColor"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M4 6h16M4 10h16M4 14h16M4 18h16"
                  />
                </svg>

                <span>{{ group.label }}</span>
              </div>

              <span class="text-[10px] text-slate-400 font-medium">
                {{ group.permissions.length }} Granted
              </span>
            </div>

            <div class="pl-5 space-y-2 text-[11px] font-medium">
              <div
                v-for="permission in group.permissions"
                :key="permission.id"
                class="flex items-center gap-1.5 text-emerald-700"
              >
                <svg
                  class="h-3.5 w-3.5 shrink-0"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke="currentColor"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M5 13l4 4L19 7"
                  />
                </svg>

                <span>{{ permission.name }}</span>

                <span
                  class="text-slate-400 text-[9px] font-mono ml-auto text-right"
                >
                  {{ permission.slug }}
                </span>
              </div>
            </div>
          </div>
        </div>

        <p v-else class="py-6 text-center text-xs text-slate-500">
          This role has no assigned permissions.
        </p>
      </div>

      <!-- Security note -->
      <div
        class="bg-blue-50 border border-blue-100 rounded-xl p-3 flex gap-2.5 text-[11px] text-blue-800 leading-relaxed font-medium"
      >
        <svg
          xmlns="http://www.w3.org/2000/svg"
          class="h-4 w-4 shrink-0 text-blue-500 mt-0.5"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M12 15v2m0-6h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
          />
        </svg>

        <span>
          Protected roles and core system permissions are safeguarded by the
          backend. Roles with active user assignments may also be protected
          against deletion.
        </span>
      </div>
    </template>
  </div>
</template>

<script setup>
import { computed } from "vue";

const props = defineProps({
  role: {
    type: Object,
    default: null,
  },
  permissions: {
    type: Array,
    default: () => [],
  },
  permissionsLoading: {
    type: Boolean,
    default: false,
  },
});

const emit = defineEmits(["close", "manage-permissions", "edit"]);

const isProtected = computed(() => props.role?.slug === "system-admin");

const permissionGroups = computed(() => {
  const groups = new Map();

  for (const permission of props.permissions) {
    const slug = permission.slug || "";
    const firstPart = slug.includes(".")
      ? slug.split(".")[0]
      : slug.includes("-")
        ? slug.split("-")[0]
        : "general";

    const key = firstPart.toLowerCase();

    if (!groups.has(key)) {
      groups.set(key, {
        key,
        label: key
          .split(/[-_]/)
          .map((word) => word.charAt(0).toUpperCase() + word.slice(1))
          .join(" "),
        permissions: [],
      });
    }

    groups.get(key).permissions.push(permission);
  }

  return [...groups.values()].sort((a, b) => a.label.localeCompare(b.label));
});
</script>
