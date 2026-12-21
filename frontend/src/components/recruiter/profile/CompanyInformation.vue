<template>
  <div
    class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-6"
  >
    <div
      class="flex items-center justify-between border-b border-slate-100 pb-4"
    >
      <div class="flex gap-3">
        <div class="p-2 bg-slate-50 border border-slate-100 rounded-lg">
          <Building2 class="h-5 w-5 text-slate-500" />
        </div>

        <div>
          <h3 class="font-bold text-slate-900 text-base">
            Company Information
          </h3>
          <p class="text-xs text-slate-500">
            Manage your organization's public profile.
          </p>
        </div>
      </div>

      <span
        class="text-xs font-semibold px-2.5 py-1 rounded-full capitalize"
        :class="statusClass"
      >
        {{ form.approval_status || "Unknown" }}
      </span>
    </div>

    <div
      v-if="!companyId"
      class="bg-amber-50 border border-amber-200 rounded-lg p-3 text-sm text-amber-800"
    >
      No company profile is currently associated with your account.
    </div>

    <template v-else>
      <div
        class="bg-slate-50 rounded-xl border border-slate-100 p-4 flex flex-col sm:flex-row items-center justify-between gap-4"
      >
        <div
          class="flex items-center gap-3 flex-col sm:flex-row text-center sm:text-left"
        >
          <img
            v-if="form.logo_url"
            :src="form.logo_url"
            alt="Company logo"
            class="h-12 w-12 rounded-lg object-cover border border-slate-200"
          />

          <div
            v-else
            class="h-12 w-12 bg-blue-950 text-white rounded-lg flex items-center justify-center font-bold text-sm"
          >
            {{ companyInitials }}
          </div>

          <div>
            <h4 class="font-bold text-slate-900 text-base">
              {{ form.name || "Company name not provided" }}
            </h4>
            <p class="text-xs text-slate-400">Company profile</p>
          </div>
        </div>

        <label
          class="text-xs font-semibold text-blue-700 px-3 py-2 bg-white border border-slate-200 rounded-lg shadow-sm hover:bg-slate-50 cursor-pointer flex items-center gap-2"
        >
          <Upload class="h-4 w-4" />
          {{ uploading ? "Uploading..." : "Update Brand Logo" }}

          <input
            type="file"
            accept=".jpg,.jpeg,.png,.webp"
            class="hidden"
            :disabled="uploading"
            @change="handleLogoUpload"
          />
        </label>
      </div>

      <form
        class="grid grid-cols-1 sm:grid-cols-2 gap-4"
        @submit.prevent="saveCompany"
      >
        <div class="sm:col-span-2">
          <label class="block text-xs font-semibold text-slate-500 mb-1">
            Company Name
          </label>

          <input
            v-model="form.name"
            type="text"
            maxlength="150"
            required
            class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
          />
        </div>

        <div>
          <label class="block text-xs font-semibold text-slate-500 mb-1">
            Industry
          </label>

          <input
            v-model="form.industry"
            type="text"
            maxlength="150"
            placeholder="Enter industry"
            class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
          />
        </div>

        <div>
          <label class="block text-xs font-semibold text-slate-500 mb-1">
            Website
          </label>

          <input
            v-model="form.website"
            type="url"
            maxlength="255"
            placeholder="https://example.com"
            class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
          />
        </div>

        <div class="sm:col-span-2">
          <label class="block text-xs font-semibold text-slate-500 mb-1">
            Headquarters Location
          </label>

          <input
            v-model="form.location"
            type="text"
            maxlength="255"
            placeholder="Enter company location"
            class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
          />
        </div>

        <div class="sm:col-span-2">
          <label class="block text-xs font-semibold text-slate-500 mb-1">
            Company Description
          </label>

          <textarea
            v-model="form.description"
            rows="4"
            maxlength="5000"
            placeholder="Describe your company..."
            class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm bg-slate-50 resize-y focus:outline-none focus:ring-2 focus:ring-blue-500/20"
          ></textarea>
        </div>

        <div class="sm:col-span-2 border-t border-slate-100 pt-4">
          <div
            class="bg-blue-50 border border-blue-100 rounded-lg p-3 flex gap-2 text-xs text-blue-800"
          >
            <Info class="h-4 w-4 shrink-0" />
            <p>
              Company verification and approval status can only be changed by
              CareerBridge administrators.
            </p>
          </div>
        </div>

        <div class="sm:col-span-2 flex items-center justify-end gap-3">
          <button
            type="button"
            @click="resetCompany"
            class="px-4 py-2 text-xs font-semibold text-slate-600 hover:text-slate-800"
          >
            Cancel
          </button>

          <button
            type="submit"
            :disabled="saving"
            class="px-4 py-2 bg-blue-950 text-white rounded-lg text-xs font-semibold hover:bg-blue-900 disabled:opacity-50"
          >
            {{ saving ? "Saving..." : "Save Changes" }}
          </button>
        </div>
      </form>

      <div v-if="successMessage" class="text-sm text-teal-700">
        {{ successMessage }}
      </div>

      <div v-if="errorMessage" class="text-sm text-rose-700">
        {{ errorMessage }}
      </div>

      <div
        v-if="form.approval_status === 'rejected'"
        class="bg-rose-50 border border-rose-200 rounded-lg p-3 space-y-2"
      >
        <p class="text-sm font-semibold text-rose-800">
          Company application rejected
        </p>

        <p class="text-xs text-rose-700">
          {{
            form.rejection_reason ||
            "Please contact the administrator for more information."
          }}
        </p>

        <button
          type="button"
          @click="resubmitCompany"
          :disabled="saving"
          class="px-3 py-2 bg-rose-700 text-white rounded-lg text-xs font-semibold disabled:opacity-50"
        >
          Resubmit for Review
        </button>
      </div>
    </template>
  </div>
