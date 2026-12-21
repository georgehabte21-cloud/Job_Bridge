<script setup>
import { ref } from "vue";
import CandidateBanner from "../../components/CandidateBanner.vue";
import CandidateTabs from "../../components/CandidateTabs.vue";
import ResumeDetails from "../../components/ResumeDetails.vue";
import PreScreeningHighlights from "../../components/PreScreeningHighlights.vue";
import PipelineActions from "../../components/PipelineActions.vue";
import ReadinessCompensation from "../../components/ReadinessCompensation.vue";

// Minimized Mock Data Source
const candidate = ref({
  name: "Alex Rivera",
  role: "Staff Frontend Engineer & UI Infrastructure Specialist",
  location: "San Francisco, CA",
  matchScore: "96% Semantic Match",
  targetRole: "Staff Frontend Engineer (AENG-002)",
  pipelineStatus: "Shortlisted for Interview",
  summary:
    "High-leverage Staff Frontend Engineer with 8+ years leading web architecture, distributed design systems, and rendering performance for hyper-scale platforms.",
  skills: [
    "React 18 & Next.js 14",
    "Node.js 18 & 20",
    "Design Systems Architecture",
    "Tailwind CSS",
    "TypeScript",
  ],
  experience: [
    {
      title: "Staff Software Engineer - UI Infrastructure",
      company: "Stripe",
      period: "May 2021 - Present",
    },
    {
      title: "Senior Frontend Engineer - Core Web Platform",
      company: "Airbnb",
      period: "Aug 2018 - Apr 2021",
    },
  ],
});
</script>

<template>
  <div class="min-h-screen bg-slate-50 p-6 font-sans text-slate-800">
    <!-- Top Main Banner -->
    <CandidateBanner :candidate="candidate" />

    <!-- Main Content Workspace (Two-Column Layout Grid) -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
      <!-- Left & Middle: Detailed Profile Documents & Assessments -->
      <div class="lg:col-span-2 space-y-6">
        <CandidateTabs />
        <ResumeDetails :candidate="candidate" />
        <PreScreeningHighlights />
      </div>

      <!-- Right Panel: Application Workflow Actions -->
      <div class="space-y-6">
        <PipelineActions :status="candidate.pipelineStatus" />
        <ReadinessCompensation />
      </div>
    </div>
  </div>
</template>
