<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useWishlistStore } from '../stores/wishlist'
import { useCartStore } from '../stores/cart'
import ProductCard from '../components/ProductCard.vue'
import Loading from '../components/Loading.vue'
import Mainlayout from '../layouts/Mainlayout.vue'

const router = useRouter()
const wishlistStore = useWishlistStore()
const cartStore = useCartStore()

const loading = ref(true)

const formatPrice = (price) => {
  return new Intl.NumberFormat('en-US', {
    style: 'currency',
    currency: 'USD'
  }).format(price)
}

const handleRemoveFromWishlist = async (wishlistId) => {
  try {
    await wishlistStore.removeFromWishlist(wishlistId)
  } catch (error) {
    console.error('Failed to remove from wishlist:', error)
  }
}

const handleAddToCart = async (productId) => {
  try {
    await cartStore.addToCart(productId, 1)
    alert('Added to cart!')
  } catch (error) {
    console.error('Failed to add to cart:', error)
  }
}

onMounted(async () => {
  await wishlistStore.fetchWishlist()
  loading.value = false
})
</script>

<template>
  <Mainlayout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
      <!-- Page Header -->
      <div class="mb-8">
        <h1 class="font-playfair text-4xl md:text-5xl text-gray-900 mb-4">
          Private Collection
        </h1>
        <p class="text-gray-600">
          Your curated selection of fragrances saved for later.
        </p>
      </div>

      <div v-if="loading" class="flex justify-center py-20">
        <Loading text="Loading your collection..." />
      </div>

      <div v-else-if="wishlistStore.items.length === 0" class="text-center py-20">
        <div class="mb-8">
          <svg class="w-24 h-24 mx-auto text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
          </svg>
        </div>
        <h2 class="font-playfair text-2xl text-gray-900 mb-4">Your collection is empty</h2>
        <p class="text-gray-600 mb-8">Start building your private collection by adding fragrances you love.</p>
        <router-link to="/products" class="btn-luxury">
          Explore Fragrances
        </router-link>
      </div>

      <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
        <div 
          v-for="item in wishlistStore.items" 
          :key="item.id"
          class="luxury-card bg-white rounded-lg overflow-hidden"
        >
          <!-- Product Image -->
          <div class="relative aspect-[3/4] overflow-hidden bg-gray-100">
            <img 
              :src="item.product?.image || '/placeholder-perfume.jpg'" 
              :alt="item.product?.name"
              class="w-full h-full object-cover"
            />
            
            <!-- Remove Button -->
            <button 
              @click="handleRemoveFromWishlist(item.id)"
              class="absolute top-3 right-3 w-8 h-8 bg-white rounded-full flex items-center justify-center shadow-md hover:bg-red-50 hover:text-red-500 transition-colors"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
              </svg>
            </button>
          </div>

          <!-- Product Info -->
          <div class="p-4">
            <p class="text-xs text-gold uppercase tracking-wider mb-1">
              {{ item.product?.category?.name || 'Fragrance' }}
            </p>
            <h3 class="font-playfair text-lg text-gray-900 mb-2">
              {{ item.product?.name }}
            </h3>
            <div class="flex items-center justify-between mb-3">
              <span class="font-semibold text-gray-900">
                {{ formatPrice(item.product?.price || 0) }}
              </span>
            </div>
            <button 
              @click="handleAddToCart(item.product?.id)"
              class="w-full btn-outline-luxury text-sm py-2"
            >
              Add to Cart
            </button>
          </div>
        </div>
      </div>
    </div>
  </Mainlayout>
</template>