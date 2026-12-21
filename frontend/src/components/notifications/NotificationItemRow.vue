<template>
  <div
    class="bg-white border rounded-xl p-4 shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-4 transition"
    :class="
      isUnread
        ? 'border-l-4 border-l-teal-500 border-slate-200'
        : 'border-slate-200'
    "
  >
    <div class="flex items-start gap-4 w-full">
      <!-- Notification icon -->
      <div
        class="p-2.5 border rounded-xl shrink-0 mt-0.5"
        :class="
          type === 'SECURITY'
            ? 'bg-rose-50 border-rose-100 text-rose-600'
            : 'bg-slate-50 border-slate-100 text-slate-500'
        "
      >
        <svg
          v-if="iconType === 'star'"
          xmlns="http://www.w3.org/2000/svg"
          class="h-5 w-5"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
          stroke-width="2"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"
          />
        </svg>

        <svg
          v-else-if="iconType === 'check'"
          xmlns="http://www.w3.org/2000/svg"
          class="h-5 w-5"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
          stroke-width="2"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
          />
        </svg>

        <svg
          v-else-if="iconType === 'shield'"
          xmlns="http://www.w3.org/2000/svg"
          class="h-5 w-5"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
          stroke-width="2"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            d="M12 15v2m0-6h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
          />
        </svg>

        <svg
          v-else
          xmlns="http://www.w3.org/2000/svg"
          class="h-5 w-5"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
          stroke-width="2"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 00-12 0v3.2a2 2 0 01-.6 1.4L4 17h5m2 4a2 2 0 002-2"
          />
        </svg>
      </div>

      <!-- Notification content -->
      <div class="space-y-1 w-full">
        <div class="flex flex-wrap items-center gap-x-2 gap-y-0.5 text-xs">
          <span
            class="font-black px-1.5 py-0.5 rounded text-[10px] tracking-wide uppercase"
            :class="
              type === 'SECURITY'
                ? 'bg-rose-100 text-rose-800'
                : 'bg-blue-50 text-blue-700'
            "
          >
            {{ typeLabel }}
          </span>

          <span class="text-slate-400 font-medium font-mono">
            • {{ time }}
          </span>

          <span
            v-if="isUnread"
            class="h-1.5 w-1.5 rounded-full bg-teal-500"
          ></span>
        </div>

        <h3 class="font-bold text-slate-900 text-base leading-snug">
          {{ title }}
        </h3>

        <p class="text-xs text-slate-500 leading-relaxed max-w-4xl">
          {{ description }}
        </p>
      </div>
    </div>

    <!-- Actions -->
    <div
      class="flex items-center gap-2 w-full md:w-auto shrink-0 justify-end pt-2 md:pt-0 border-t md:border-t-0 border-slate-100"
    >
      <button
        type="button"
        @click="$emit('open')"
        class="px-4 py-2 border border-slate-200 rounded-lg text-xs font-bold text-slate-800 bg-white hover:bg-slate-50 shadow-sm transition whitespace-nowrap"
      >
        {{ actionText || "View" }}
      </button>

      <button
        v-if="isUnread"
        type="button"
        title="Mark as read"
        aria-label="Mark notification as read"
        @click="$emit('mark-read')"
        class="p-2 text-slate-400 hover:text-teal-600 rounded-lg hover:bg-teal-50 transition shrink-0"
      >
        <svg
          xmlns="http://www.w3.org/2000/svg"
          class="h-4 w-4"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
          />
        </svg>
      </button>

      <button
        type="button"
        title="Delete notification"
        aria-label="Delete notification"
        @click="$emit('delete')"
        class="p-2 text-slate-400 hover:text-rose-600 rounded-lg hover:bg-rose-50 transition shrink-0"
      >
        <svg
          xmlns="http://www.w3.org/2000/svg"
          class="h-4 w-4"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-11V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
          />
        </svg>
      </button>
    </div>
  </div>
</template>

<script setup>
defineProps({
  type: {
    type: String,
    default: "GENERAL",
  },
  typeLabel: {
    type: String,
    default: "General",
  },
  time: {
    type: String,
    default: "",
  },
  isUnread: {
    type: Boolean,
    default: false,
  },
  title: {
    type: String,
    default: "Notification",
  },
  description: {
    type: String,
    default: "",
  },
  actionText: {
    type: String,
    default: "View",
  },
  iconType: {
    type: String,
    default: "bell",
  },
});

defineEmits(["open", "mark-read", "delete"]);
</script>
