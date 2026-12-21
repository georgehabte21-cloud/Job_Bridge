<template>
  <div
    class="text-center p-4 bg-white rounded-xl border border-gray-100 shadow-sm"
  >
    <div class="text-2xl font-bold text-blue-900">{{ value }}</div>
    <div class="text-xs text-gray-500 mt-1">{{ label }}</div>
  </div>
</template>

<script setup>
defineProps({
  value: String,
  label: String,
});
</script>
