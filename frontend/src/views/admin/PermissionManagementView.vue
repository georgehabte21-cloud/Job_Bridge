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

          <h1 class="text-2xl font-bold text-slate-800">
            Permission Management
          </h1>
          <p class="mt-1 text-sm text-slate-500">
            Manage the permissions available in your platform.
          </p>
        </div>

        <button
          class="rounded-lg bg-[#163B72] px-5 py-2.5 text-sm font-semibold text-white"
          @click="openCreate"
        >
          + Add Permission
        </button>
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

      <section
        class="overflow-hidden rounded-xl border border-slate-200 bg-white"
      >
        <div class="border-b border-slate-200 p-5">
          <input
            v-model="search"
            type="search"
            placeholder="Search permissions by name or slug..."
            class="w-full rounded-lg border border-slate-300 px-4 py-2.5 outline-none focus:border-[#0F9F8F]"
          />
        </div>

        <div v-if="loading" class="p-8 text-center text-slate-500">
          Loading permissions...
        </div>

        <div v-else-if="filteredPermissions.length" class="overflow-x-auto">
          <table class="w-full min-w-[650px] text-left text-sm">
            <thead class="bg-[#F3F6FA] text-slate-600">
              <tr>
                <th class="px-5 py-4 font-semibold">Permission</th>
                <th class="px-5 py-4 font-semibold">Slug</th>
                <th class="px-5 py-4 font-semibold">Assigned Roles</th>
                <th class="px-5 py-4 text-right font-semibold">Actions</th>
              </tr>
            </thead>

            <tbody>
              <tr
                v-for="permission in filteredPermissions"
                :key="permission.id"
                class="border-t border-slate-100"
              >
                <td class="px-5 py-4">
                  <p class="font-semibold text-slate-800">
                    {{ permission.name }}
                  </p>
                  <p class="mt-1 text-xs text-slate-500">
                    {{ permission.description || "No description" }}
                  </p>
                </td>

                <td class="px-5 py-4 text-slate-600">
                  {{ permission.slug }}
                </td>

                <td class="px-5 py-4 text-slate-600">
                  {{ permission.roles_count ?? 0 }}
                </td>

                <td class="px-5 py-4">
                  <div class="flex justify-end gap-3">
                    <button
                      class="font-semibold text-[#163B72] hover:underline"
                      @click="openEdit(permission)"
                    >
                      Edit
                    </button>

                    <button
                      class="font-semibold text-red-600 hover:underline"
                      @click="deletePermission(permission)"
                    >
                      Delete
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <p v-else class="p-8 text-center text-sm text-slate-500">
          No permissions found.
        </p>
      </section>

      <!-- Create/Edit Modal -->
      <div
        v-if="showModal"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4"
        @click.self="closeModal"
      >
        <div class="w-full max-w-lg rounded-xl bg-white p-6 shadow-xl">
          <div class="mb-5 flex items-center justify-between">
            <h2 class="text-xl font-bold text-slate-800">
              {{ editingPermission ? "Edit Permission" : "Create Permission" }}
            </h2>

            <button
              class="text-2xl text-slate-400 hover:text-slate-700"
              @click="closeModal"
            >
              ×
            </button>
          </div>

          <form class="space-y-4" @submit.prevent="savePermission">
            <div>
              <label class="mb-1 block text-sm font-semibold text-slate-700">
                Permission Name
              </label>
              <input
                v-model="form.name"
                required
                maxlength="100"
                placeholder="View dashboard"
                class="w-full rounded-lg border border-slate-300 px-4 py-2.5 outline-none focus:border-[#0F9F8F]"
              />
            </div>

            <div>
              <label class="mb-1 block text-sm font-semibold text-slate-700">
                Permission Slug
              </label>
              <input
                v-model="form.slug"
                required
                maxlength="100"
                placeholder="dashboard.view"
                class="w-full rounded-lg border border-slate-300 px-4 py-2.5 outline-none focus:border-[#0F9F8F]"
              />
              <p class="mt-1 text-xs text-slate-500">
                Use a unique slug, for example: jobs-moderate or dashboard.view.
              </p>
            </div>

            <div>
              <label class="mb-1 block text-sm font-semibold text-slate-700">
                Description
              </label>
              <textarea
                v-model="form.description"
                rows="3"
                placeholder="Describe what this permission allows..."
                class="w-full rounded-lg border border-slate-300 px-4 py-2.5 outline-none focus:border-[#0F9F8F]"
              />
            </div>

            <div v-if="formError" class="text-sm text-red-600">
              {{ formError }}
            </div>

            <div class="flex justify-end gap-3 pt-2">
              <button
                type="button"
                class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700"
                @click="closeModal"
              >
                Cancel
              </button>

              <button
                type="submit"
                :disabled="saving"
                class="rounded-lg bg-[#163B72] px-5 py-2.5 text-sm font-semibold text-white disabled:opacity-50"
              >
                {{ saving ? "Saving..." : "Save Permission" }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, onMounted, reactive, ref } from "vue";
