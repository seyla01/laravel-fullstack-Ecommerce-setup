<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { getAllOrders, updateOrderStatus } from '../../api/admin'
import AdminLayout from '../../layouts/AdminLayout.vue'
import { formatPrice, formatDate, getStatusBadgeClass } from '../../utils/formatters'
import { ORDER_STATUSES } from '../../constants'

const router = useRouter()

const orders = ref([])
const loading = ref(true)
const statusFilter = ref('all')

const statusOptions = [
  { value: 'all', label: 'All Orders' },
  { value: ORDER_STATUSES.PENDING, label: 'Pending' },
  { value: ORDER_STATUSES.PROCESSING, label: 'Processing' },
  { value: ORDER_STATUSES.SHIPPING, label: 'Shipping' },
  { value: ORDER_STATUSES.COMPLETED, label: 'Completed' },
  { value: ORDER_STATUSES.CANCELLED, label: 'Cancelled' }
]

const fetchOrders = async () => {
  loading.value = true
  try {
    const response = await getAllOrders()
    orders.value = response.data.data || response.data || []
  } catch (error) {
    console.error('Failed to fetch orders:', error)
  } finally {
    loading.value = false
  }
}

const handleViewDetail = (orderId) => {
  router.push(`/admin/orders/${orderId}`)
}

const handleStatusChange = async (orderId, newStatus) => {
  try {
    await updateOrderStatus(orderId, { status: newStatus })
    await fetchOrders()
  } catch (error) {
    console.error('Failed to update order status:', error)
    alert('Failed to update order status')
  }
}

const filteredOrders = computed(() => {
  if (statusFilter.value === 'all') {
    return orders.value
  }
  return orders.value.filter(order => order.status === statusFilter.value)
})

onMounted(fetchOrders)
</script>

<template>
  <AdminLayout>
    <div class="space-y-6">
      <div class="flex items-center justify-between">
        <h2 class="text-lg font-semibold text-gray-900">Orders</h2>
        <div class="flex items-center gap-4">
          <select
            v-model="statusFilter"
            class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gold focus:border-transparent"
          >
            <option v-for="option in statusOptions" :key="option.value" :value="option.value">
              {{ option.label }}
            </option>
          </select>
        </div>
      </div>

      <div v-if="loading" class="flex items-center justify-center py-20">
        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-gold"></div>
      </div>

      <div v-else-if="filteredOrders.length === 0" class="bg-white rounded-xl shadow-sm border border-gray-200 p-12 text-center">
        <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
        </svg>
        <h3 class="text-lg font-medium text-gray-900 mb-2">No orders found</h3>
        <p class="text-gray-500">Orders will appear here when customers make purchases</p>
      </div>

      <div v-else class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <table class="w-full">
          <thead class="bg-gray-50">
            <tr>
              <th class="text-left py-3 px-6 text-xs font-medium text-gray-500 uppercase tracking-wider">Order ID</th>
              <th class="text-left py-3 px-6 text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
              <th class="text-left py-3 px-6 text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
              <th class="text-left py-3 px-6 text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
              <th class="text-left py-3 px-6 text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
              <th class="text-right py-3 px-6 text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            <tr 
              v-for="order in filteredOrders" 
              :key="order.id"
              class="hover:bg-gray-50 transition-colors"
            >
              <td class="py-4 px-6 text-sm font-medium text-gray-900">#{{ order.id }}</td>
              <td class="py-4 px-6">
                <div>
                  <p class="text-sm font-medium text-gray-900">{{ order.user?.name || 'Guest' }}</p>
                  <p class="text-xs text-gray-500">{{ order.user?.email || '-' }}</p>
                </div>
              </td>
              <td class="py-4 px-6 text-sm text-gray-600">{{ formatDate(order.created_at) }}</td>
              <td class="py-4 px-6 text-sm font-medium text-gray-900">{{ formatPrice(order.total_price) }}</td>
              <td class="py-4 px-6">
                <select
                  :value="order.status"
                  @change="handleStatusChange(order.id, $event.target.value)"
                  class="px-3 py-1 rounded-full text-xs font-medium capitalize border-0 focus:ring-2 focus:ring-gold cursor-pointer"
                  :class="getStatusBadgeClass(order.status)"
                >
                  <option value="pending">Pending</option>
                  <option value="processing">Processing</option>
                  <option value="shipping">Shipping</option>
                  <option value="completed">Completed</option>
                  <option value="cancelled">Cancelled</option>
                </select>
              </td>
              <td class="py-4 px-6 text-right">
                <button
                  @click="handleViewDetail(order.id)"
                  class="text-gold hover:text-amber-600 font-medium text-sm"
                >
                  View Details
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </AdminLayout>
</template>
