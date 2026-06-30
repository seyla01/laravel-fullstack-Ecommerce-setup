<script setup>
const props = defineProps({
  size: {
    type: String,
    default: 'md'
  },
  text: {
    type: String,
    default: null
  }
})

const sizeClasses = {
  sm: 'h-6 w-6 border-2',
  md: 'h-12 w-12 border-b-2',
  lg: 'h-16 w-16 border-b-4'
}
</script>

<template>
  <div class="flex flex-col items-center justify-center">
    <div 
      :class="['animate-spin rounded-full border-gold', sizeClasses[size]]"
    ></div>
    <p v-if="text" class="mt-4 text-gray-600">{{ text }}</p>
  </div>
</template>
