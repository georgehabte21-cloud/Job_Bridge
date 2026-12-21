<script setup>
import { onMounted, ref } from "vue";
import { useAuthStore } from "@/stores/auth";
import jobSeekerDashboardService from "@/services/jobSeekerDashboardService";

import WelcomeBanner from "@/components/seeker/WelcomeBanner.vue";
import DashboardMetrics from "@/components/seeker/DashboardMetrics.vue";
import ProfileStrengthCard from "@/components/seeker/ProfileStrengthCard.vue";
import NextInterviewCard from "@/components/seeker/NextInterviewCard.vue";
import RecentApplications from "@/components/seeker/RecentApplications.vue";
import RecommendedJobs from "@/components/seeker/RecommendedJobs.vue";

const authStore = useAuthStore();

const statistics = ref({
  total_applications: 0,
  pending_applications: 0,
  reviewing_applications: 0,
  shortlisted_applications: 0,
  rejected_applications: 0,
});

const recentApplications = ref([]);
const loading = ref(true);
const error = ref("");

const fetchDashboard = async () => {
  loading.value = true;
  error.value = "";

  try {
    const response = await jobSeekerDashboardService.getDashboard();
    const data = response.data?.data ?? {};

    statistics.value = {
      ...statistics.value,
      ...(data.statistics ?? {}),
    };

    recentApplications.value = data.recent_applications ?? [];
  } catch (err) {
    console.error("Failed to fetch job seeker dashboard:", err);

    error.value =
      err.response?.data?.message ??
      "Unable to load your dashboard. Please try again.";
  } finally {
    loading.value = false;
  }
};

onMounted(fetchDashboard);
</script>

<template>
  <div class="min-h-screen bg-[#f8fafc] text-slate-800 flex flex-col font-sans">
    <div class="flex-1 flex w-full relative">
      <div class="flex-1 min-w-0 overflow-y-auto bg-[#f1f5f9]/60">
        <div
          class="p-6 max-w-[1440px] mx-auto grid grid-cols-1 xl:grid-cols-12 gap-6 items-start"
        >
          <!-- Central Feed -->
          <div class="xl:col-span-8 space-y-6 min-w-0">
            <WelcomeBanner :user="authStore.user" />

            <div>
              <div
                v-if="error"
                class="mb-3 text-sm text-red-600 bg-red-50 border border-red-200 rounded-lg p-3"
              >
                {{ error }}
                <button
                  type="button"
                  class="ml-2 font-bold underline"
                  @click="fetchDashboard"
                >
                  Retry
                </button>
              </div>

              <DashboardMetrics :statistics="statistics" :loading="loading" />
            </div>

            <!-- <ProfileStrengthCard /> -->

            <RecentApplications
              :applications="recentApplications"
              :loading="loading"
            />

            <RecommendedJobs />
          </div>

          <!-- Right Sidebar -->
          <aside class="xl:col-span-4 space-y-6">
            <NextInterviewCard />

            <div
              class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm space-y-3"
            >
              <h3
                class="text-xs font-black text-slate-900 uppercase tracking-wider"
              >
                Quick Actions
              </h3>

              <p class="text-xs text-slate-500">
                Explore available jobs and manage your applications.
              </p>

              <RouterLink
                to="/jobs"
                class="block text-center bg-[#0f2942] hover:bg-slate-800 text-white text-xs font-bold p-3 rounded-lg transition-colors"
              >
                Explore Jobs
              </RouterLink>
            </div>
          </aside>
        </div>
      </div>
    </div>
  </div>
</template>