</template>

<script setup>
import { computed, reactive, ref, watch } from "vue";
import { Building2, Upload, Info } from "lucide-vue-next";
import { useProfileStore } from "@/stores/profile";

const profileStore = useProfileStore();

const saving = ref(false);
const uploading = ref(false);
const successMessage = ref("");
const errorMessage = ref("");

const form = reactive({
  id: null,
  name: "",
  industry: "",
  website: "",
  location: "",
  description: "",
  logo_url: null,
  approval_status: "",
  rejection_reason: "",
});

const company = computed(() => profileStore.company || {});
const companyId = computed(() => company.value.id || null);

const companyInitials = computed(() => {
  return (form.name || "Company")
    .trim()
    .split(/\s+/)
    .slice(0, 2)
    .map((part) => part.charAt(0).toUpperCase())
    .join("");
});

const statusClass = computed(() => {
  return (
    {
      approved: "bg-teal-50 text-teal-700 border border-teal-200",
      pending: "bg-amber-50 text-amber-700 border border-amber-200",
      rejected: "bg-rose-50 text-rose-700 border border-rose-200",
    }[form.approval_status] || "bg-slate-100 text-slate-600"
  );
});

function fillCompany(data = {}) {
  form.id = data.id || null;
  form.name = data.name || "";
  form.industry = data.industry || "";
  form.website = data.website || "";
  form.location = data.location || "";
  form.description = data.description || "";
  form.logo_url = data.logo_url || null;
  form.approval_status = data.approval_status || "";
  form.rejection_reason = data.rejection_reason || "";
}

watch(company, (data) => fillCompany(data), {
  immediate: true,
  deep: true,
});

async function saveCompany() {
  if (!companyId.value) return;

  saving.value = true;
  errorMessage.value = "";
  successMessage.value = "";

  try {
    await profileStore.updateCompany(
      {
        name: form.name.trim(),
        industry: form.industry.trim() || null,
        website: form.website.trim() || null,
        location: form.location.trim() || null,
        description: form.description.trim() || null,
      },
      companyId.value,
    );

    fillCompany(profileStore.company);

    successMessage.value = "Company information updated successfully.";
  } catch (error) {
    errorMessage.value =
      error.response?.data?.message || "Unable to update company information.";
  } finally {
    saving.value = false;
  }
}

async function handleLogoUpload(event) {
  const file = event.target.files?.[0];

  if (!file || !companyId.value) return;

  const allowedTypes = ["image/jpeg", "image/png", "image/webp"];

  if (!allowedTypes.includes(file.type)) {
    errorMessage.value = "Please select a JPG, PNG, or WEBP image.";
    event.target.value = "";
    return;
  }

  if (file.size > 2 * 1024 * 1024) {
    errorMessage.value = "The company logo must not exceed 2 MB.";
    event.target.value = "";
    return;
  }

  uploading.value = true;
  errorMessage.value = "";
  successMessage.value = "";

  try {
    // Correct order: file first, company ID second.
    await profileStore.uploadCompanyLogo(file, companyId.value);

    fillCompany(profileStore.company);

    successMessage.value = "Company logo uploaded successfully.";
  } catch (error) {
    errorMessage.value =
      error.response?.data?.errors?.logo?.[0] ||
      error.response?.data?.message ||
      "Unable to upload the company logo.";
  } finally {
    uploading.value = false;
    event.target.value = "";
  }
}
async function resubmitCompany() {
  if (!companyId.value) return;

  saving.value = true;
  errorMessage.value = "";
  successMessage.value = "";

  try {
    await profileStore.resubmitCompany(companyId.value);
    await profileStore.fetchCompany(companyId.value);
    fillCompany(profileStore.company);

    successMessage.value = "Your company application was resubmitted.";
  } catch (error) {
    errorMessage.value =
      error.response?.data?.message ||
      "Unable to resubmit your company application.";
  } finally {
    saving.value = false;
  }
}

function resetCompany() {
  fillCompany(company.value);
  errorMessage.value = "";
  successMessage.value = "";
}
</script>
