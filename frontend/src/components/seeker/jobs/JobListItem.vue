<script setup>
defineProps({ job: Object })
</script>

<template>
  <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm hover:border-blue-300 transition-colors flex flex-col md:flex-row justify-between gap-4">
    <div class="flex items-start gap-4">
      <div :class="[job.logoBg, 'h-12 w-12 rounded-xl flex items-center justify-center font-bold text-base shrink-0']">
        {{ job.company.substring(0, 3) }}
      </div>
      
      <div>
        <div class="flex flex-wrap items-center gap-2">
          <span class="text-xs font-semibold text-slate-400">{{ job.company }}</span>
          <span v-if="job.badge" :class="[
            'text-[10px] font-bold uppercase tracking-wider px-1.5 py-0.5 rounded',
            job.badge.type === 'success' ? 'bg-emerald-50 text-emerald-700 border border-emerald-100' : '',
            job.badge.type === 'danger' ? 'bg-rose-50 text-rose-700 border border-rose-100' : '',
            job.badge.type === 'info' ? 'bg-blue-50 text-blue-700 border border-blue-100' : ''
          ]">
            {{ job.badge.text }}
          </span>
        </div>
        
        <h2 class="text-base font-bold text-slate-900 mt-1 hover:text-blue-600 cursor-pointer">{{ job.title }}</h2>
        
        <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-slate-500 mt-2">
          <span>📍 {{ job.location }}</span>
          <span>💵 {{ job.salary }}</span>
          <span>💼 {{ job.type }}</span>
        </div>

        <p class="text-xs mt-3 text-slate-400 bg-slate-50 px-2 py-1 rounded inline-block border border-slate-100" v-if="job.metaText">
          {{ job.metaText }}
        </p>
        
        <div v-if="job.alert" class="mt-2 text-xs font-semibold text-rose-600 flex items-center gap-1">
          ⏳ {{ job.alert }}
        </div>
      </div>
    </div>

    <!-- Action Cluster Buttons -->
    <div class="flex md:flex-col justify-end items-end gap-2 border-t md:border-t-0 border-slate-100 pt-3 md:pt-0">
      <div class="flex items-center gap-2 w-full md:w-auto">
        <button class="px-3 py-1.5 text-xs font-medium border border-slate-200 rounded-lg text-slate-600 hover:bg-slate-50">View Details</button>
        <button class="px-4 py-1.5 text-xs font-semibold text-white bg-blue-600 rounded-lg hover:bg-blue-700 whitespace-nowrap shadow-sm">Apply Now →</button>
      </div>
    </div>
  </div>
</template>
