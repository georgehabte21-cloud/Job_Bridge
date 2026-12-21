<template>
  <header
    class="w-full bg-white px-8 py-4 border-b border-gray-100 flex justify-between items-center fixed top-0 left-0 right-0 z-50"
  >
    <RouterLink
      to="/home"
      class="text-sm font-medium text-gray-600 hover:text-gray-900 flex items-center gap-1.5"
    >
      <ArrowLeftIcon class="w-4 h-4" /> Back to Home
    </RouterLink>
    <div class="flex items-center gap-2 font-bold text-[#031B4e]">
      <span class="bg-blue-600 text-white p-1.5 rounded-md">
        <GraduationCapIcon class="w-4 h-4" />
      </span>
      TalentConnect
    </div>
    <a href="#" class="text-sm text-gray-500 hover:text-gray-900">Help & FAQ</a>
  </header>
</template>
<script setup>
import { ArrowLeftIcon, GraduationCapIcon, GlobeIcon } from "lucide-vue-next";
</script>
