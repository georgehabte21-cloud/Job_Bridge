<template>
  <div
    class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-3"
  >
    <div class="flex items-center gap-3">
      <div class="p-2 bg-blue-50 rounded-lg">
        <CircleHelp class="h-5 w-5 text-blue-700" />
      </div>

      <h3 class="font-bold text-slate-900 text-base">Need Help?</h3>
    </div>

    <p class="text-sm text-slate-500 leading-relaxed">
      If you have problems updating your recruiter information or company
      profile, contact your CareerBridge platform administrator.
    </p>
  </div>
</template>

<script setup>
import { CircleHelp } from "lucide-vue-next";
</script>
