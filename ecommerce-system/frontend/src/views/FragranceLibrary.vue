<script setup>
import { ref, onMounted, computed } from 'vue'
import { getProducts, getCategories } from '../api/products'

const products = ref([])
const olfactoryFamilies = ref([])
const selectedFamily = ref(null)
const selectedIntensity = ref(null)
const searchQuery = ref('')
const loading = ref(true)

const intensityOptions = [
  { value: 'light', label: 'Light & Fresh' },
  { value: 'medium', label: 'Medium' },
  { value: 'strong', label: 'Bold & Intense' }
]

const fetchLibraryData = async () => {
  try {
    const [productsResponse, categoriesResponse] = await Promise.all([
      getProducts(),
      getCategories()
    ])
    products.value = productsResponse.data || []
    olfactoryFamilies.value = categoriesResponse.data || []
  } catch (error) {
    console.error('Error fetching library data:', error)
  } finally {
    loading.value = false
  }
}

const filteredProducts = computed(() => {
  return products.value.filter(product => {
    const matchesFamily = !selectedFamily.value || product.olfactory_family_id === selectedFamily.value
    const matchesIntensity = !selectedIntensity.value || product.intensity === selectedIntensity.value
    const matchesSearch = !searchQuery.value || 
      product.name.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
      (product.description && product.description.toLowerCase().includes(searchQuery.value.toLowerCase()))
    
    return matchesFamily && matchesIntensity && matchesSearch
  })
})

onMounted(fetchLibraryData)
</script>

<template>
  <div class="min-h-screen bg-surface-50">
    <!-- Header -->
    <section class="bg-surface-900 text-surface-50 py-16 px-8">
      <div class="max-w-7xl mx-auto">
        <h1 class="font-playfair text-5xl md:text-6xl mb-4">The Fragrance Library</h1>
        <p class="text-surface-300 text-lg max-w-2xl">
          Explore our complete collection of artisanal fragrances, organized by olfactory families 
          and intensity profiles to help you discover your perfect scent.
        </p>
      </div>
    </section>

    <!-- Filters -->
    <section class="bg-white border-b border-surface-200 py-8 px-8 sticky top-0 z-10">
      <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
          <!-- Search -->
          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-surface-700 mb-2">Search Fragrances</label>
            <input
              v-model="searchQuery"
              type="text"
              placeholder="Search by name or description..."
              class="w-full px-4 py-3 border border-surface-300 rounded-lg focus:ring-2 focus:ring-gold-500 focus:border-transparent"
            />
          </div>

          <!-- Olfactory Family Filter -->
          <div>
            <label class="block text-sm font-medium text-surface-700 mb-2">Olfactory Family</label>
            <select
              v-model="selectedFamily"
              class="w-full px-4 py-3 border border-surface-300 rounded-lg focus:ring-2 focus:ring-gold-500 focus:border-transparent"
            >
              <option :value="null">All Families</option>
              <option 
                v-for="family in olfactoryFamilies" 
                :key="family.id" 
                :value="family.id"
              >
                {{ family.name }}
              </option>
            </select>
          </div>

          <!-- Intensity Filter -->
          <div>
            <label class="block text-sm font-medium text-surface-700 mb-2">Intensity</label>
            <select
              v-model="selectedIntensity"
              class="w-full px-4 py-3 border border-surface-300 rounded-lg focus:ring-2 focus:ring-gold-500 focus:border-transparent"
            >
              <option :value="null">All Intensities</option>
              <option 
                v-for="option in intensityOptions" 
                :key="option.value" 
                :value="option.value"
              >
                {{ option.label }}
              </option>
            </select>
          </div>
        </div>
      </div>
    </section>

    <!-- Results -->
    <section class="py-16 px-8">
      <div class="max-w-7xl mx-auto">
        <div v-if="loading" class="text-center py-16">
          <div class="inline-block animate-spin rounded-full h-12 w-12 border-b-2 border-gold-600"></div>
          <p class="mt-4 text-surface-600">Loading fragrances...</p>
        </div>

        <div v-else-if="filteredProducts.length === 0" class="text-center py-16">
          <p class="text-surface-600 text-lg">No fragrances match your criteria.</p>
          <button 
            @click="selectedFamily = null; selectedIntensity = null; searchQuery = ''"
            class="mt-4 text-gold-600 hover:text-gold-700 font-medium"
          >
            Clear all filters
          </button>
        </div>

        <div v-else>
          <p class="text-surface-600 mb-8">
            Showing {{ filteredProducts.length }} fragrance{{ filteredProducts.length !== 1 ? 's' : '' }}
          </p>

          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            <router-link
              v-for="product in filteredProducts"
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
