<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { getAllOrders, updateOrderStatus } from '../../api/admin'
import AdminLayout from '../../layouts/AdminLayout.vue'
import { formatPrice, formatDateTime, getStatusBadgeClass } from '../../utils/formatters'
import { ORDER_STATUSES } from '../../constants'

const router = useRouter()
const route = useRoute()

const order = ref(null)
const loading = ref(true)

const fetchOrder = async () => {
  loading.value = true
  try {
    const response = await getAllOrders()
    const orders = response.data.data || response.data || []
    order.value = orders.find(o => o.id === parseInt(route.params.id))
  } catch (error) {
    console.error('Failed to fetch order:', error)
  } finally {
    loading.value = false
  }
}

const handleStatusChange = async (newStatus) => {
  try {
    await updateOrderStatus(order.value.id, { status: newStatus })
    await fetchOrder()
  } catch (error) {
    console.error('Failed to update order status:', error)
    alert('Failed to update order status')
  }
}

const totalSpent = computed(() => {
  return orders.value.reduce((total, order) => total + (order.total_price || 0), 0)
})

onMounted(fetchOrder)
</script>

<template>
  <AdminLayout>
    <div v-if="loading" class="flex items-center justify-center py-20">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-gold"></div>
    </div>

    <div v-else-if="!order" class="bg-white rounded-xl shadow-sm border border-gray-200 p-12 text-center">
      <h3 class="text-lg font-medium text-gray-900 mb-2">Order not found</h3>
      <button
        @click="router.push('/admin/orders')"
        class="text-gold hover:text-amber-600 font-medium"
      >
        Back to Orders
      </button>
    </div>

    <div v-else class="space-y-6">
      <div class="flex items-center justify-between">
        <div>
          <button
            @click="router.push('/admin/orders')"
            class="text-gray-600 hover:text-gray-900 mb-2 flex items-center gap-2"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Back to Orders
          </button>
          <h2 class="text-2xl font-bold text-gray-900">Order #{{ order.id }}</h2>
        </div>
        <div class="flex items-center gap-4">
          <span
            :class="[
              'px-4 py-2 rounded-full text-sm font-medium capitalize',
              getStatusBadgeClass(order.status)
            ]"
          >
            {{ order.status }}
          </span>
        </div>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Order Info -->
        <div class="lg:col-span-2 space-y-6">
          <!-- Customer Info -->
          <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Customer Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <p class="text-sm text-gray-500">Name</p>
                <p class="font-medium text-gray-900">{{ order.user?.name || 'Guest' }}</p>
              </div>
              <div>
                <p class="text-sm text-gray-500">Email</p>
                <p class="font-medium text-gray-900">{{ order.user?.email || '-' }}</p>
              </div>
              <div>
                <p class="text-sm text-gray-500">Phone</p>
                <p class="font-medium text-gray-900">{{ order.shipping_info?.phone || '-' }}</p>
              </div>
              <div>
                <p class="text-sm text-gray-500">Order Date</p>
                <p class="font-medium text-gray-900">{{ formatDate(order.created_at) }}</p>
              </div>
            </div>
          </div>

          <!-- Shipping Address -->
          <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Shipping Address</h3>
            <div v-if="order.shipping_info">
              <p class="font-medium text-gray-900">
                {{ order.shipping_info.first_name }} {{ order.shipping_info.last_name }}
              </p>
              <p class="text-gray-600">{{ order.shipping_info.address }}</p>
              <p class="text-gray-600">{{ order.shipping_info.city }}, {{ order.shipping_info.state }} {{ order.shipping_info.zip_code }}</p>
              <p class="text-gray-600">{{ order.shipping_info.country }}</p>
            </div>
            <p v-else class="text-gray-500">No shipping information available</p>
          </div>

          <!-- Order Items -->
          <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Order Items</h3>
            <div class="space-y-4">
              <div 
                v-for="(item, index) in order.items" 
                :key="index"
                class="flex items-center gap-4 pb-4 border-b border-gray-200 last:border-0 last:pb-0"
              >
                <div class="w-16 h-16 bg-gray-100 rounded-lg overflow-hidden flex-shrink-0">
                  <img 
                    v-if="item.product?.image" 
                    :src="item.product.image" 
                    :alt="item.product?.name"
                    class="w-full h-full object-cover"
                  />
                  <div v-else class="w-full h-full flex items-center justify-center text-gray-400 text-xs">
                    No Image
                  </div>
                </div>
                <div class="flex-1">
                  <p class="font-medium text-gray-900">{{ item.product?.name || 'Product' }}</p>
                  <p class="text-sm text-gray-500">Qty: {{ item.quantity }}</p>
                </div>
                <p class="font-medium text-gray-900">{{ formatPrice(item.price * item.quantity) }}</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Order Summary -->
        <div class="lg:col-span-1">
          <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 sticky top-24">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Order Summary</h3>
            
            <div class="space-y-3 mb-6">
              <div class="flex justify-between text-gray-600">
                <span>Subtotal</span>
                <span>{{ formatPrice(order.subtotal || order.total_price) }}</span>
              </div>
              <div class="flex justify-between text-gray-600">
                <span>Shipping</span>
                <span>{{ formatPrice(order.shipping_cost || 0) }}</span>
              </div>
              <div class="flex justify-between text-gray-600">
                <span>Tax</span>
                <span>{{ formatPrice(order.tax || 0) }}</span>
              </div>
              <div class="border-t border-gray-200 pt-3 flex justify-between text-lg font-semibold text-gray-900">
                <span>Total</span>
                <span>{{ formatPrice(order.total_price) }}</span>
              </div>
            </div>

            <div class="space-y-4">
              <label class="block text-sm font-medium text-gray-700 mb-2">Update Status</label>
              <select
                :value="order.status"
                @change="handleStatusChange($event.target.value)"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gold focus:border-transparent"
              >
                <option value="pending">Pending</option>
                <option value="processing">Processing</option>
                <option value="shipping">Shipping</option>
                <option value="completed">Completed</option>
                <option value="cancelled">Cancelled</option>
              </select>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>
