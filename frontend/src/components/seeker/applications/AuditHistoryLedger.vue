<script setup>
// 
import { ref } from 'vue';
const eventLogs = ref([
  {
    id: 1,
    timestamp: "Nov 02, 2024 16:00",
    trigger: "Interview Scheduled",
    actor: "CareerBridge Calendar Bot",
    details:
      "Calendar invitations dispatched to candidate and interview panel.",
  },
  {
    id: 2,
    timestamp: "Oct 24, 2024 11:30",
    trigger: "Candidate Shortlisted",
    actor: "David Chen &bull; HM",
    details: "Application approved for Round 2 Web Architecture assessment.",
  },
  {
    id: 3,
    timestamp: "Oct 18, 2024 15:15",
    trigger: "Initial Screening Cleared",
    actor: "Sarah Jenkins",
    details:
      "Passed qualification filters for Protocols & React core concurrency.",
  },
  {
    id: 4,
    timestamp: "Oct 14, 2024 10:24",
    trigger: "Submission Logged",
    actor: "System Gateway",
    details:
      "Application package submitted and encrypted in compliance with GDPR/CDPA.",
  },
]);
</script>

<template>
  <div class="space-y-3">
    <div
      class="flex justify-between items-center border-b border-slate-200 pb-2"
    >
      <h3
        class="text-xs font-black text-slate-900 uppercase tracking-wider flex items-center"
      >
        <svg
          class="w-4 h-4 mr-1.5 text-slate-400"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
          />
        </svg>
        Audit History & Event Trail
      </h3>
      <span
        class="text-[10px] text-slate-400 font-bold bg-slate-200/60 px-2 py-0.5 rounded"
        >Read-only Log</span
      >
    </div>

    <!-- Matrix Tabular Component Output Block Replacing Bullet Lists -->
    <div
      class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm"
    >
      <table class="w-full text-left border-collapse text-xs">
        <thead>
          <tr
            class="border-b border-slate-200 text-slate-400 font-bold uppercase tracking-wider bg-slate-50/50"
          >
            <th class="p-3 pl-5">Timestamp (EST)</th>
            <th class="p-3">Event Trigger</th>
            <th class="p-3">Actor</th>
            <th class="p-3 pr-5">Details</th>
          </tr>
        </thead>
        <tbody
          class="divide-y divide-slate-100 text-slate-600 font-medium leading-relaxed"
        >
          <tr
            v-for="log in eventLogs"
            :key="log.id"
            class="hover:bg-slate-50/40 transition-colors"
          >
            <td
              class="p-3 pl-5 font-mono text-[11px] text-slate-400 whitespace-nowrap"
            >
              {{ log.timestamp }}
            </td>
            <td class="p-3 font-bold text-slate-900 whitespace-nowrap">
              {{ log.trigger }}
            </td>
            <td
              class="p-3 text-slate-700 whitespace-nowrap"
              v-html="log.actor"
            ></td>
            <td
              class="p-3 pr-5 text-slate-500 text-[11px] max-w-xs sm:max-w-none"
            >
              {{ log.details }}
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>
