<script setup>
import AppHeader from "../../components/layout/AppHeader.vue";
import HeroSection from "../../components/home/HeroSection.vue";
import FeaturedJobs from "../../components/home/FeaturedJobs.vue";
import FeaturesOverview from "../../components/home/FeaturesOverview.vue";
import HowItWorks from "../../components/home/HowItWorks.vue";
import EmployerCTA from "../../components/home/EmployerCTA.vue";
import AppFooter from "../../components/layout/AppFooter.vue";
import JobsView from "../../components/public/JobsView.vue";
import CompaniesView from "../../components/public/CompaniesView.vue";
import PlatformOverviewView from "../../components/public/PlatformOverviewView.vue";
</script>

<template>
  <div class="min-h-screen bg-slate-50 text-slate-900 font-sans">
    <AppHeader />

    <main>
      <section id="home" class="scroll-mt-24">
        <HeroSection />
        
        <FeaturesOverview />
        <HowItWorks />
        <EmployerCTA />
      </section>
      <section id="jobs" class="scroll-mt-24"><JobsView/></section>
      <section id="companies" class="scroll-mt-24">
        <CompaniesView/>
      </section>
      <section id="platform" class="scroll-mt-24">
        <PlatformOverviewView/>
      </section>
    </main>

    <AppFooter />
  </div>
</template>
