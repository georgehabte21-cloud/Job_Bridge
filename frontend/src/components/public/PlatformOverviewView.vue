<script setup>
import PlatformHero from "../platform/PlatformHero.vue";
import CorePrinciples from "../platform/CorePrinciples.vue";
import PlatformCapabilities from "../platform/PlatformCapabilities.vue";
import TrustCommitment from "../platform/TrustCommitment.vue";
import FAQAccordion from "../platform/FAQAccordion.vue";
</script>

<template>
  <section id="platform">
    <div class="bg-slate-50 min-h-screen text-slate-800 pb-20">
      <PlatformHero />

      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-16 space-y-24">
        <CorePrinciples />
        <PlatformCapabilities />
        <TrustCommitment />
        <FAQAccordion />

        <!-- Bottom Structural Conversion Hero Banner -->
        <section
          class="bg-gradient-to-r from-[#0B2545] to-slate-900 rounded-2xl p-10 text-white text-center space-y-6 shadow-xl"
        >
          <div class="max-w-xl mx-auto space-y-2">
            <span
              class="text-[10px] font-bold text-teal-400 uppercase tracking-widest block"
              >Ready to Begin</span
            >
            <h2 class="text-3xl font-extrabold tracking-tight">
              Your Next Opportunity Starts Here
            </h2>
            <p class="text-slate-300 text-xs leading-relaxed">
              Join thousands of specialized domain professionals making rapid,
              transparent, and rewarding career milestones today.
            </p>
          </div>
          <div
            class="flex items-center justify-center space-x-3 text-xs font-semibold"
          >
            <a
              href="#jobs"
              class="bg-teal-600 hover:bg-teal-500 text-white px-5 py-3 rounded-lg shadow-sm transition-colors"
            >
              Explore Jobs
            </a>
            <RouterLink
              to="/register"
              class="bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 px-5 py-3 rounded-lg transition-colors"
            >
              Create Account
            </RouterLink>
          </div>
        </section>
      </div>
    </div>
  </section>
</template>
