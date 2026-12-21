<template>
  <div class="min-h-screen bg-slate-50/50 flex flex-col font-sans">
    <
    <!-- Navbar Header -->
    <AccountHeader />

    <!-- Main Container Content Split Layout -->
    <main
      class="flex-1 w-full max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-12 px-4 sm:px-6 pt-24 sm:pt-20 pb-8 lg:pb-12 items-start lg:items-center"
    >
      <!-- Left Column Layout Detail: Direct Talent Gateway Illustration & Metrics -->
      <section class="hidden lg:flex lg:col-span-5 flex-col space-y-8 pr-4">
        <div>
          <span
            class="inline-flex items-center gap-1.5 px-3 py-1 bg-blue-50 text-blue-700 text-xs font-semibold rounded-full"
          >
            <GlobeIcon class="w-3.5 h-3.5" /> Direct Talent & Executive Gateway
          </span>
          <h1
            class="text-4xl font-extrabold text-[#031B4e] mt-4 tracking-tight leading-tight"
          >
            Build Your Career Journey
          </h1>
          <p class="text-sm text-gray-500 mt-3 leading-relaxed">
            Create your account to discover elite global opportunities or
            recruit verified industry professionals in real time.
          </p>
        </div>

        <!-- The Central Canvas Illustration Block -->
        <div
          class="relative w-full aspect-square max-w-[800px] mx-auto rounded-3xl flex items-center justify-center p-6 overflow-hidden"
        >
          <!-- Main Hero Graphic Representation -->
          <div class="relative w-full h-full flex items-center justify-center">
            <!-- Registration Background Image -->
            <div
              class="relative w-full max-w-[500px] h-[400px] mx-auto rounded-3xl overflow-hidden shadow-xl bg-violet-100"
              style="
                background-image: url(&quot;/images/registerl.jpg&quot;);
                background-size: cover;
                background-position: center;
                background-repeat: no-repeat;
              "
              role="img"
              aria-label="Career opportunities and professional registration"
            ></div>
          </div>
        </div>

        <!-- Quantifiable Performance Metrics -->

        <!-- CareerBridge Benefits -->
        <div class="grid grid-cols-3 gap-3">
          <div
            class="rounded-xl border border-gray-100 bg-white p-4 text-center shadow-sm"
          >
            <div class="text-lg font-bold text-blue-900">Discover</div>
            <div class="mt-1 text-xs text-gray-500">Job Opportunities</div>
          </div>

          <div
            class="rounded-xl border border-gray-100 bg-white p-4 text-center shadow-sm"
          >
            <div class="text-lg font-bold text-blue-900">Connect</div>
            <div class="mt-1 text-xs text-gray-500">With Employers</div>
          </div>

          <div
            class="rounded-xl border border-gray-100 bg-white p-4 text-center shadow-sm"
          >
            <div class="text-lg font-bold text-blue-900">Grow</div>
            <div class="mt-1 text-xs text-gray-500">Your Career</div>
          </div>
        </div>

        <!-- CareerBridge Platform Message -->
        <div
          class="flex items-center gap-3 rounded-xl border border-gray-100 bg-white p-4 shadow-sm"
        >
          <div
            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-emerald-50 text-emerald-600"
          >
            <CheckIcon class="h-5 w-5" />
          </div>

          <div>
            <p class="text-sm font-semibold text-gray-900">
              Your Next Opportunity Starts Here
            </p>
            <p class="mt-1 text-xs leading-relaxed text-gray-500">
              Create your account to explore opportunities, showcase your
              skills, and connect with employers.
            </p>
          </div>
        </div>
      </section>

      <!-- Right Column Layout Detail: Interaction Sign-Up Form -->
      <section
        class="col-span-1 lg:col-span-7 w-full min-w-0 flex justify-center lg:justify-end"
      >
        <RegisterForm />
      </section>
    </main>
  </div>
</template>

<script setup>
import { ArrowLeftIcon, GraduationCapIcon, GlobeIcon } from "lucide-vue-next";
import AccountHeader from "../../components/layout/AccountHeader.vue";
import RegisterForm from "../../components/register/RegisterForm.vue";
</script>
