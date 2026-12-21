<script setup>
import { computed } from "vue";
import { useRouter } from "vue-router";

const props = defineProps({
  jobs: {
    type: Array,
    default: () => [],
  },
});

const router = useRouter();

const getStatusClass = (status) => {
  return (
    {
      published: "bg-emerald-50 text-emerald-700",
      draft: "bg-amber-50 text-amber-700",
      closed: "bg-slate-100 text-slate-600",
    }[status] || "bg-slate-100 text-slate-600"
  );
};

const openApplicants = (job) => {
  router.push({
    name: "ApplicantManagement",
    params: { jobListingId: job.id },
  });
};
</script>

<template>
  <div
    class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm"
  >
    <div
      class="p-5 border-b border-slate-100 flex justify-between items-center bg-slate-50/50"
    >
      <h3 class="text-sm font-black text-slate-900">Your Recent Jobs</h3>
    </div>

    <div v-if="jobs.length" class="overflow-x-auto">
      <table class="w-full text-left border-collapse text-xs">
        <thead>
          <tr
            class="border-b border-slate-100 text-slate-400 font-bold uppercase tracking-wider"
          >
            <th class="p-4 pl-6">Job Title</th>
            <th class="p-4">Location & Type</th>
            <th class="p-4">Applications</th>
            <th class="p-4">Status</th>
            <th class="p-4 pr-6 text-right">Actions</th>
          </tr>
        </thead>

        <tbody class="divide-y divide-slate-100 text-slate-600 font-medium">
          <tr
            v-for="job in jobs"
            :key="job.id"
            class="hover:bg-slate-50/50 transition-colors"
          >
            <td class="p-4 pl-6">
              <span class="text-slate-900 font-bold block text-sm">
                {{ job.title }}
              </span>
              <span class="text-[10px] text-slate-400 block mt-0.5">
                {{ job.category?.name || "Uncategorized" }}
              </span>
            </td>

            <td class="p-4">
              <span class="text-slate-700 block">
                {{ job.location || "Not specified" }}
              </span>
              <span class="text-[10px] text-slate-400">
                {{ job.employment_type }} · {{ job.workplace_type }}
              </span>
            </td>

            <td class="p-4">
              <span class="text-slate-900 font-bold">
                {{ job.applications_count ?? 0 }}
              </span>
            </td>

            <td class="p-4">
              <span
                :class="[
                  getStatusClass(job.status),
                  'text-[10px] font-bold px-2 py-1 rounded uppercase tracking-wide',
                ]"
              >
                {{ job.status }}
              </span>
            </td>

            <td class="p-4 pr-6 text-right">
              <button
                @click="openApplicants(job)"
                class="bg-blue-50 text-blue-700 hover:bg-blue-100 font-bold text-[11px] px-3 py-1.5 rounded-md"
              >
                View Applicants
              </button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <div v-else class="p-8 text-center text-sm text-slate-400">
      You have not created any job listings yet.
    </div>
  </div>
</template>
