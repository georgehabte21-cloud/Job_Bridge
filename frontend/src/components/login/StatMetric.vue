<template>
  <div>
    <div class="text-xl font-bold text-gray-900 md:text-2xl">{{ value }}</div>
    <div class="text-xs text-gray-500 mt-0.5 whitespace-nowrap">
      {{ label }}
    </div>
  </div>
</template>

<script setup>
defineProps({
  value: String,
  label: String,
});
</script>
