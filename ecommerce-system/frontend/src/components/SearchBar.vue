<script setup>
import { ref, watch } from 'vue'

const searchQuery = ref('')
const isFocused = ref(false)

const emit = defineEmits(['search'])

const handleSearch = () => {
  if (searchQuery.value.trim()) {
    emit('search', searchQuery.value)
  }
}

const handleClear = () => {
  searchQuery.value = ''
  emit('search', '')
}

watch(searchQuery, (newValue) => {
  if (!newValue.trim()) {
    emit('search', '')
  }
})
</script>

<template>
  <div class="relative group">
    <div 
      class="flex items-center w-full px-4 py-3 bg-white border border-gray-200 rounded-xl transition-all duration-200 shadow-sm"
      :class="isFocused ? 'border-gold ring-2 ring-gold/10 shadow-md' : 'hover:border-gray-300'"
    >
      <svg 
        class="w-5 h-5 mr-3 transition-colors duration-200"
        :class="isFocused ? 'text-gold' : 'text-gray-400'"
        fill="none" 
        stroke="currentColor" 
        viewBox="0 0 24 24"
      >
        <path 
          stroke-linecap="round" 
          stroke-linejoin="round" 
          stroke-width="2" 
          d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
        />
      </svg>
      <input
        v-model="searchQuery"
        type="text"
        placeholder="Search fragrances..."
        class="flex-1 bg-transparent border-none outline-none text-sm text-gray-900 placeholder-gray-400"
        @focus="isFocused = true"
        @blur="isFocused = false"
        @keypress.enter="handleSearch"
      />
      <button
        v-if="searchQuery"
        @click="handleClear"
        class="p-1 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-full transition-all"
      >
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
      </button>
    </div>
  </div>
</template>
