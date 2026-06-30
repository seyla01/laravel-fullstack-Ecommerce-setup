<script setup>
import { ref, onMounted, computed } from 'vue'
import { useRouter } from 'vue-router'
import { useCartStore } from '../stores/cart'
import { useAuthStore } from '../stores/auth'
import Loading from '../components/Loading.vue'
import Mainlayout from '../layouts/Mainlayout.vue'

const router = useRouter()
const cartStore = useCartStore()
const authStore = useAuthStore()

const loading = ref(true)
const couponCode = ref('')
const couponError = ref('')
const couponSuccess = ref('')
const applyingCoupon = ref(false)

const formatPrice = (price) => {
  return new Intl.NumberFormat('en-US', {
    style: 'currency',
    currency: 'USD'
  }).format(price)
}

const discount = computed(() => {
  if (couponSuccess.value && couponCode.value === 'LUXURY10') {
    return cartStore.cartTotal * 0.1
  }
  return 0
})

const subtotal = computed(() => {
  return cartStore.cartTotal
})

const tax = computed(() => {
  return (subtotal.value - discount.value) * 0.1
})

const total = computed(() => {
  return subtotal.value - discount.value + tax.value
})

const handleQuantityChange = async (cartItem, newQuantity) => {
  if (newQuantity < 1) return
  try {
    await cartStore.updateCartItem(cartItem.id, newQuantity)
  } catch (error) {
    console.error('Failed to update quantity:', error)
  }
}

const handleRemoveItem = async (cartId) => {
  try {
    await cartStore.removeFromCart(cartId)
  } catch (error) {
    console.error('Failed to remove item:', error)
  }
}

const handleApplyCoupon = async () => {
  if (!couponCode.value) {
    couponError.value = 'Please enter a coupon code'
    return
  }

  applyingCoupon.value = true
  couponError.value = ''
  couponSuccess.value = ''

  try {
    // Simulate coupon validation - in production, this would call the API
    if (couponCode.value.toUpperCase() === 'LUXURY10') {
      couponSuccess.value = '10% discount applied!'
    } else if (couponCode.value.toUpperCase() === 'WELCOME20') {
      couponSuccess.value = '20% discount applied!'
      // Would update discount logic here
    } else {
      couponError.value = 'Invalid coupon code'
    }
  } catch (error) {
    couponError.value = 'Failed to apply coupon'
  } finally {
    applyingCoupon.value = false
  }
}

const handleRemoveCoupon = () => {
  couponCode.value = ''
  couponSuccess.value = ''
  couponError.value = ''
}

const handleCheckout = () => {
  if (!authStore.isAuthenticated) {
    router.push('/login')
  } else {
    router.push('/checkout')
  }
}

onMounted(async () => {
  if (authStore.isAuthenticated) {
    await cartStore.fetchCart()
  }
  loading.value = false
})
</script>

