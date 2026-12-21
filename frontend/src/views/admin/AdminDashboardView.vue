<script setup>
import StatScorecards from "@/components/admin/StatScorecards.vue";
import PlatformActivityChart from "@/components/admin/PlatformActivityChart.vue";
import SystemHealthStatus from "@/components/admin/SystemHealthStatus.vue";
import NeedsAttentionList from "@/components/admin/NeedsAttentionList.vue";
import RecentSystemEvents from "@/components/admin/RecentSystemEvents.vue";
</script>

<template>
  <div class="min-h-screen bg-slate-100 font-sans text-slate-800 flex">
    <div class="flex-1 min-w-0 flex flex-col">
      <main
        class="flex-1 overflow-y-auto p-8 space-y-6 max-w-[1600px] w-full mx-auto"
      >
        <!-- View Heading Section Block -->
        <div
          class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4"
        >
          <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">
              System Overview
            </h1>
            <p class="text-xs text-slate-500 mt-1">
              Monitor platform activity, manage operational priorities, and
              review system changes.
            </p>
          </div>
          <div class="text-xs font-medium text-slate-400 self-end sm:self-auto">
            Updated: Just now (10:42 AM UTC)
          </div>
        </div>

        <StatScorecards />

        <!-- Double Column Split Dashboard Content Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
          <!-- Left Column Content (8 Cols Wide) -->
          <div class="lg:col-span-8 space-y-6">
            <PlatformActivityChart />
            <NeedsAttentionList />
          </div>

          <!-- Right Column Content (4 Cols Wide) -->
          <div class="lg:col-span-4 space-y-6">
            <SystemHealthStatus />
            <RecentSystemEvents />
          </div>
        </div>
      </main>
    </div>
  </div>
</template>
