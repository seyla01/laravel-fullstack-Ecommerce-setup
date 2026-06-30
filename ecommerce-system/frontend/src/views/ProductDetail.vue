<script setup>
import { ref, onMounted, computed } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { getProductById, getProducts } from '../api/products'
import { useCartStore } from '../stores/cart'
import { useWishlistStore } from '../stores/wishlist'
import ProductCard from '../components/ProductCard.vue'
import Loading from '../components/Loading.vue'
import Mainlayout from '../layouts/Mainlayout.vue'

const route = useRoute()
const router = useRouter()
const cartStore = useCartStore()
const wishlistStore = useWishlistStore()

const product = ref(null)
const relatedProducts = ref([])
const loading = ref(true)
const quantity = ref(1)
const selectedImage = ref(0)
const reviews = ref([
  { id: 1, user: 'Alexandra M.', rating: 5, comment: 'The most exquisite fragrance I\'ve ever worn. The complexity and longevity are unmatched.', date: '2024-01-15' },
  { id: 2, user: 'James W.', rating: 5, comment: 'Exceptional quality and attention to detail. Worth every penny.', date: '2024-01-10' },
  { id: 3, user: 'Sophie L.', rating: 4, comment: 'A truly transformative experience. The fragrance evolves beautifully throughout the day.', date: '2024-01-05' }
])

const isInWishlist = computed(() => {
  return product.value ? wishlistStore.isInWishlist(product.value.id) : false
})

const averageRating = computed(() => {
  if (!reviews.value.length) return 0
  const sum = reviews.value.reduce((acc, review) => acc + review.rating, 0)
  return (sum / reviews.value.length).toFixed(1)
})

const productImages = computed(() => {
  if (!product.value) return []
  return [
    product.value.image || '/placeholder-perfume.jpg',
    ...(product.value.gallery || [])
  ]
})

const formatPrice = (price) => {
  return new Intl.NumberFormat('en-US', {
    style: 'currency',
    currency: 'USD'
  }).format(price)
}

const fetchProduct = async () => {
  try {
    const response = await getProductById(route.params.id)
    product.value = response.data
    if (product.value.image) {
      selectedImage.value = 0
    }
  } catch (error) {
    console.error('Failed to fetch product:', error)
  } finally {
    loading.value = false
  }
}

const fetchRelatedProducts = async () => {
  try {
    const response = await getProducts()
    const allProducts = response.data.data || response.data || []
    relatedProducts.value = allProducts
      .filter(p => p.id !== product.value?.id && p.category_id === product.value?.category_id)
      .slice(0, 4)
  } catch (error) {
    console.error('Failed to fetch related products:', error)
  }
}

const handleAddToCart = async () => {
  try {
    await cartStore.addToCart(product.value.id, quantity.value)
    alert('Added to cart!')
  } catch (error) {
    console.error('Failed to add to cart:', error)
  }
}

const handleToggleWishlist = async () => {
  try {
    await wishlistStore.toggleWishlist(product.value.id)
  } catch (error) {
    console.error('Failed to toggle wishlist:', error)
  }
}

const handleQuantityChange = (delta) => {
  const newQuantity = quantity.value + delta
  if (newQuantity >= 1 && newQuantity <= (product.value?.stock || 10)) {
    quantity.value = newQuantity
  }
}

const handleImageSelect = (index) => {
  selectedImage.value = index
}

onMounted(async () => {
  await fetchProduct()
  if (product.value) {
    await fetchRelatedProducts()
  }
})
</script>

