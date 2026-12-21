<template>
  <div class="min-h-screen bg-slate-50/40 flex flex-col font-sans antialiased">
    <header
      class="w-full bg-white px-6 md:px-12 py-4 border-b border-gray-100 flex justify-between items-center fixed top-0 left-0 right-0 z-50"
    >
      <RouterLink
        to="/login"
        class="text-sm font-semibold text-gray-500 hover:text-gray-900 flex items-center gap-1.5 transition-colors"
      >
        <ArrowLeftIcon class="w-4 h-4" />
        Back to Sign In
      </RouterLink>

      <div
        class="flex items-center gap-2 font-bold text-[#031B4e] tracking-tight"
      >
        <div class="bg-blue-600 text-white p-1.5 rounded-lg shadow-sm">
          <GraduationCapIcon class="w-4 h-4" />
        </div>
        <span>TalentConnect</span>
      </div>

      <RouterLink
        to="/login"
        class="text-sm font-medium text-gray-500 hover:text-gray-900 transition-colors"
      >
        Sign In
      </RouterLink>
    </header>

    <main
      class="flex-1 flex flex-col items-center justify-center p-6 pt-28 max-w-xl mx-auto w-full"
    >
      <ForgotPasswordCard />

      <footer class="mt-8 text-center space-y-4 w-full">
        <div class="text-xs font-semibold text-gray-500">
          Need help accessing your account?
        </div>

        <div
          class="flex justify-center items-center gap-6 text-xs font-bold text-gray-700"
        >
          <RouterLink
            to="/login"
            class="flex items-center gap-1.5 hover:text-blue-700 transition-colors"
          >
            <ArrowLeftIcon class="w-4 h-4 text-gray-400" />
            Return to Sign In
          </RouterLink>
        </div>

        <div class="pt-4 flex justify-center">
          <span
            class="inline-flex items-center gap-1.5 text-[11px] font-bold text-gray-500 bg-white border border-gray-100 rounded-full px-4 py-1.5 shadow-sm"
          >
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
            Secure Account Recovery
          </span>
        </div>
      </footer>
    </main>
  </div>
</template>

<script setup>
import { RouterLink } from "vue-router";
import { ArrowLeftIcon, GraduationCapIcon } from "lucide-vue-next";
import ForgotPasswordCard from "../../components/forgot/ForgotPasswordCard.vue";
</script>