<template>
  <Mainlayout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
      <!-- Page Header -->
      <div class="mb-8">
        <h1 class="font-playfair text-4xl md:text-5xl text-gray-900 mb-4">
          Shopping Cart
        </h1>
        <p class="text-gray-600">
          {{ cartStore.cartCount }} item{{ cartStore.cartCount !== 1 ? 's' : '' }} in your cart
        </p>
      </div>

      <div v-if="loading" class="flex justify-center py-20">
        <Loading text="Loading your cart..." />
      </div>

      <div v-else-if="cartStore.items.length === 0" class="text-center py-20">
        <div class="mb-8">
          <svg class="w-24 h-24 mx-auto text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
          </svg>
        </div>
        <h2 class="font-playfair text-2xl text-gray-900 mb-4">Your cart is empty</h2>
        <p class="text-gray-600 mb-8">Discover our exquisite collection of luxury fragrances.</p>
        <router-link to="/products" class="btn-luxury">
          Explore Collection
        </router-link>
      </div>

      <div v-else class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Cart Items -->
        <div class="lg:col-span-2 space-y-4">
          <div 
            v-for="item in cartStore.items" 
            :key="item.id"
            class="bg-white rounded-lg p-6 luxury-card"
          >
            <div class="flex gap-6">
              <!-- Product Image -->
              <div class="w-24 h-24 flex-shrink-0 bg-gray-100 rounded-lg overflow-hidden">
                <img 
                  :src="item.product?.image || '/placeholder-perfume.jpg'" 
                  :alt="item.product?.name"
                  class="w-full h-full object-cover"
                />
              </div>

              <!-- Product Info -->
              <div class="flex-1">
                <div class="flex justify-between mb-2">
                  <h3 class="font-playfair text-lg text-gray-900">
                    {{ item.product?.name }}
                  </h3>
                  <button 
                    @click="handleRemoveItem(item.id)"
                    class="text-gray-400 hover:text-red-500 transition-colors"
                  >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                  </button>
                </div>
                <p class="text-sm text-gold mb-3">
                  {{ item.product?.category?.name || 'Fragrance' }}
                </p>
                <div class="flex items-center justify-between">
                  <!-- Quantity Selector -->
                  <div class="flex items-center gap-3">
                    <button 
                      @click="handleQuantityChange(item, item.quantity - 1)"
                      class="w-8 h-8 border border-gray-300 rounded flex items-center justify-center hover:border-gold hover:text-gold transition-colors"
                      :disabled="item.quantity <= 1"
                    >
                      -
                    </button>
                    <span class="w-8 text-center font-medium">{{ item.quantity }}</span>
                    <button 
                      @click="handleQuantityChange(item, item.quantity + 1)"
                      class="w-8 h-8 border border-gray-300 rounded flex items-center justify-center hover:border-gold hover:text-gold transition-colors"
                    >
                      +
                    </button>
                  </div>

                  <!-- Price -->
                  <p class="font-semibold text-gray-900">
                    {{ formatPrice((item.product?.price || 0) * item.quantity) }}
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Order Summary -->
        <div class="lg:col-span-1">
          <div class="bg-white rounded-lg p-6 luxury-card sticky top-24">
            <h2 class="font-playfair text-2xl text-gray-900 mb-6">Order Summary</h2>
            
            <!-- Coupon Box -->
            <div class="mb-6">
              <label class="block text-sm font-medium text-gray-700 mb-2">
                Coupon Code
              </label>
              <div class="flex gap-2">
                <input
                  v-model="couponCode"
                  type="text"
                  placeholder="Enter code"
                  :disabled="couponSuccess"
                  class="flex-1 input-luxury"
                />
                <button
                  v-if="!couponSuccess"
                  @click="handleApplyCoupon"
                  :disabled="applyingCoupon"
                  class="px-4 py-2.5 border border-gray-300 text-gray-700 rounded-lg text-sm font-medium hover:border-gold-500 hover:text-gold-500 transition-all"
                >
                  <span v-if="applyingCoupon">...</span>
                  <span v-else>Apply</span>
                </button>
                <button
                  v-else
                  @click="handleRemoveCoupon"
                  class="px-4 py-2.5 border border-gray-300 text-gray-700 rounded-lg text-sm font-medium hover:border-red-400 hover:text-red-500 transition-all"
                >
                  Remove
                </button>
              </div>
              <div v-if="couponError" class="mt-2 text-sm text-red-600">
                {{ couponError }}
              </div>
              <div v-if="couponSuccess" class="mt-2 text-sm text-green-600">
                {{ couponSuccess }}
              </div>
            </div>
            
            <div class="space-y-4 mb-6">
              <div class="flex justify-between text-gray-600">
                <span>Subtotal</span>
                <span>{{ formatPrice(subtotal) }}</span>
              </div>
              <div v-if="discount > 0" class="flex justify-between text-green-600">
                <span>Discount</span>
                <span>-{{ formatPrice(discount) }}</span>
              </div>
              <div class="flex justify-between text-gray-600">
                <span>Shipping</span>
                <span>Free</span>
              </div>
              <div class="flex justify-between text-gray-600">
                <span>Tax (10%)</span>
                <span>{{ formatPrice(tax) }}</span>
              </div>
              <div class="divider-luxury"></div>
              <div class="flex justify-between text-lg font-semibold text-gray-900">
                <span>Total</span>
                <span>{{ formatPrice(total) }}</span>
              </div>
            </div>

            <button 
              @click="handleCheckout"
              class="w-full btn-luxury mb-4"
            >
              Proceed to Checkout
            </button>

            <router-link 
              to="/products"
              class="block text-center text-sm text-gray-600 hover:text-gold transition-colors"
            >
              Continue Shopping
            </router-link>
          </div>
        </div>
      </div>
    </div>
  </Mainlayout>
</template>