<template>
  <div class="min-h-screen bg-slate-50/40 flex flex-col font-sans antialiased">
  <AccountHeader/>
    <main
      class="flex-1 w-full max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 px-4 sm:px-6 pt-24 pb-8 lg:pb-12 items-start lg:items-center"
    >
      <!-- Left Hero Narrative Column -->
      <section
        class="hidden lg:flex lg:col-span-5 flex-col space-y-8 lg:pr-6 mt-6 lg:mt-0 text-left"
      >
        <div>
          <span
            class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-50 text-emerald-700 text-xs font-semibold rounded-full border border-emerald-100"
          >
            <span
              class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"
            ></span>
            Direct Talent & Executive Gateway
          </span>
          <h1
            class="text-3xl md:text-4xl font-extrabold text-[#031B4e] mt-4 tracking-tight leading-tight"
          >
            Your Next Opportunity Starts Here
          </h1>
          <p class="text-sm text-gray-500 mt-3 leading-relaxed">
            Sign in to discover tailored opportunities, track multi-stage
            applications, and directly message hiring leaders at verified global
            enterprises.
          </p>
        </div>

        <!-- System Compatibility Mock Showcase Canvas Container -->
        <div
          class="relative w-full max-w-[420px] mx-auto bg-white border border-gray-100/80 rounded-2xl p-6 shadow-xl flex items-center justify-between overflow-hidden"
        >
          <!-- Interface Element Simulator (Left Column inside graphics) -->
          <div class="space-y-3 w-1/2">
            <div class="w-14 h-2.5 bg-blue-900 rounded-full"></div>
            <div class="flex items-center gap-2 pt-1">
              <UserIcon class="w-4 h-4 text-slate-700 shrink-0" />
              <div class="w-20 h-2 bg-gray-200 rounded-full"></div>
            </div>
            <div class="w-24 h-1.5 bg-gray-100 rounded-full"></div>
            <div class="w-20 h-1.5 bg-emerald-400 rounded-full"></div>
            <div class="w-16 h-3 bg-blue-900 rounded-md mt-2"></div>
          </div>

          <!-- Compatibility Target Ring Element (Right Column inside graphics) -->
          <div class="flex flex-col items-center justify-center pr-2">
            <div class="relative w-24 h-24 flex items-center justify-center">
              <!-- Radial border mimicking chart progress ring -->
              <div
                class="absolute inset-0 rounded-full border-4 border-gray-100"
              ></div>
              <div
                class="absolute inset-0 rounded-full border-4 border-emerald-500 border-t-transparent transform -rotate-45"
              ></div>
              <div class="text-center z-10">
                <div class="text-lg font-black text-gray-900 leading-none">
                  98%
                </div>
                <div
                  class="text-[8px] font-bold text-gray-400 tracking-tight mt-0.5"
                >
                  COMPATIBILITY
                </div>
              </div>
            </div>
          </div>

          <!-- Badges Floating Context -->
          <span
            class="absolute top-4 right-4 text-[9px] bg-slate-900 text-sky-400 font-bold px-2 py-0.5 rounded-full shadow-sm"
          >
            Direct Recruiter Sync
          </span>
        </div>

        <!-- Metrics Row Grid Assembly -->
        <div class="grid grid-cols-3 gap-4 border-t border-gray-100 pt-6">
          <StatMetric value="45k+" label="Active Jobs" />
          <StatMetric value="12k+" label="Verified Teams" />
          <StatMetric value="98%" label="Match Precision" />
        </div>

        <!-- Cumulative Engagement Proof Badge Footer -->
        <div class="flex items-center gap-3">
          <div class="flex -space-x-2 shrink-0">
            <div
              class="w-7 h-7 rounded-full bg-slate-800 border-2 border-white flex items-center justify-center text-[9px] text-white font-bold"
            >
              JD
            </div>
            <div
              class="w-7 h-7 rounded-full bg-blue-600 border-2 border-white flex items-center justify-center text-[9px] text-white font-bold"
            >
              AM
            </div>
            <div
              class="w-7 h-7 rounded-full bg-emerald-500 border-2 border-white flex items-center justify-center text-[9px] text-white font-bold"
            >
              ST
            </div>
          </div>
          <p class="text-xs text-gray-500">
            Over
            <span class="font-bold text-gray-900">320,000+ professionals</span>
            sign in weekly.
          </p>
        </div>
      </section>

      <section
        class="col-span-1 lg:col-span-7 w-full min-w-0 flex justify-center lg:justify-end"
      >
        <SignInForm />
      </section>
    </main>
  </div>
</template>

<script setup>
import { GraduationCapIcon, ArrowLeftIcon, UserIcon } from "lucide-vue-next";
import StatMetric from "../../components/login/StatMetric.vue";
import SignInForm from "../../components/login/SignInForm.vue";
import AccountHeader from "../../components/layout/AccountHeader.vue";
</script>
