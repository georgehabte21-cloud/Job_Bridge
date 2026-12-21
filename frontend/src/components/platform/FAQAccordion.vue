<script setup>
import { ref } from "vue";

const openIndex = ref(0); // Default first item open

const faqs = ref([
  {
    q: "Can I browse open jobs without creating a platform profile account?",
    a: "Yes, our core verified directory engine is completely public. You can filter roles, read compensation metrics, and analyze tech stack requirements immediately before choosing to register an account.",
  },
  {
    q: "Is there a cost associated with application tracking or profile hosting?",
    a: "No, all core candidate search tools, portfolio hosting fields, and real-time application tracking pipelines are entirely free for job seekers.",
  },
  {
    q: "How does CareerBridge protect my data privacy from my current employer?",
    a: "Our zero-trace profile rules allow you to mask specific corporate domains or hide your active search indicators entirely from target organizations.",
  },
]);
</script>

<template>
  <section class="space-y-8 max-w-4xl mx-auto">
    <div class="text-center space-y-1.5">
      <span
        class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block"
        >Common Inquiries</span
      >
      <h2 class="text-2xl font-bold text-slate-900">
        Frequently Asked Questions
      </h2>
    </div>

    <!-- Accordion Wrapper Matrix Rows -->
    <div class="space-y-2.5">
      <div
        v-for="(faq, index) in faqs"
        :key="index"
        class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm"
      >
        <!-- Toggle Bar Controller Trigger Button -->
        <button
          @click="openIndex = openIndex === index ? null : index"
          class="w-full p-4 text-left flex items-center justify-between text-xs font-bold text-slate-900 hover:bg-slate-50 transition-colors"
        >
          <span>{{ faq.q }}</span>
          <svg
            :class="[
              'w-4 h-4 text-slate-400 transition-transform duration-200',
              openIndex === index ? 'rotate-180' : '',
            ]"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M19 9l-7 7-7-7"
            />
          </svg>
        </button>

        <!-- Dynamic Expandable Narrative Body -->
        <div
          v-show="openIndex === index"
          class="px-4 pb-4 text-xs text-slate-500 leading-relaxed border-t border-slate-50 pt-2.5 bg-slate-50/50"
        >
          {{ faq.a }}
        </div>
      </div>
    </div>
  </section>
</template>
