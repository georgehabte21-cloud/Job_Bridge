<template>
  <div class="min-h-screen bg-slate-50 p-4 font-sans text-slate-800 md:p-8">
    <div class="mx-auto max-w-7xl space-y-6">
      <header
        class="flex flex-col gap-4 pb-2 md:flex-row md:items-center md:justify-between"
      >
        <div>
          <div
            class="flex items-center gap-2 text-xs font-medium text-slate-500"
          >
            <span>Home</span>
            <span>/</span>
            <span class="text-blue-600">My Profile</span>
          </div>

          <h1 class="mt-1 text-3xl font-bold tracking-tight text-slate-900">
            My Profile
          </h1>

          <p class="mt-1 text-sm text-slate-500">
            Manage your personal information, professional background, CV, and
            account security.
          </p>
        </div>

        <div
          class="flex items-center gap-2 self-start rounded-full border border-teal-200 bg-teal-50 px-3 py-1.5 text-xs font-medium text-teal-700 md:self-center"
        >
          <span class="h-2 w-2 rounded-full bg-teal-500"></span>
          Job Seeker Account
        </div>
      </header>

      <div
        v-if="profileStore.loading && !profileStore.profile"
        class="rounded-xl border bg-white p-8 text-center text-sm text-slate-500"
      >
        Loading your profile...
      </div>

      <template v-else>
        <ProfileHeaderCard
          :user="profileStore.profile"
          :job-seeker="profileStore.jobSeekerProfile"
        />

        <div
          v-if="profileStore.error"
          class="rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-700"
        >
          {{ profileStore.error }}
        </div>

        <div
          v-if="profileStore.successMessage"
          class="rounded-lg border border-teal-200 bg-teal-50 p-3 text-sm text-teal-700"
        >
          {{ profileStore.successMessage }}
        </div>

        <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-12">
          <main class="space-y-6 lg:col-span-7">
            <PersonalInformation v-model="personalForm" />

            <ProfessionalBackground v-model="professionalForm" />

            <div class="flex justify-end gap-3 pt-2">
              <button
                type="button"
                @click="resetForm"
                :disabled="profileStore.saving"
                class="rounded-lg px-5 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-100 disabled:opacity-50"
              >
                Reset
              </button>

              <button
                type="button"
                @click="saveProfile"
                :disabled="profileStore.saving"
                class="flex items-center gap-2 rounded-lg bg-blue-950 px-5 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-blue-900 disabled:cursor-not-allowed disabled:opacity-60"
              >
                <LoaderCircle
                  v-if="profileStore.saving"
                  class="h-4 w-4 animate-spin"
                />
                <Save v-else class="h-4 w-4" />
                {{ profileStore.saving ? "Saving..." : "Save Changes" }}
              </button>
            </div>
          </main>

          <aside class="space-y-6 lg:col-span-5">
            <ResumeCV />
            <AccountSecurity />
          </aside>
        </div>
      </template>
    </div>
  </div>
</template>

<script setup>
import { onMounted, reactive, watch } from "vue";
import { useProfileStore } from "../../stores/profile";
import { LoaderCircle, Save } from "lucide-vue-next";
import ProfileHeaderCard from "../../components/seeker/profile/ProfileHeaderCard.vue";
import PersonalInformation from "../../components/seeker/profile/PersonalInformation.vue";
import ProfessionalBackground from "../../components/seeker/profile/ProfessionalBackground.vue";
import ResumeCV from "../../components/seeker/profile/ResumeCV.vue";
import AccountSecurity from "../../components/seeker/profile/AccountSecurity.vue";

const profileStore = useProfileStore();

const personalForm = reactive({
  name: "",
  email: "",
  phone: "",
  location: "",
});

const professionalForm = reactive({
  professional_title: "",
  bio: "",
  skills: [],
  education: "",
  experience: "",
});

function fillForms() {
  const user = profileStore.profile ?? {};
  const seeker = profileStore.jobSeekerProfile ?? {};

  Object.assign(personalForm, {
    name: user.name ?? "",
    email: user.email ?? "",
    phone: seeker.phone ?? "",
    location: seeker.location ?? "",
  });

  Object.assign(professionalForm, {
    professional_title: seeker.professional_title ?? "",
    bio: seeker.bio ?? "",
    skills: Array.isArray(seeker.skills) ? [...seeker.skills] : [],
    education: seeker.education ?? "",
    experience: seeker.experience ?? "",
  });
}

function resetForm() {
  fillForms();
  profileStore.clearMessages();
}

async function saveProfile() {
  profileStore.clearMessages();

  try {
    // Shared user information: name and email.
    await profileStore.updateProfile({
      name: personalForm.name,
      email: personalForm.email,
    });

    // Job Seeker information: phone, location, and professional details.
    await profileStore.updateJobSeekerProfile({
      phone: personalForm.phone,
      location: personalForm.location,
      professional_title: professionalForm.professional_title,
      bio: professionalForm.bio,
      skills: professionalForm.skills,
      education: professionalForm.education,
      experience: professionalForm.experience,
    });

    fillForms();
  } catch (error) {
    // The profile store displays the API validation or server error.
    console.error("Profile update failed:", error);
  }
}

watch(
  () => profileStore.profile,
  () => fillForms(),
  { deep: true },
);

onMounted(async () => {
  try {
    await profileStore.fetchProfile();
    fillForms();
  } catch (error) {
    console.error("Could not load Job Seeker profile:", error);
  }
});
</script>
