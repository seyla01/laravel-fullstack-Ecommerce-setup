<script setup>
const props = defineProps({
  text: {
    type: String,
    default: 'Loading...',
  },
})
</script>

<template>
  <div class="flex flex-col items-center gap-4 py-16">
    <div class="relative w-10 h-10">
      <div class="absolute inset-0 border-2 border-gold/20 rounded-full"></div>
      <div class="absolute inset-0 border-2 border-transparent border-t-gold rounded-full animate-spin"></div>
    </div>
    <span class="text-sm text-gray-500 font-medium tracking-wide">{{ text }}</span>
  </div>
</template>

