<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useCartStore } from '../stores/cart'
import { useAuthStore } from '../stores/auth'
import { checkout } from '../api/orders'
import Mainlayout from '../layouts/Mainlayout.vue'
import Loading from '../components/Loading.vue'

const router = useRouter()
const cartStore = useCartStore()
const authStore = useAuthStore()

const step = ref(1)
const loading = ref(false)
const checkoutLoading = ref(false)

// Shipping Information
const shippingInfo = ref({
  firstName: '',
  lastName: '',
  email: '',
  phone: '',
  address: '',
  city: '',
  state: '',
  zipCode: '',
  country: 'United States'
})

// Payment Information
const paymentInfo = ref({
  cardNumber: '',
  cardName: '',
  expiryDate: '',
  cvv: ''
})

// Gift Options
const giftOptions = ref({
  isGift: false,
  giftMessage: '',
  giftWrapping: false
})

const formatPrice = (price) => {
  return new Intl.NumberFormat('en-US', {
    style: 'currency',
    currency: 'USD'
  }).format(price)
}

const cartItems = computed(() => {
  return cartStore.items.map(item => ({
    id: item.id,
    name: item.product?.name || 'Product',
    price: item.product?.price || 0,
    quantity: item.quantity,
    image: item.product?.image
  }))
})

const subtotal = computed(() => {
  return cartStore.cartTotal
})

const shipping = computed(() => subtotal.value > 200 ? 0 : 15)
const giftWrappingCost = computed(() => giftOptions.value.giftWrapping ? 25 : 0)
const tax = computed(() => (subtotal.value + shipping.value + giftWrappingCost) * 0.1)
const total = computed(() => subtotal.value + shipping.value + giftWrappingCost + tax.value)

const canProceedToPayment = computed(() => {
  return shippingInfo.value.firstName && 
         shippingInfo.value.lastName && 
         shippingInfo.value.email && 
         shippingInfo.value.address && 
         shippingInfo.value.city && 
         shippingInfo.value.zipCode
})

const handleCheckout = async () => {
  checkoutLoading.value = true
  try {
    const response = await checkout({
      shipping_info: shippingInfo.value,
      payment_info: paymentInfo.value,
      gift_options: giftOptions.value,
      total_price: total.value
    })
    
    // Clear cart after successful checkout
    await cartStore.clearCart()
    
    // Redirect to Order History
    router.push('/orders')
  } catch (error) {
    console.error('Checkout error:', error)
    alert('There was an error processing your order. Please try again.')
  } finally {
    checkoutLoading.value = false
  }
}

onMounted(async () => {
  loading.value = true
  try {
    // Pre-fill user info if logged in
    if (authStore.isAuthenticated && authStore.user) {
      shippingInfo.value.firstName = authStore.user.first_name || ''
      shippingInfo.value.lastName = authStore.user.last_name || ''
      shippingInfo.value.email = authStore.user.email || ''
    }
    
    // Fetch cart
    await cartStore.fetchCart()
  } catch (error) {
    console.error('Failed to load checkout data:', error)
  } finally {
    loading.value = false
  }
})
</script>

