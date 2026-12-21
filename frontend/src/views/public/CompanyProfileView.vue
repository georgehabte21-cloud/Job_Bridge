<script setup>
import { ref, watch } from "vue";
import { RouterLink, useRoute } from "vue-router";

import companyService from "../../services/companyService";

import ProfileHeader from "../../components/companies/profile/ProfileHeader.vue";
import HighlightGrid from "../../components/companies/profile/HighlightGrid.vue";
import AboutCompany from "../../components/companies/profile/AboutCompany.vue";
import WorkplaceCulture from "../../components/companies/profile/WorkplaceCulture.vue";
import OpenPositionsFeed from "../../components/companies/profile/OpenPositionsFeed.vue";
import CompanyFactSheet from "../../components/companies/profile/CompanyFactSheet.vue";

const route = useRoute();

const company = ref(null);
const loading = ref(false);
const error = ref("");

watch(
  () => route.params.slug,
  async (slug) => {
    company.value = null;
    error.value = "";

    if (typeof slug !== "string" || !slug.trim()) {
      error.value = "A valid company slug is required.";
      loading.value = false;
      return;
    }

    loading.value = true;

    try {
      const response = await companyService.getCompanyBySlug(slug);

      // Supports a normal Laravel resource response or a direct object.
      let payload = response.data?.data ?? response.data;

      // Some APIs wrap the company in another "company" property.
      if (payload?.company) {
        payload = payload.company;
      }

      if (!payload || typeof payload !== "object" || !payload.name) {
        throw new Error("The API did not return a valid company profile.");
      }

      const jobsPayload = payload.open_jobs?.data ?? payload.open_jobs;

      company.value = {
        ...payload,
        open_jobs: Array.isArray(jobsPayload) ? jobsPayload : [],
        open_jobs_count: Number(
          payload.open_jobs_count ?? jobsPayload?.length ?? 0,
        ),
      };
    } catch (err) {
      console.error("Company profile request failed:", err);

      if (err.response?.status === 404) {
        error.value = "This company profile is unavailable.";
      } else {
        error.value =
          err.response?.data?.message ??
          "Unable to load this company. Please try again.";
      }
    } finally {
      loading.value = false;
    }
  },
  { immediate: true },
);
</script>

<template>
  <main class="min-h-screen bg-slate-50 pb-20 text-slate-800">
    <div
      v-if="loading"
      class="mx-auto max-w-7xl px-4 py-20 text-center text-slate-500"
    >
      Loading company profile...
    </div>

    <section v-else-if="error" class="mx-auto max-w-3xl px-4 py-20 text-center">
      <h1 class="text-xl font-bold text-slate-900">
        Company profile unavailable
      </h1>

      <p class="mt-2 text-slate-500">{{ error }}</p>

      <RouterLink
        :to="{ name: 'Companies' }"
        class="mt-5 inline-block font-semibold text-blue-700 hover:underline"
      >
        Browse companies
      </RouterLink>
    </section>

    <template v-else-if="company">
      <ProfileHeader :company="company" />

      <div class="mx-auto mt-6 max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
        <HighlightGrid :company="company" />

        <div class="grid grid-cols-1 items-start gap-8 lg:grid-cols-12">
          <div class="space-y-8 lg:col-span-8">
            <AboutCompany :company="company" />
            <WorkplaceCulture :company="company" />
            <OpenPositionsFeed :jobs="company.open_jobs" />
          </div>

          <aside class="space-y-6 lg:sticky lg:top-20 lg:col-span-4">
            <CompanyFactSheet :company="company" />
          </aside>
        </div>
      </div>
    </template>
  </main>
</template>
