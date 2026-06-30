<script setup>
import { ref, computed, watch } from 'vue'
import { getProducts, getCategories } from '../api/products'
import { useRoute, useRouter } from 'vue-router'

const route = useRoute()
const router = useRouter()

const searchQuery = ref('')
const products = ref([])
const categories = ref([])
const loading = ref(false)
const searchResults = ref([])
const selectedCategory = ref(null)

const performSearch = async () => {
  if (!searchQuery.value.trim()) {
    searchResults.value = []
    return
  }

  loading.value = true
  try {
    const response = await getProducts()
    const allProducts = response.data || []
    
    searchResults.value = allProducts.filter(product => {
      const matchesQuery = 
        product.name.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
        (product.description && product.description.toLowerCase().includes(searchQuery.value.toLowerCase()))
      
      const matchesCategory = !selectedCategory.value || product.category_id === selectedCategory.value
      
      return matchesQuery && matchesCategory
    })
  } catch (error) {
    console.error('Search error:', error)
  } finally {
    loading.value = false
  }
}

watch(searchQuery, (newQuery) => {
  if (newQuery.trim()) {
    performSearch()
  } else {
    searchResults.value = []
  }
})

watch(selectedCategory, () => {
  if (searchQuery.value.trim()) {
    performSearch()
  }
})

const initializeSearch = async () => {
  try {
    const categoriesResponse = await getCategories()
    categories.value = categoriesResponse.data || []
    
    if (route.query.q) {
      searchQuery.value = route.query.q
      await performSearch()
    }
  } catch (error) {
    console.error('Initialization error:', error)
  }
}

initializeSearch()
</script>

