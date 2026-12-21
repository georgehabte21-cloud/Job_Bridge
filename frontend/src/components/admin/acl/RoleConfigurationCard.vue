<template>
  <div
    class="bg-white border rounded-xl p-5 shadow-sm space-y-4 transition cursor-pointer relative"
    :class="
      isSelected
        ? 'border-2 border-blue-600 ring-4 ring-blue-500/10'
        : 'border-slate-200 hover:border-slate-300'
    "
    @click="emit('select')"
  >
    <!-- Card Head -->
    <div class="flex items-start justify-between gap-4">
      <div class="flex gap-3">
        <div
          class="p-2.5 border rounded-xl text-white"
          :class="
            protectedStatus
              ? 'bg-slate-900 border-slate-800'
              : 'bg-teal-700 border-teal-600'
          "
        >
          <svg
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
        </div>

        <div>
          <div class="flex flex-wrap items-center gap-2">
            <h3 class="font-bold text-slate-900 text-base leading-tight">
              {{ title }}
            </h3>

            <span
              v-if="protectedStatus"
              class="bg-slate-100 text-slate-700 border border-slate-200 text-[9px] uppercase tracking-wider font-extrabold px-1.5 py-0.5 rounded flex items-center gap-1"
            >
              <svg class="h-2.5 w-2.5" fill="currentColor" viewBox="0 0 20 20">
                <path
                  fill-rule="evenodd"
                  d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z"
                  clip-rule="evenodd"
                />
              </svg>
              System Protected
            </span>

            <span
              v-else
              class="bg-teal-50 border border-teal-200 text-teal-700 text-[9px] uppercase tracking-wide font-black px-1.5 py-0.5 rounded flex items-center gap-0.5"
            >
              Active Tier
            </span>
          </div>

          <span class="block text-[11px] font-mono text-slate-400 mt-0.5">
            slug: {{ slug }}
          </span>
        </div>
      </div>

      <!-- Selection Indicator -->
      <div
        v-if="isSelected"
        class="bg-blue-600 text-white rounded-full p-0.5 shadow-sm"
      >
        <svg
          xmlns="http://www.w3.org/2000/svg"
          class="h-3 w-3"
          viewBox="0 0 20 20"
          fill="currentColor"
        >
          <path
            fill-rule="evenodd"
            d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
            clip-rule="evenodd"
          />
        </svg>
      </div>
    </div>

    <!-- Description -->
    <p class="text-xs text-slate-500 leading-relaxed pl-1">
      {{ description || "No description provided." }}
    </p>

    <!-- Metrics -->
    <div
      class="grid grid-cols-3 gap-3 bg-slate-50 border border-slate-100 p-3 rounded-xl text-center text-xs"
    >
      <div>
        <span
          class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider"
        >
          Users Assigned
        </span>
        <span class="block font-bold text-slate-800 mt-0.5">
          {{ usersCount }}
        </span>
      </div>

      <div class="border-x border-slate-200/60">
        <span
          class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider"
        >
          Permissions
        </span>
        <span class="block font-bold text-blue-700 mt-0.5">
          {{ permsText }}
        </span>
      </div>

      <div>
        <span
          class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider"
        >
          Protection Level
        </span>
        <span class="block font-bold text-slate-700 mt-0.5">
          {{ tier }}
        </span>
      </div>
    </div>

    <!-- Actions -->
    <div
      class="flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 pt-3 text-[11px] font-bold"
    >
      <div class="flex flex-wrap items-center gap-3">
        <!-- View Details -->
        <button
          type="button"
          class="text-blue-700 hover:text-blue-900 transition flex items-center gap-1"
          @click.stop="emit('select')"
        >
          <svg
            class="h-3.5 w-3.5"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
            />
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"
            />
          </svg>
          View Details
        </button>

        <!-- Edit Role -->
        <button
          type="button"
          :disabled="protectedStatus"
          class="text-slate-600 hover:text-slate-800 disabled:opacity-40 disabled:cursor-not-allowed transition flex items-center gap-1"
          @click.stop="emit('edit')"
        >
          <svg
            class="h-3.5 w-3.5"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
            />
          </svg>
          Edit Role
        </button>

        <!-- Manage Permissions -->
        <button
          type="button"
          class="text-slate-600 hover:text-slate-800 transition flex items-center gap-1"
          @click.stop="emit('manage-permissions')"
        >
          <svg
            class="h-3.5 w-3.5"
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
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
            />
          </svg>
          Manage Permissions
        </button>
      </div>

      <!-- Delete Role -->
      <button
        type="button"
        :disabled="protectedStatus"
        class="text-rose-600 hover:text-rose-800 disabled:opacity-30 disabled:cursor-not-allowed transition flex items-center gap-1.5"
        @click.stop="emit('delete')"
      >
        <svg
          class="h-3.5 w-3.5"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
          />
        </svg>
        Delete Role
      </button>
    </div>
  </div>
</template>

<script setup>
defineProps({
  title: {
    type: String,
    default: "",
  },
  slug: {
    type: String,
    default: "",
  },
  description: {
    type: String,
    default: "",
  },
  usersCount: {
    type: [String, Number],
    default: 0,
  },
  permsText: {
    type: [String, Number],
    default: 0,
  },
  tier: {
    type: String,
    default: "Standard",
  },
  enforcement: {
    type: String,
    default: "",
  },
  protectedStatus: {
    type: Boolean,
    default: false,
  },
  isSelected: {
    type: Boolean,
    default: false,
  },
});

const emit = defineEmits(["select", "edit", "manage-permissions", "delete"]);
</script>
