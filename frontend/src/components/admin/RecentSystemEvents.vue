<template>
  <div
    class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm space-y-4"
  >
    <div
      class="border-b border-slate-100 pb-3 flex justify-between items-center"
    >
      <h3
        class="text-xs font-bold text-slate-900 uppercase tracking-wider flex items-center"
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
        Recent Platform Events
      </h3>
      <a
        href="#"
        class="text-[10px] font-bold text-blue-600 hover:text-blue-700"
        >View Audit Log &rarr;</a
      >
    </div>

    <!-- Immutable Audit Event Node Grid Layout Rows Stack -->
    <div class="space-y-4 text-xs font-medium text-slate-600">
      <div class="flex items-start space-x-3">
        <div class="p-1 bg-blue-50 text-blue-600 rounded-full mt-0.5 shrink-0">
          <svg
            class="w-3 h-3"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M9 12l2 2 4-4"
            />
          </svg>
        </div>
        <div class="min-w-0 flex-1">
          <p class="text-slate-800 leading-relaxed">
            ApexBioTech uploaded Certificate of Incorporation for enterprise
            profile verification.
          </p>
          <span class="text-[10px] text-slate-400 block mt-0.5"
            >6 minutes ago &bull; Org MCP-8341</span
          >
        </div>
      </div>

      <div class="flex items-start space-x-3">
        <div
          class="p-1 bg-amber-50 text-amber-600 rounded-full mt-0.5 shrink-0"
        >
          <svg
            class="w-3 h-3"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"
            />
          </svg>
        </div>
        <div class="min-w-0 flex-1">
          <p class="text-slate-800 leading-relaxed">
            Job posting "Senior Data Architect" flagged by 3 candidates for
            suspicious external redirects.
          </p>
          <span class="text-[10px] text-slate-400 block mt-0.5"
            >1 hour ago &bull; Job #JB-4402</span
          >
        </div>
      </div>

      <div class="flex items-start space-x-3">
        <div
          class="p-1 bg-purple-50 text-purple-600 rounded-full mt-0.5 shrink-0"
        >
          <svg
            class="w-3 h-3"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"
            />
          </svg>
        </div>
        <div class="min-w-0 flex-1">
          <p class="text-slate-800 leading-relaxed">
            Admin Alex Morgan updated global security parameters: enforced
            mandatory 2FA for Recruiter Role tier.
          </p>
          <span class="text-[10px] text-slate-400 block mt-0.5"
            >3 hours ago &bull; Audit #SEC-109</span
          >
        </div>
      </div>
    </div>
  </div>
</template>