<template>
  <div class="min-h-screen bg-surface-50">
    <!-- Search Header -->
    <section class="bg-surface-900 text-surface-50 py-16 px-8">
      <div class="max-w-4xl mx-auto">
        <h1 class="font-playfair text-4xl md:text-5xl mb-6 text-center">Discover Your Scent</h1>
        
        <div class="relative">
          <input
            v-model="searchQuery"
            type="text"
            placeholder="Search fragrances, notes, or collections..."
            class="w-full px-6 py-4 pl-14 bg-surface-800 border border-surface-700 rounded-lg text-surface-50 placeholder-surface-400 focus:ring-2 focus:ring-gold-500 focus:border-transparent text-lg"
            @keyup.enter="performSearch"
          />
          <svg 
            class="absolute left-5 top-1/2 transform -translate-y-1/2 w-5 h-5 text-surface-400"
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
        </div>

        <!-- Category Filter -->
        <div class="mt-4 flex flex-wrap gap-2 justify-center">
          <button
            @click="selectedCategory = null"
            :class="[
              'px-4 py-2 rounded-full text-sm font-medium transition-colors',
              selectedCategory === null 
                ? 'bg-gold-600 text-surface-50' 
                : 'bg-surface-800 text-surface-300 hover:bg-surface-700'
            ]"
          >
            All Categories
          </button>
          <button
            v-for="category in categories"
            :key="category.id"
            @click="selectedCategory = category.id"
            :class="[
              'px-4 py-2 rounded-full text-sm font-medium transition-colors',
              selectedCategory === category.id 
                ? 'bg-gold-600 text-surface-50' 
                : 'bg-surface-800 text-surface-300 hover:bg-surface-700'
            ]"
          >
            {{ category.name }}
          </button>
        </div>
      </div>
    </section>

    <!-- Search Results -->
    <section class="py-16 px-8">
      <div class="max-w-7xl mx-auto">
        <!-- Loading State -->
        <div v-if="loading" class="text-center py-16">
          <div class="inline-block animate-spin rounded-full h-12 w-12 border-b-2 border-gold-600"></div>
          <p class="mt-4 text-surface-600">Searching fragrances...</p>
        </div>

        <!-- No Results -->
        <div v-else-if="searchQuery && searchResults.length === 0" class="text-center py-16">
          <div class="text-surface-400 mb-4">
            <svg 
              class="w-16 h-16 mx-auto" 
              fill="none" 
              stroke="currentColor" 
              viewBox="0 0 24 24"
            >
              <path 
                stroke-linecap="round" 
                stroke-linejoin="round" 
                stroke-width="1.5" 
                d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
              />
            </svg>
          </div>
          <h3 class="font-playfair text-2xl text-surface-900 mb-2">No fragrances found</h3>
          <p class="text-surface-600 mb-6">
            We couldn't find any fragrances matching "{{ searchQuery }}"
          </p>
          <p class="text-surface-500 text-sm">
            Try searching for different keywords or browse our 
            <router-link to="/fragrance-library" class="text-gold-600 hover:text-gold-700">
              complete collection
            </router-link>
          </p>
        </div>

        <!-- Initial State -->
        <div v-else-if="!searchQuery" class="text-center py-16">
          <div class="text-surface-400 mb-4">
            <svg 
              class="w-16 h-16 mx-auto" 
              fill="none" 
              stroke="currentColor" 
              viewBox="0 0 24 24"
            >
              <path 
                stroke-linecap="round" 
                stroke-linejoin="round" 
                stroke-width="1.5" 
                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
              />
            </svg>
          </div>
          <h3 class="font-playfair text-2xl text-surface-900 mb-2">Start your fragrance journey</h3>
          <p class="text-surface-600">
            Search for your perfect scent by name, notes, or collection
          </p>
        </div>

        <!-- Results Grid -->
        <div v-else>
          <div class="flex items-center justify-between mb-8">
            <p class="text-surface-600">
              Found {{ searchResults.length }} fragrance{{ searchResults.length !== 1 ? 's' : '' }} for "{{ searchQuery }}"
            </p>
            <button
              v-if="searchQuery"
              @click="searchQuery = ''; searchResults = []; selectedCategory = null"
              class="text-gold-600 hover:text-gold-700 font-medium text-sm"
            >
              Clear search
            </button>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            <router-link
              v-for="product in searchResults"
              :key="product.id"
              :to="`/product/${product.id}`"
              class="luxury-card bg-white rounded-lg overflow-hidden shadow-lg group"
            >
              <div class="aspect-square bg-surface-100 relative overflow-hidden">
                <div class="absolute inset-0 flex items-center justify-center">
                  <span class="text-surface-400">Product Image</span>
                </div>
                
                <!-- Badges -->
                <div class="absolute top-4 left-4 flex flex-col gap-2">
                  <span 
                    v-if="product.is_limited_edition"
                    class="px-3 py-1 bg-gold-600 text-white text-xs font-medium rounded-full"
                  >
                    Limited Edition
                  </span>
                  <span 
                    v-if="product.is_bestseller"
                    class="px-3 py-1 bg-surface-900 text-white text-xs font-medium rounded-full"
                  >
                    Bestseller
                  </span>
                  <span 
                    v-if="product.is_new_arrival"
                    class="px-3 py-1 bg-surface-600 text-white text-xs font-medium rounded-full"
                  >
                    New Arrival
                  </span>
                </div>
              </div>

              <div class="p-6">
                <div class="mb-3">
                  <span class="text-xs text-gold-600 font-medium uppercase tracking-wide">
                    {{ product.intensity }}
                  </span>
                </div>
                
                <h3 class="font-playfair text-xl text-surface-900 mb-2 group-hover:text-gold-600 transition-colors">
                  {{ product.name }}
                </h3>
                
                <p class="text-surface-600 text-sm mb-4 line-clamp-2">
                  {{ product.description }}
                </p>

                <div class="flex items-center justify-between">
                  <div>
                    <span class="text-gold-600 font-semibold text-lg">${{ product.price }}</span>
                    <span 
                      v-if="product.original_price && product.original_price > product.price"
                      class="text-surface-400 line-through text-sm ml-2"
                    >
                      ${{ product.original_price }}
                    </span>
                  </div>
                  
                  <span v-if="product.volume" class="text-xs text-surface-500">
                    {{ product.volume }}
                  </span>
                </div>
              </div>
            </router-link>
          </div>
        </div>
      </div>
    </section>
  </div>
</template>
