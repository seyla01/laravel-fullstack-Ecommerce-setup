<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuth } from '../composables/useAuth'
import { addToWishlist, removeFromWishlist } from '../api/wishlist'
import { addToCart } from '../api/cart'

const props = defineProps({
  product: {
    type: Object,
    required: true,
  },
})

const emit = defineEmits(['wishlist-changed', 'cart-changed'])

const router = useRouter()
const { isLoggedIn } = useAuth()

const isWishlisted = ref(props.product.is_wishlisted || false)
const isBusy = ref(false)
const imageLoaded = ref(false)

const goToDetail = () => {
  router.push(`/products/${props.product.id}`)
}

const toggleWishlist = async () => {
  if (!isLoggedIn.value) {
    router.push('/login')
    return
  }
  isBusy.value = true
  try {
    if (isWishlisted.value) {
      await removeFromWishlist(props.product.id)
    } else {
      await addToWishlist(props.product.id)
    }
    isWishlisted.value = !isWishlisted.value
    emit('wishlist-changed', props.product.id)
  } catch (error) {
    console.error('Wishlist update failed:', error)
  } finally {
    isBusy.value = false
  }
}

const handleAddToCart = async () => {
  if (!isLoggedIn.value) {
    router.push('/login')
    return
  }
  isBusy.value = true
  try {
    await addToCart(props.product.id, 1)
    emit('cart-changed', props.product.id)
  } catch (error) {
    console.error('Add to cart failed:', error)
  } finally {
    isBusy.value = false
  }
}
</script>

<template>
  <div class="group bg-white rounded-xl border border-gray-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col overflow-hidden">
    <!-- Image container -->
    <div 
      class="relative aspect-square overflow-hidden bg-gradient-to-br from-[#FAF8F5] to-[#F5F0EB] cursor-pointer" 
      @click="goToDetail"
    >
      <!-- Loading shimmer -->
      <div v-if="!imageLoaded" class="absolute inset-0 shimmer"></div>

      <img
        v-if="product.image"
        :src="product.image"
        :alt="product.name"
        @load="imageLoaded = true"
        class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-out"
        :class="imageLoaded ? 'opacity-100' : 'opacity-0'"
      />
      <div v-else class="w-full h-full flex items-center justify-center text-gray-300 text-sm">
        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
        </svg>
      </div>

      <!-- Wishlist button -->
      <button
        @click.stop="toggleWishlist"
        :disabled="isBusy"
        class="absolute top-3 right-3 w-9 h-9 rounded-full bg-white/80 backdrop-blur-sm flex items-center justify-center transition-all duration-200 shadow-sm hover:shadow-md"
        :class="isWishlisted ? 'text-red-500 scale-110' : 'text-gray-400 hover:text-red-400 hover:scale-110'"
        :title="isWishlisted ? 'Remove from wishlist' : 'Add to wishlist'"
      >
        <svg class="w-5 h-5" :fill="isWishlisted ? 'currentColor' : 'none'" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
        </svg>
      </button>

      <!-- Badges -->
      <div class="absolute top-3 left-3 flex flex-col gap-1.5">
        <span v-if="product.is_limited_edition" class="px-2.5 py-1 bg-amber-50/90 backdrop-blur-sm text-amber-700 border border-amber-200 rounded-full text-[10px] font-semibold uppercase tracking-wider">
          Limited
        </span>
        <span v-if="product.is_bestseller" class="px-2.5 py-1 bg-surface-900/80 backdrop-blur-sm text-white rounded-full text-[10px] font-semibold uppercase tracking-wider">
          Best Seller
        </span>
        <span v-if="product.is_new_arrival" class="px-2.5 py-1 bg-gold/80 backdrop-blur-sm text-white rounded-full text-[10px] font-semibold uppercase tracking-wider">
          New
        </span>
      </div>
    </div>

    <div class="p-5 flex flex-col flex-1">
      <h3 
        @click="goToDetail" 
        class="font-playfair text-lg text-gray-900 mb-1.5 cursor-pointer hover:text-gold transition-colors line-clamp-1"
      >
        {{ product.name }}
      </h3>
      
      <p class="text-gray-400 text-xs mb-1 uppercase tracking-wider">
        {{ product.intensity || 'Eau de Parfum' }}
      </p>

      <p class="text-gray-500 text-sm mb-4 line-clamp-2 leading-relaxed">{{ product.description || product.short_description }}</p>

      <div class="mt-auto flex items-center justify-between">
        <div class="flex items-baseline gap-2">
          <span class="text-lg font-bold text-gray-900">${{ product.price }}</span>
          <span 
            v-if="product.original_price && product.original_price > product.price"
            class="text-xs text-gray-400 line-through"
          >
            ${{ product.original_price }}
          </span>
        </div>
        <button
          @click="handleAddToCart"
          :disabled="isBusy"
          class="text-sm px-4 py-2.5 border border-gold/30 text-gold rounded-lg hover:bg-gold hover:text-white hover:border-gold hover:shadow-lg hover:shadow-gold/20 active:scale-95 transition-all duration-200 disabled:opacity-50"
        >
          Add to Cart
        </button>
      </div>
    </div>
  </div>
</template>
