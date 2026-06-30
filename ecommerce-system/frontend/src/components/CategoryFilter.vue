<script setup>
const props = defineProps({
  categories: {
    type: Array,
    default: () => []
  },
  selectedCategory: {
    type: [Number, String],
    default: null
  }
})

const emit = defineEmits(['select-category'])
</script>

<template>
  <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
    <h3 class="font-playfair text-lg font-semibold text-gray-900 mb-4">Categories</h3>
    <div class="space-y-1">
      <button
        @click="emit('select-category', null)"
        class="w-full text-left px-4 py-2.5 rounded-lg transition-all duration-200 text-sm font-medium"
        :class="selectedCategory === null 
          ? 'bg-gradient-to-r from-gold/10 to-gold/5 text-gold-600 border-l-2 border-gold' 
          : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50 border-l-2 border-transparent'"
      >
        All Fragrances
      </button>
      <button
        v-for="category in categories"
        :key="category.id"
        @click="emit('select-category', category.id)"
        class="w-full text-left px-4 py-2.5 rounded-lg transition-all duration-200 text-sm font-medium"
        :class="selectedCategory === category.id 
          ? 'bg-gradient-to-r from-gold/10 to-gold/5 text-gold-600 border-l-2 border-gold' 
          : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50 border-l-2 border-transparent'"
      >
        {{ category.name }}
      </button>
    </div>
  </div>
</template>
