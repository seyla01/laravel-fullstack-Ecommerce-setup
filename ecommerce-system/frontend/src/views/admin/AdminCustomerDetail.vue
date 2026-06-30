<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { getAllUsers, deleteUser } from '../../api/admin'
import { getAllOrders } from '../../api/admin'
import AdminLayout from '../../layouts/AdminLayout.vue'
import { formatDate, formatPrice } from '../../utils/formatters'

const router = useRouter()
const route = useRoute()

const user = ref(null)
const orders = ref([])
const loading = ref(true)

const fetchCustomer = async () => {
  loading.value = true
  try {
    const response = await getAllUsers()
    const users = response.data.data || response.data || []
    user.value = users.find(u => u.id === parseInt(route.params.id))
    
    // Fetch customer orders
    const ordersResponse = await getAllOrders()
    const allOrders = ordersResponse.data.data || ordersResponse.data || []
    orders.value = allOrders.filter(order => order.user_id === parseInt(route.params.id))
  } catch (error) {
    console.error('Failed to fetch customer:', error)
  } finally {
    loading.value = false
  }
}

const handleDelete = async () => {
  if (confirm('Are you sure you want to delete this customer? This action cannot be undone.')) {
    try {
      await deleteUser(user.value.id)
      router.push('/admin/customers')
    } catch (error) {
      console.error('Failed to delete user:', error)
      alert('Failed to delete customer')
    }
  }
}

const totalSpent = computed(() => {
  return orders.value.reduce((total, order) => total + (order.total_price || 0), 0)
})

onMounted(fetchCustomer)
</script>

<template>
  <AdminLayout>
    <div v-if="loading" class="flex items-center justify-center py-20">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-gold"></div>
    </div>

    <div v-else-if="!user" class="bg-white rounded-xl shadow-sm border border-gray-200 p-12 text-center">
      <h3 class="text-lg font-medium text-gray-900 mb-2">Customer not found</h3>
      <button
        @click="router.push('/admin/customers')"
        class="text-gold hover:text-amber-600 font-medium"
      >
        Back to Customers
      </button>
    </div>

    <div v-else class="space-y-6">
      <div class="flex items-center justify-between">
        <div>
          <button
            @click="router.push('/admin/customers')"
            class="text-gray-600 hover:text-gray-900 mb-2 flex items-center gap-2"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Back to Customers
          </button>
          <h2 class="text-2xl font-bold text-gray-900">Customer Details</h2>
        </div>
        <button
          @click="handleDelete"
          class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors flex items-center gap-2"
        >
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
          </svg>
          Delete Customer
        </button>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Customer Info -->
        <div class="lg:col-span-2 space-y-6">
          <!-- Profile Card -->
          <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-start gap-6">
              <div class="w-20 h-20 bg-gradient-to-br from-gold to-amber-600 rounded-full flex items-center justify-center text-white text-3xl font-bold flex-shrink-0">
                {{ user.name?.charAt(0).toUpperCase() || 'U' }}
              </div>
              <div class="flex-1">
                <h3 class="text-xl font-bold text-gray-900">{{ user.name || 'Unknown' }}</h3>
                <p class="text-gray-600">{{ user.email || '-' }}</p>
                <div class="mt-2 flex items-center gap-4 text-sm text-gray-500">
                  <span v-if="user.phone" class="flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                    {{ user.phone }}
                  </span>
                  <span class="flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    Joined {{ formatDate(user.created_at) }}
                  </span>
                </div>
              </div>
            </div>
          </div>

          <!-- Address Information -->
          <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Address Information</h3>
            <div v-if="user.address || user.city || user.state">
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <p class="text-sm text-gray-500">Address</p>
                  <p class="font-medium text-gray-900">{{ user.address || '-' }}</p>
                </div>
                <div>
                  <p class="text-sm text-gray-500">City</p>
                  <p class="font-medium text-gray-900">{{ user.city || '-' }}</p>
                </div>
                <div>
                  <p class="text-sm text-gray-500">State</p>
                  <p class="font-medium text-gray-900">{{ user.state || '-' }}</p>
                </div>
                <div>
                  <p class="text-sm text-gray-500">ZIP Code</p>
                  <p class="font-medium text-gray-900">{{ user.zip_code || '-' }}</p>
                </div>
                <div>
                  <p class="text-sm text-gray-500">Country</p>
                  <p class="font-medium text-gray-900">{{ user.country || '-' }}</p>
                </div>
              </div>
            </div>
            <p v-else class="text-gray-500">No address information available</p>
          </div>

          <!-- Order History -->
          <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Order History</h3>
            <div v-if="orders.length > 0" class="space-y-4">
              <div 
                v-for="order in orders" 
                :key="order.id"
                class="flex items-center justify-between p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors"
              >
                <div>
                  <p class="font-medium text-gray-900">Order #{{ order.id }}</p>
                  <p class="text-sm text-gray-500">{{ formatDate(order.created_at) }}</p>
                </div>
                <div class="text-right">
                  <p class="font-medium text-gray-900">{{ formatPrice(order.total_price) }}</p>
                  <span 
                    :class="[
                      'px-2 py-1 rounded-full text-xs font-medium capitalize',
                      order.status === 'completed' ? 'bg-green-100 text-green-800' :
                      order.status === 'pending' ? 'bg-yellow-100 text-yellow-800' :
                      order.status === 'processing' ? 'bg-blue-100 text-blue-800' :
                      order.status === 'shipping' ? 'bg-purple-100 text-purple-800' :
                      'bg-gray-100 text-gray-800'
                    ]"
                  >
                    {{ order.status }}
                  </span>
                </div>
              </div>
            </div>
            <p v-else class="text-gray-500">No orders yet</p>
          </div>
        </div>

        <!-- Stats Card -->
        <div class="lg:col-span-1">
          <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 sticky top-24">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Customer Stats</h3>
            
            <div class="space-y-4">
              <div class="p-4 bg-gray-50 rounded-lg">
                <p class="text-sm text-gray-500">Total Orders</p>
                <p class="text-2xl font-bold text-gray-900">{{ orders.length }}</p>
              </div>
              
              <div class="p-4 bg-gray-50 rounded-lg">
                <p class="text-sm text-gray-500">Total Spent</p>
                <p class="text-2xl font-bold text-gray-900">{{ formatPrice(totalSpent) }}</p>
              </div>
              
              <div class="p-4 bg-gray-50 rounded-lg">
                <p class="text-sm text-gray-500">Average Order Value</p>
                <p class="text-2xl font-bold text-gray-900">
                  {{ orders.length > 0 ? formatPrice(totalSpent / orders.length) : formatPrice(0) }}
                </p>
              </div>
            </div>

            <div class="mt-6 pt-6 border-t border-gray-200">
              <router-link
                :to="`/admin/orders`"
                class="block text-center text-gold hover:text-amber-600 font-medium"
              >
                View All Orders
              </router-link>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>