import { useRouter } from "vue-router";
import permissionService from "@/services/permissionService";
import { getApiList, getErrorMessage } from "@/utils/aclHelpers";

const router = useRouter();

const permissions = ref([]);
const search = ref("");
const loading = ref(false);
const saving = ref(false);
const showModal = ref(false);
const editingPermission = ref(null);
const error = ref("");
const success = ref("");
const formError = ref("");

const emptyForm = () => ({
  name: "",
  slug: "",
  description: "",
});

const form = reactive(emptyForm());

const filteredPermissions = computed(() => {
  const query = search.value.trim().toLowerCase();

  if (!query) return permissions.value;

  return permissions.value.filter((permission) =>
    [permission.name, permission.slug, permission.description]
      .filter(Boolean)
      .some((value) => value.toLowerCase().includes(query)),
  );
});

async function loadPermissions() {
  loading.value = true;
  error.value = "";

  try {
    const response = await permissionService.list({ per_page: 100 });
    permissions.value = getApiList(response);
  } catch (err) {
    error.value = getErrorMessage(err, "Unable to load permissions.");
  } finally {
    loading.value = false;
  }
}

function openCreate() {
  editingPermission.value = null;
  Object.assign(form, emptyForm());
  formError.value = "";
  showModal.value = true;
}

function openEdit(permission) {
  editingPermission.value = permission;
  Object.assign(form, {
    name: permission.name || "",
    slug: permission.slug || "",
    description: permission.description || "",
  });
  formError.value = "";
  showModal.value = true;
}

function closeModal() {
  showModal.value = false;
  editingPermission.value = null;
  Object.assign(form, emptyForm());
}

async function savePermission() {
  saving.value = true;
  formError.value = "";
  error.value = "";
  success.value = "";

  const payload = {
    name: form.name.trim(),
    slug: form.slug.trim(),
    description: form.description.trim() || null,
  };

  try {
    if (editingPermission.value) {
      await permissionService.update(editingPermission.value.id, payload);
      success.value = "Permission updated successfully.";
    } else {
      await permissionService.create(payload);
      success.value = "Permission created successfully.";
    }

    closeModal();
    await loadPermissions();
  } catch (err) {
    formError.value = getErrorMessage(err, "Unable to save permission.");
  } finally {
    saving.value = false;
  }
}

async function deletePermission(permission) {
  const confirmed = window.confirm(
    `Are you sure you want to delete "${permission.name}"?`,
  );

  if (!confirmed) return;

  error.value = "";
  success.value = "";

  try {
    await permissionService.delete(permission.id);
    success.value = "Permission deleted successfully.";
    await loadPermissions();
  } catch (err) {
    error.value = getErrorMessage(err, "Unable to delete permission.");
  }
}

onMounted(loadPermissions);
</script>