<template>
  <Mainlayout>
    <div v-if="loading" class="flex justify-center py-20">
      <Loading text="Loading checkout..." />
    </div>

    <div v-else class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
      <h1 class="font-playfair text-4xl md:text-5xl text-gray-900 mb-4">
        Checkout
      </h1>
      <p class="text-gray-600 mb-12">
        Complete your fragrance journey with a seamless checkout experience.
      </p>

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-8">
          <!-- Progress Steps -->
          <div class="flex items-center justify-between mb-8">
            <div class="flex items-center">
              <div 
                :class="[
                  'w-10 h-10 rounded-full flex items-center justify-center font-medium',
                  step >= 1 ? 'bg-gold-500 text-white' : 'bg-gray-200 text-gray-600'
                ]"
              >
                1
              </div>
              <span class="ml-3 font-medium text-gray-900">Shipping</span>
            </div>
            <div class="flex-1 h-0.5 bg-gray-200 mx-4"></div>
            <div class="flex items-center">
              <div 
                :class="[
                  'w-10 h-10 rounded-full flex items-center justify-center font-medium',
                  step >= 2 ? 'bg-gold-500 text-white' : 'bg-gray-200 text-gray-600'
                ]"
              >
                2
              </div>
              <span class="ml-3 font-medium text-gray-900">Payment</span>
            </div>
            <div class="flex-1 h-0.5 bg-gray-200 mx-4"></div>
            <div class="flex items-center">
              <div 
                :class="[
                  'w-10 h-10 rounded-full flex items-center justify-center font-medium',
                  step >= 3 ? 'bg-gold-500 text-white' : 'bg-gray-200 text-gray-600'
                ]"
              >
                3
              </div>
              <span class="ml-3 font-medium text-gray-900">Review</span>
            </div>
          </div>

          <!-- Step 1: Shipping -->
          <div v-if="step === 1" class="luxury-card bg-white p-8">
            <h2 class="font-playfair text-2xl text-gray-900 mb-6">Shipping Information</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">First Name</label>
                <input
                  v-model="shippingInfo.firstName"
                  type="text"
                  class="w-full input-luxury"
                />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Last Name</label>
                <input
                  v-model="shippingInfo.lastName"
                  type="text"
                  class="w-full input-luxury"
                />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                <input
                  v-model="shippingInfo.email"
                  type="email"
                  class="w-full input-luxury"
                />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Phone</label>
                <input
                  v-model="shippingInfo.phone"
                  type="tel"
                  class="w-full input-luxury"
                />
              </div>
              <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">Address</label>
                <input
                  v-model="shippingInfo.address"
                  type="text"
                  class="w-full input-luxury"
                />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">City</label>
                <input
                  v-model="shippingInfo.city"
                  type="text"
                  class="w-full input-luxury"
                />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">State</label>
                <input
                  v-model="shippingInfo.state"
                  type="text"
                  class="w-full input-luxury"
                />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">ZIP Code</label>
                <input
                  v-model="shippingInfo.zipCode"
                  type="text"
                  class="w-full input-luxury"
                />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Country</label>
                <select
                  v-model="shippingInfo.country"
                  class="w-full input-luxury"
                >
                  <option>United States</option>
                  <option>Canada</option>
                  <option>United Kingdom</option>
                  <option>France</option>
                </select>
              </div>
            </div>

            <button
              @click="step = 2"
              :disabled="!canProceedToPayment"
              :class="[
                'mt-8 w-full py-4 font-playfair text-lg rounded-lg transition-colors',
                canProceedToPayment 
                  ? 'btn-luxury' 
                  : 'bg-gray-300 text-gray-500 cursor-not-allowed'
              ]"
            >
              Continue to Payment
            </button>
          </div>

          <!-- Step 2: Payment -->
          <div v-if="step === 2" class="luxury-card bg-white p-8">
            <h2 class="font-playfair text-2xl text-gray-900 mb-6">Payment Method</h2>
            
            <div class="space-y-6">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Card Number</label>
                <input
                  v-model="paymentInfo.cardNumber"
                  type="text"
                  placeholder="1234 5678 9012 3456"
                  class="w-full input-luxury"
                />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Cardholder Name</label>
                <input
                  v-model="paymentInfo.cardName"
                  type="text"
                  class="w-full input-luxury"
                />
              </div>
              <div class="grid grid-cols-2 gap-6">
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">Expiry Date</label>
                  <input
                    v-model="paymentInfo.expiryDate"
                    type="text"
                    placeholder="MM/YY"
                    class="w-full input-luxury"
                  />
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">CVV</label>
                  <input
                    v-model="paymentInfo.cvv"
                    type="text"
                    placeholder="123"
                    class="w-full input-luxury"
                  />
                </div>
              </div>
            </div>

            <div class="flex gap-4 mt-8">
              <button
                @click="step = 1"
                class="flex-1 py-4 border border-gray-300 text-gray-700 rounded-lg font-medium hover:border-gold-500 hover:text-gold-500 transition-all"
              >
                Back
              </button>
              <button
                @click="step = 3"
                class="flex-1 btn-luxury"
              >
                Review Order
              </button>
            </div>
          </div>

          <!-- Step 3: Review -->
          <div v-if="step === 3" class="luxury-card bg-white p-8">
            <h2 class="font-playfair text-2xl text-gray-900 mb-6">Review Your Order</h2>
            
            <div class="space-y-6">
              <div>
                <h3 class="font-medium text-gray-900 mb-3">Shipping Address</h3>
                <p class="text-gray-600">
                  {{ shippingInfo.firstName }} {{ shippingInfo.lastName }}<br>
                  {{ shippingInfo.address }}<br>
                  {{ shippingInfo.city }}, {{ shippingInfo.state }} {{ shippingInfo.zipCode }}<br>
                  {{ shippingInfo.country }}
                </p>
              </div>

              <div>
                <h3 class="font-medium text-gray-900 mb-3">Gift Options</h3>
                <div class="space-y-2">
                  <label class="flex items-center">
                    <input
                      v-model="giftOptions.isGift"
                      type="checkbox"
                      class="mr-3"
                    />
                    <span class="text-gray-700">This is a gift</span>
                  </label>
                  <div v-if="giftOptions.isGift" class="ml-6 space-y-4">
                    <div>
                      <label class="block text-sm font-medium text-gray-700 mb-2">Gift Message</label>
                      <textarea
                        v-model="giftOptions.giftMessage"
                        rows="3"
                        class="w-full input-luxury"
                      ></textarea>
                    </div>
                    <label class="flex items-center">
                      <input
                        v-model="giftOptions.giftWrapping"
                        type="checkbox"
                        class="mr-3"
                      />
                      <span class="text-gray-700">Add signature gift wrapping (+$25)</span>
                    </label>
                  </div>
                </div>
              </div>
            </div>

            <div class="flex gap-4 mt-8">
              <button
                @click="step = 2"
                class="flex-1 py-4 border border-gray-300 text-gray-700 rounded-lg font-medium hover:border-gold-500 hover:text-gold-500 transition-all"
              >
                Back
              </button>
              <button
                @click="handleCheckout"
                :disabled="checkoutLoading"
                class="flex-1 btn-luxury disabled:bg-gray-300 disabled:cursor-not-allowed"
              >
                {{ checkoutLoading ? 'Processing...' : 'Place Order' }}
              </button>
            </div>
          </div>
        </div>

        <!-- Order Summary -->
        <div class="lg:col-span-1">
          <div class="luxury-card bg-white p-8 sticky top-24">
            <h2 class="font-playfair text-2xl text-gray-900 mb-6">Order Summary</h2>
            
            <div class="space-y-4 mb-6">
              <div 
                v-for="item in cartItems" 
                :key="item.id"
                class="flex items-center gap-4"
              >
                <div class="w-16 h-16 bg-gray-100 rounded flex items-center justify-center overflow-hidden">
                  <img v-if="item.image" :src="item.image" :alt="item.name" class="w-full h-full object-cover" />
                  <span v-else class="text-gray-400 text-xs">Image</span>
                </div>
                <div class="flex-1">
                  <h3 class="font-medium text-gray-900">{{ item.name }}</h3>
                  <p class="text-gray-600 text-sm">Qty: {{ item.quantity }}</p>
                </div>
                <p class="font-semibold text-gray-900">{{ formatPrice(item.price) }}</p>
              </div>
            </div>

            <div class="divider-luxury pt-4 space-y-3">
              <div class="flex justify-between text-gray-600">
                <span>Subtotal</span>
                <span>{{ formatPrice(subtotal) }}</span>
              </div>
              <div class="flex justify-between text-gray-600">
                <span>Shipping</span>
                <span>{{ shipping === 0 ? 'FREE' : formatPrice(shipping) }}</span>
              </div>
              <div v-if="giftWrappingCost > 0" class="flex justify-between text-gray-600">
                <span>Gift Wrapping</span>
                <span>{{ formatPrice(giftWrappingCost) }}</span>
              </div>
              <div class="flex justify-between text-gray-600">
                <span>Tax (10%)</span>
                <span>{{ formatPrice(tax) }}</span>
              </div>
              <div class="flex justify-between text-gray-900 font-semibold text-lg pt-3 border-t border-gray-200">
                <span>Total</span>
                <span>{{ formatPrice(total) }}</span>
              </div>
            </div>

            <div v-if="shipping === 0" class="mt-4 p-3 bg-gold-500/10 rounded-lg">
              <p class="text-gold-500 text-sm">
                🎉 Free shipping applied!
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </Mainlayout>
</template>