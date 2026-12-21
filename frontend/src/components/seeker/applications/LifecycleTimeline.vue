<template>
  <div class="space-y-4">
    <div
      class="flex justify-between items-center border-b border-slate-200 pb-2"
    >
      <h3 class="text-xs font-black text-slate-900 uppercase tracking-wider">
        Application Lifecycle Progress
      </h3>
      <span
        class="text-[10px] font-bold text-slate-400 uppercase tracking-widest flex items-center"
      >
        <span
          class="w-1.5 h-1.5 rounded-full bg-blue-500 animate-pulse mr-1"
        ></span>
        Live ATS Sync
      </span>
    </div>

    <!-- Checklist Tracking Node Timeline Block Area Row Matrix -->
    <div
      class="bg-white border border-slate-200 rounded-xl p-6 relative overflow-hidden shadow-sm space-y-6"
    >
      <!-- Vertical connecting baseline wire trace -->
      <div class="absolute left-[37px] top-8 bottom-8 w-0.5 bg-slate-100"></div>

      <!-- Node step 1 -->
      <div class="flex items-start space-x-4 relative">
        <div
          class="w-6 h-6 rounded-full bg-blue-600 text-white flex items-center justify-center shrink-0 shadow-sm z-10 mt-0.5"
        >
          <svg
            class="w-3.5 h-3.5"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2.5"
              d="M5 13l4 4L19 7"
            />
          </svg>
        </div>
        <div
          class="flex-1 min-w-0 grid grid-cols-1 sm:grid-cols-4 gap-2 text-xs"
        >
          <div class="sm:col-span-3 space-y-0.5">
            <h4 class="font-black text-slate-900 text-sm">
              1. Application Submitted
            </h4>
            <p class="text-slate-500 font-normal leading-normal">
              Application form and resume snapshot
              <span
                class="font-mono text-slate-700 font-bold select-all bg-slate-100 px-1 rounded"
                >Alex_Rivera_Staff_Frontend_2024.pdf</span
              >
              were securely received through CareerBridge Applicant Gateway.
            </p>
          </div>
          <div
            class="text-right sm:text-right font-bold text-slate-400 text-[11px] self-start pt-0.5"
          >
            Oct 14, 2024 &bull; 10:24 AM EST
          </div>
        </div>
      </div>

      <!-- Node step 2 -->
      <div class="flex items-start space-x-4 relative">
        <div
          class="w-6 h-6 rounded-full bg-blue-600 text-white flex items-center justify-center shrink-0 shadow-sm z-10 mt-0.5"
        >
          <svg
            class="w-3.5 h-3.5"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2.5"
              d="M5 13l4 4L19 7"
            />
          </svg>
        </div>
        <div
          class="flex-1 min-w-0 grid grid-cols-1 sm:grid-cols-4 gap-2 text-xs"
        >
          <div class="sm:col-span-3 space-y-0.5">
            <h4 class="font-black text-slate-900 text-sm">
              2. Recruiter Screening & Verification
            </h4>
            <p class="text-slate-500 font-normal leading-normal">
              Talent Acquisition Partner (Sarah Jenkins) reviewed your GitHub
              contributions, design systems project showcases, and verified work
              authorization status.
            </p>
          </div>
          <div
            class="text-right sm:text-right font-bold text-slate-400 text-[11px] self-start pt-0.5"
          >
            Oct 18, 2024 &bull; 3:15 PM EST
          </div>
        </div>
      </div>

      <!-- Node step 3 -->
      <div class="flex items-start space-x-4 relative">
        <div
          class="w-6 h-6 rounded-full bg-blue-600 text-white flex items-center justify-center shrink-0 shadow-sm z-10 mt-0.5"
        >
          <svg
            class="w-3.5 h-3.5"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2.5"
              d="M5 13l4 4L19 7"
            />
          </svg>
        </div>
        <div
          class="flex-1 min-w-0 grid grid-cols-1 sm:grid-cols-4 gap-2 text-xs"
        >
          <div class="sm:col-span-3 space-y-0.5">
            <h4 class="font-black text-slate-900 text-sm">
              3. Engineering Leadership Shortlist
            </h4>
            <p class="text-slate-500 font-normal leading-normal">
              Hiring Manager (David Chen, Principal Lead) approved advancement
              into the technical interview stage based on strong TypeScript and
              full-stack fundamentals.
            </p>
          </div>
          <div
            class="text-right sm:text-right font-bold text-slate-400 text-[11px] self-start pt-0.5"
          >
            Oct 24, 2024 &bull; 11:30 AM EST
          </div>
        </div>
      </div>

      <!-- Node step 4 (Current Stage Indicator Box wrapper) -->
      <div
        class="flex items-start space-x-4 relative bg-blue-50/60 border border-blue-100 rounded-xl p-3 -mx-3"
      >
        <div
          class="w-6 h-6 rounded-full bg-emerald-600 text-white flex items-center justify-center shrink-0 shadow-sm z-10 mt-0.5 font-black text-[11px]"
        >
          4
        </div>
        <div
          class="flex-1 min-w-0 grid grid-cols-1 sm:grid-cols-4 gap-2 text-xs"
        >
          <div class="sm:col-span-3 space-y-1">
            <div class="flex items-center space-x-2">
              <h4 class="font-black text-slate-900 text-sm">
                4. Technical Interview Scheduled
              </h4>
              <span
                class="bg-blue-600 text-white text-[9px] font-black px-1.5 py-0.2 rounded uppercase tracking-wider"
                >Current Stage</span
              >
            </div>
            <p class="text-slate-600 font-bold leading-normal">
              Round 2 Technical Architecture & Code Review scheduled for
              Thursday, Nov 7 at 2:00 PM EST via Google Meet with David Chen and
              Sarah Jenkins.
            </p>
          </div>
          <div
            class="text-right sm:text-right font-bold text-blue-600 text-[11px] self-start pt-0.5"
          >
            Nov 02, 2024 &bull; 4:00 PM EST
          </div>
        </div>
      </div>

      <!-- Node step 5 -->
      <div class="flex items-start space-x-4 relative opacity-40">
        <div
          class="w-6 h-6 rounded-full bg-slate-200 text-slate-500 flex items-center justify-center shrink-0 shadow-sm z-10 mt-0.5 font-bold text-[11px]"
        >
          5
        </div>
        <div
          class="flex-1 min-w-0 grid grid-cols-1 sm:grid-cols-4 gap-2 text-xs"
        >
          <div class="sm:col-span-3 space-y-0.5">
            <h4 class="font-black text-slate-400 text-sm">
              5. Final Review & Offer Decision
            </h4>
            <p class="text-slate-400 font-normal leading-normal">
              Following the completion of your technical evaluation, the
              engineering committee will deliberate on compensation and formal
              offer terms.
            </p>
          </div>
          <div
            class="text-right sm:text-right font-bold text-slate-400 text-[11px] self-start pt-0.5"
          >
            Pending Evaluation
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
