<script setup>
const props = defineProps({
  icon: {
    type: String,
    default: 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'
  },
  title: {
    type: String,
    default: 'No data found'
  },
  message: {
    type: String,
    default: 'No items to display'
  },
  actionText: {
    type: String,
    default: null
  },
  actionHandler: {
    type: Function,
    default: null
  }
})
</script>

<template>
  <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-12 text-center">
    <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="icon"/>
    </svg>
    <h3 class="text-lg font-medium text-gray-900 mb-2">{{ title }}</h3>
    <p class="text-gray-500 mb-4">{{ message }}</p>
    <button
      v-if="actionText && actionHandler"
      @click="actionHandler"
      class="px-4 py-2 bg-gold text-white rounded-lg hover:bg-amber-600 transition-colors"
    >
      {{ actionText }}
    </button>
  </div>
</template>