<template>
  <Mainlayout>
    <div v-if="loading" class="flex justify-center py-20">
      <Loading text="Loading fragrance details..." />
    </div>

    <div v-else-if="product" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
      <!-- Breadcrumb -->
      <nav class="mb-8 text-sm">
        <router-link to="/" class="text-gray-500 hover:text-gold">Home</router-link>
        <span class="mx-2 text-gray-400">/</span>
        <router-link to="/products" class="text-gray-500 hover:text-gold">Products</router-link>
        <span class="mx-2 text-gray-400">/</span>
        <span class="text-gray-900">{{ product.name }}</span>
      </nav>

      <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
        <!-- Product Image Gallery -->
        <div class="space-y-4">
          <!-- Main Image -->
          <div class="aspect-square bg-gray-100 rounded-lg overflow-hidden luxury-card">
            <img 
              :src="productImages[selectedImage]" 
              :alt="product.name"
              class="w-full h-full object-cover transition-all duration-300"
            />
          </div>
          
          <!-- Thumbnail Gallery -->
          <div v-if="productImages.length > 1" class="flex gap-3 overflow-x-auto pb-2">
            <button 
              v-for="(image, index) in productImages"
              :key="index"
              @click="handleImageSelect(index)"
              class="flex-shrink-0 w-20 h-20 rounded-lg overflow-hidden border-2 transition-all"
              :class="selectedImage === index ? 'border-gold' : 'border-gray-200 hover:border-gold'"
            >
              <img 
                :src="image" 
                :alt="`${product.name} - Image ${index + 1}`"
                class="w-full h-full object-cover"
              />
            </button>
          </div>
          
          <!-- Badges -->
          <div class="flex gap-2">
            <span v-if="product.is_limited_edition" class="badge-limited">Limited Edition</span>
            <span v-if="product.is_new_arrival" class="badge-luxury">New Arrival</span>
            <span v-if="product.is_bestseller" class="bg-black text-white px-3 py-1 rounded-full text-xs font-semibold">Bestseller</span>
          </div>
        </div>

        <!-- Product Info -->
        <div class="space-y-6">
          <!-- Category -->
          <p class="text-sm text-gold uppercase tracking-wider">
            {{ product.category?.name || 'Fragrance' }}
          </p>

          <!-- Name & Rating -->
          <div>
            <h1 class="font-playfair text-4xl md:text-5xl text-gray-900 mb-3">
              {{ product.name }}
            </h1>
            <div class="flex items-center gap-3">
              <div class="flex text-gold">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
              </div>
              <span class="text-gray-600">{{ averageRating }} ({{ reviews.length }} reviews)</span>
            </div>
          </div>

          <!-- Price -->
          <div class="flex items-center gap-3">
            <span class="text-3xl font-bold text-gray-900">
              {{ formatPrice(product.price) }}
            </span>
            <span 
              v-if="product.original_price && product.original_price > product.price"
              class="text-xl text-gray-500 line-through"
            >
              {{ formatPrice(product.original_price) }}
            </span>
          </div>

          <!-- Description -->
          <p class="text-gray-600 leading-relaxed">
            {{ product.description }}
          </p>

          <!-- Fragrance Notes -->
          <div v-if="product.notes && product.notes.length" class="space-y-3">
            <h3 class="font-playfair text-lg text-gray-900">Fragrance Notes</h3>
            <div class="flex flex-wrap gap-2">
              <span 
                v-for="(note, index) in product.notes" 
                :key="index"
                class="px-3 py-1 bg-gold/10 text-gold rounded-full text-sm"
              >
                {{ note }}
              </span>
            </div>
          </div>

          <!-- Fragrance Details -->
          <div class="grid grid-cols-2 gap-4 py-6 border-t border-b border-gray-200">
            <div>
              <p class="text-sm text-gray-500">Intensity</p>
              <p class="font-medium text-gray-900">{{ product.intensity || 'Medium' }}</p>
            </div>
            <div>
              <p class="text-sm text-gray-500">Volume</p>
              <p class="font-medium text-gray-900">{{ product.volume || '100ml' }}</p>
            </div>
            <div>
              <p class="text-sm text-gray-500">Longevity</p>
              <p class="font-medium text-gray-900">{{ product.longevity || '8 hours' }}</p>
            </div>
            <div>
              <p class="text-sm text-gray-500">Sillage</p>
              <p class="font-medium text-gray-900">{{ product.sillage || 'Moderate' }}</p>
            </div>
          </div>

          <!-- Story -->
          <div v-if="product.story" class="space-y-3">
            <h3 class="font-playfair text-lg text-gray-900">The Story</h3>
            <p class="text-gray-600 leading-relaxed italic">
              {{ product.story }}
            </p>
          </div>

          <!-- Quantity Selector -->
          <div class="space-y-3">
            <label class="text-sm font-medium text-gray-700">Quantity</label>
            <div class="flex items-center gap-3">
              <button 
                @click="handleQuantityChange(-1)"
                class="w-10 h-10 border border-gray-300 rounded flex items-center justify-center hover:border-gold hover:text-gold transition-colors"
              >
                -
              </button>
              <span class="w-12 text-center font-medium">{{ quantity }}</span>
              <button 
                @click="handleQuantityChange(1)"
                class="w-10 h-10 border border-gray-300 rounded flex items-center justify-center hover:border-gold hover:text-gold transition-colors"
              >
                +
              </button>
            </div>
          </div>

          <!-- Action Buttons -->
          <div class="flex gap-4">
            <button 
              @click="handleAddToCart"
              class="flex-1 btn-luxury"
            >
              Add to Cart
            </button>
            <button 
              @click="handleToggleWishlist"
              class="w-14 h-14 border border-gray-300 rounded flex items-center justify-center hover:border-gold hover:text-gold transition-colors"
              :class="isInWishlist ? 'text-gold border-gold' : 'text-gray-700'"
            >
              <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                <path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
              </svg>
            </button>
          </div>

          <!-- Stock Info -->
          <p class="text-sm text-gray-500">
            {{ product.stock || 10 }} items in stock
          </p>
        </div>
      </div>

      <!-- Reviews Section -->
      <section class="mt-24">
        <h2 class="font-playfair text-3xl text-gray-900 mb-8">Customer Reviews</h2>
        <div class="space-y-6">
          <div 
            v-for="review in reviews" 
            :key="review.id"
            class="luxury-card bg-[#FAF8F5] p-6"
          >
            <div class="flex items-start justify-between mb-4">
              <div>
                <div class="flex items-center gap-3 mb-2">
                  <div class="w-12 h-12 bg-gray-300 rounded-full"></div>
                  <div>
                    <p class="font-semibold text-gray-900">{{ review.user }}</p>
                    <p class="text-sm text-gray-500">{{ review.date }}</p>
                  </div>
                </div>
                <div class="flex text-gold">
                  <svg v-for="star in 5" :key="star" class="w-4 h-4" :class="star <= review.rating ? 'fill-current' : 'fill-gray-300'" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                </div>
              </div>
            </div>
            <p class="text-gray-600 italic">{{ review.comment }}</p>
          </div>
        </div>
      </section>

      <!-- Related Products -->
      <section v-if="relatedProducts.length > 0" class="mt-24">
        <h2 class="font-playfair text-3xl text-gray-900 mb-8">You May Also Like</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
          <ProductCard 
            v-for="relatedProduct in relatedProducts"
            :key="relatedProduct.id"
            :product="relatedProduct"
          />
        </div>
      </section>
    </div>

    <div v-else class="flex justify-center py-20">
      <p class="text-gray-500 text-lg">Product not found.</p>
    </div>
  </Mainlayout>
</template>