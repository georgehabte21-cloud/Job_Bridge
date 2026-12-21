<template>
  <div class="min-h-screen bg-slate-50 p-4 md:p-8 font-sans text-slate-800">
    <div class="max-w-7xl mx-auto space-y-6">
      <header
        class="flex flex-col md:flex-row md:items-center md:justify-between pb-2 gap-4"
      >
        <div>
          <div
            class="flex items-center gap-2 text-xs font-semibold tracking-wider text-slate-400 uppercase"
          >
            <span>Recruiter Portal</span>
            <span class="text-slate-300">•</span>
            <span class="text-blue-600">Recruiter Account</span>
          </div>

          <h1 class="text-3xl font-bold tracking-tight text-slate-900 mt-1">
            My Profile
          </h1>

          <p class="text-sm text-slate-500 mt-1">
            Manage your personal information, professional profile, company, and
            account security.
          </p>
        </div>
      </header>

      <div
        v-if="profileStore.loading"
        class="bg-white border rounded-xl p-6 text-sm text-slate-500"
      >
        Loading your profile...
      </div>

      <div
        v-else-if="pageError"
        class="bg-rose-50 border border-rose-200 rounded-lg p-4 text-sm text-rose-700"
      >
        {{ pageError }}
      </div>

      <template v-else>
        <RecruiterHeaderCard
          :user="profileStore.user"
          :recruiter="profileStore.recruiterProfile"
          :company="profileStore.company"
          :saving="profileStore.saving"
          @save="saveRecruiterDetails"
          @cancel="resetForms"
        />

        <div
          v-if="successMessage"
          class="bg-teal-50 border border-teal-200 rounded-lg p-3 text-sm text-teal-700"
        >
          {{ successMessage }}
        </div>

        <div
          v-if="saveError"
          class="bg-rose-50 border border-rose-200 rounded-lg p-3 text-sm text-rose-700"
        >
          {{ saveError }}
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
          <main class="lg:col-span-7 space-y-6">
            <PersonalInformation v-model="personalForm" />

            <ProfessionalInfo v-model="professionalForm" />

            <CompanyInformation />
          </main>

          <aside class="lg:col-span-5 space-y-6">
            <PermissionsScope
              :roles="profileStore.roles"
              :company="profileStore.company"
            />

            <AccountSecurity />

            <NeedHelpCard />
          </aside>
        </div>
      </template>
    </div>
  </div>
</template>

<script setup>
import { reactive, ref, onMounted } from "vue";
import { useProfileStore } from "@/stores/profile";

import RecruiterHeaderCard from "@/components/recruiter/profile/RecruiterHeaderCard.vue";
import PersonalInformation from "@/components/recruiter/profile/PersonalInformation.vue";
import ProfessionalInfo from "@/components/recruiter/profile/ProfessionalInfo.vue";
import CompanyInformation from "@/components/recruiter/profile/CompanyInformation.vue";
import PermissionsScope from "@/components/recruiter/profile/PermissionsScope.vue";
import AccountSecurity from "@/components/recruiter/profile/AccountSecurity.vue";
import NeedHelpCard from "@/components/recruiter/profile/NeedHelpCard.vue";

const profileStore = useProfileStore();

const pageError = ref("");
const saveError = ref("");
const successMessage = ref("");

const personalForm = reactive({
  name: "",
  email: "",
  phone: "",
});

const professionalForm = reactive({
  job_title: "",
  bio: "",
});

function syncForms() {
  const user = profileStore.user || {};
  const recruiter = profileStore.recruiterProfile || {};

  personalForm.name = user.name || "";
  personalForm.email = user.email || "";
  personalForm.phone = recruiter.phone || "";

  professionalForm.job_title = recruiter.job_title || "";
  professionalForm.bio = recruiter.bio || "";
}

async function loadProfile() {
  pageError.value = "";

  try {
    await profileStore.fetchProfile();

    const companyId = profileStore.company?.id;

    if (companyId) {
      await profileStore.fetchCompany(companyId);
    }

    syncForms();
  } catch (error) {
    pageError.value =
      error.response?.data?.message ||
      "Unable to load your recruiter profile. Please try again.";
  }
}

async function saveRecruiterDetails() {
  saveError.value = "";
  successMessage.value = "";

  try {
    // Update shared user information.
    await profileStore.updateProfile({
      name: personalForm.name.trim(),
    });

    // Update recruiter-specific information.
    await profileStore.updateRecruiterProfile({
      phone: personalForm.phone.trim() || null,
      job_title: professionalForm.job_title.trim() || null,
      bio: professionalForm.bio.trim() || null,
    });

    syncForms();
    successMessage.value = "Your recruiter profile was updated successfully.";
  } catch (error) {
    saveError.value =
      error.response?.data?.message ||
      "Unable to save your profile. Please check your information.";
  }
}

function resetForms() {
  syncForms();
  saveError.value = "";
  successMessage.value = "";
}

onMounted(loadProfile);
</script>
