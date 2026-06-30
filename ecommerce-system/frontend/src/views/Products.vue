<script setup>
import { ref, onMounted, computed, watch } from 'vue'
import { getProducts, getCategories } from '../api/products'
import ProductCard from '../components/ProductCard.vue'
import CategoryFilter from '../components/CategoryFilter.vue'
import SearchBar from '../components/SearchBar.vue'
import Loading from '../components/Loading.vue'
import Mainlayout from '../layouts/Mainlayout.vue'

const products = ref([])
const categories = ref([])
const selectedCategory = ref(null)
const searchQuery = ref('')
const priceRange = ref({ min: 0, max: 1000 })
const sortBy = ref('newest')
const currentPage = ref(1)
const perPage = ref(12)
const loading = ref(true)
const totalProducts = ref(0)

const filteredProducts = computed(() => {
  let filtered = [...products.value]

  // Category filter
  if (selectedCategory.value) {
    filtered = filtered.filter(product => product.category_id === selectedCategory.value)
  }

  // Search filter
  if (searchQuery.value) {
    const query = searchQuery.value.toLowerCase()
    filtered = filtered.filter(product => 
      product.name.toLowerCase().includes(query) ||
      product.description?.toLowerCase().includes(query) ||
      product.notes?.some(note => note.toLowerCase().includes(query))
    )
  }

  // Price filter
  filtered = filtered.filter(product => {
    const price = product.price || 0
    return price >= priceRange.value.min && price <= priceRange.value.max
  })

  // Sorting
  switch (sortBy.value) {
    case 'price-low':
      filtered.sort((a, b) => (a.price || 0) - (b.price || 0))
      break
    case 'price-high':
      filtered.sort((a, b) => (b.price || 0) - (a.price || 0))
      break
    case 'newest':
      filtered.sort((a, b) => new Date(b.created_at || 0) - new Date(a.created_at || 0))
      break
    case 'bestseller':
      filtered.sort((a, b) => (b.is_bestseller ? 1 : 0) - (a.is_bestseller ? 1 : 0))
      break
    default:
      break
  }

  totalProducts.value = filtered.length
  return filtered
})

const paginatedProducts = computed(() => {
  const start = (currentPage.value - 1) * perPage.value
  const end = start + perPage.value
  return filteredProducts.value.slice(start, end)
})

const totalPages = computed(() => {
  return Math.ceil(filteredProducts.value.length / perPage.value)
})

const fetchProducts = async () => {
  try {
    const response = await getProducts()
    products.value = response.data.data || response.data || []
  } catch (error) {
    console.error('Failed to fetch products:', error)
  }
}

const fetchCategories = async () => {
  try {
    const response = await getCategories()
    categories.value = response.data.data || response.data || []
  } catch (error) {
    console.error('Failed to fetch categories:', error)
  }
}

const handleCategorySelect = (categoryId) => {
  selectedCategory.value = categoryId
  currentPage.value = 1
}

const handleSearch = (query) => {
  searchQuery.value = query
  currentPage.value = 1
}

const handlePriceChange = (min, max) => {
  priceRange.value = { min, max }
  currentPage.value = 1
}

const handleSortChange = (value) => {
  sortBy.value = value
  currentPage.value = 1
}

const handlePageChange = (page) => {
  currentPage.value = page
  window.scrollTo({ top: 0, behavior: 'smooth' })
}

const handlePerPageChange = (value) => {
  perPage.value = value
  currentPage.value = 1
}

// Reset to page 1 when filters change
watch([selectedCategory, searchQuery, priceRange, sortBy], () => {
  currentPage.value = 1
})

onMounted(async () => {
  loading.value = true
  await Promise.all([fetchProducts(), fetchCategories()])
  loading.value = false
})
</script>

<template>
  <Mainlayout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
      <!-- Page Header -->
      <div class="text-center mb-12">
        <span class="inline-block text-xs uppercase tracking-[0.25em] text-gold font-semibold mb-3">The Collection</span>
        <h1 class="font-playfair text-4xl md:text-5xl text-gray-900 mb-4">
          Our Fragrances
        </h1>
        <p class="text-gray-500 max-w-2xl mx-auto">
          Discover our exquisite range of luxury fragrances, crafted with the finest ingredients from around the world.
        </p>
      </div>

      <!-- Search Bar -->
      <div class="max-w-xl mx-auto mb-12">
        <SearchBar @search="handleSearch" />
      </div>

      <div class="flex flex-col lg:flex-row gap-8">
        <!-- Sidebar Filters -->
        <div class="lg:w-72 flex-shrink-0">
          <div class="sticky top-28 space-y-6">
            <CategoryFilter 
              :categories="categories"
              :selected-category="selectedCategory"
              @select-category="handleCategorySelect"
            />

            <!-- Price Filter -->
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
              <h3 class="font-playfair text-lg text-gray-900 mb-4">Price Range</h3>
              <div class="space-y-4">
                <div>
                  <label class="text-sm text-gray-500 mb-1.5 block">Min Price</label>
                  <input 
                    type="number" 
                    v-model.number="priceRange.min"
                    @change="handlePriceChange(priceRange.min, priceRange.max)"
                    class="w-full input-luxury"
                    placeholder="0"
                  />
                </div>
                <div>
                  <label class="text-sm text-gray-500 mb-1.5 block">Max Price</label>
                  <input 
                    type="number" 
                    v-model.number="priceRange.max"
                    @change="handlePriceChange(priceRange.min, priceRange.max)"
                    class="w-full input-luxury"
                    placeholder="1000"
                  />
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Products Grid -->
        <div class="flex-1 min-w-0">
          <!-- Results Count & Sorting -->
          <div class="mb-8 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 bg-white rounded-xl border border-gray-100 shadow-sm p-4">
            <p class="text-sm text-gray-600">
              <span class="font-semibold text-gray-900">{{ totalProducts }}</span> fragrance{{ totalProducts !== 1 ? 's' : '' }} found
            </p>
            <div class="flex items-center gap-3">
              <label class="text-sm text-gray-500">Sort by:</label>
              <select 
                v-model="sortBy"
                @change="handleSortChange(sortBy)"
                class="text-sm border border-gray-200 rounded-lg px-3 py-2 bg-white focus:border-gold focus:ring-2 focus:ring-gold/10 transition-all"
              >
                <option value="newest">Newest</option>
                <option value="price-low">Price: Low to High</option>
                <option value="price-high">Price: High to Low</option>
                <option value="bestseller">Bestsellers</option>
              </select>
            </div>
          </div>

          <!-- Loading State -->
          <div v-if="loading" class="flex justify-center py-20">
            <Loading text="Loading fragrances..." />
          </div>

          <!-- Empty State -->
          <div v-else-if="paginatedProducts.length === 0" class="text-center py-20 bg-white rounded-xl border border-gray-100 shadow-sm">
            <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <p class="text-gray-500 text-lg mb-2">No fragrances found</p>
            <p class="text-gray-400 text-sm mb-6">Try adjusting your filters or search query.</p>
            <button 
              @click="handleCategorySelect(null); searchQuery = ''; priceRange = { min: 0, max: 1000 }"
              class="btn-luxury text-sm"
            >
              Clear Filters
            </button>
          </div>

          <!-- Products Grid -->
          <div v-else class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
            <ProductCard 
              v-for="product in paginatedProducts"
              :key="product.id"
              :product="product"
            />
          </div>

          <!-- Pagination -->
          <div v-if="totalPages > 1" class="mt-12 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-2">
              <label class="text-sm text-gray-500">Show:</label>
              <select 
                v-model.number="perPage"
                @change="handlePerPageChange(perPage)"
                class="text-sm border border-gray-200 rounded-lg px-3 py-2 bg-white focus:border-gold focus:ring-2 focus:ring-gold/10 transition-all"
              >
                <option :value="12">12</option>
                <option :value="24">24</option>
                <option :value="48">48</option>
              </select>
              <span class="text-sm text-gray-500">per page</span>
            </div>

            <div class="flex items-center gap-1.5">
              <button 
                @click="handlePageChange(currentPage - 1)"
                :disabled="currentPage === 1"
                class="w-10 h-10 border border-gray-200 rounded-xl flex items-center justify-center hover:border-gold hover:text-gold hover:bg-gold/5 transition-all disabled:opacity-40 disabled:cursor-not-allowed disabled:hover:border-gray-200 disabled:hover:text-gray-400 disabled:hover:bg-transparent"
              >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
              </button>

              <button 
                v-for="page in totalPages"
                :key="page"
                @click="handlePageChange(page)"
                class="w-10 h-10 rounded-xl flex items-center justify-center text-sm font-medium transition-all"
                :class="currentPage === page 
                  ? 'bg-gradient-to-br from-gold to-amber-500 text-white shadow-md shadow-gold/20' 
                  : 'border border-gray-200 text-gray-600 hover:border-gold hover:text-gold'"
              >
                {{ page }}
              </button>

              <button 
                @click="handlePageChange(currentPage + 1)"
                :disabled="currentPage === totalPages"
                class="w-10 h-10 border border-gray-200 rounded-xl flex items-center justify-center hover:border-gold hover:text-gold hover:bg-gold/5 transition-all disabled:opacity-40 disabled:cursor-not-allowed disabled:hover:border-gray-200 disabled:hover:text-gray-400 disabled:hover:bg-transparent"
              >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </Mainlayout>
</template>