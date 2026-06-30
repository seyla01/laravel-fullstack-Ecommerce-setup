<script setup>
import { ref, onMounted, computed } from 'vue'
import { getAdminDashboard, getAllUsers, getAllOrders, deleteUser, updateOrderStatus } from '../api/admin'
import AdminLayout from '../layouts/AdminLayout.vue'

const dashboard = ref({})
const users = ref([])
const orders = ref([])
const loading = ref(true)
const timeRange = ref('7d')

const fetchAdmin = async () => {
  try {
    const dashRes = await getAdminDashboard()
    dashboard.value = dashRes.data || {}

    const userRes = await getAllUsers()
    users.value = userRes.data || []

    const orderRes = await getAllOrders()
    orders.value = orderRes.data || []
  } catch (error) {
    console.error(error)
  } finally {
    loading.value = false
  }
}

const removeUser = async (id) => {
  if (confirm('Are you sure you want to delete this user?')) {
    await deleteUser(id)
    fetchAdmin()
  }
}

const changeStatus = async (id, status) => {
  await updateOrderStatus(id, status)
  fetchAdmin()
}

const recentOrders = computed(() => {
  return orders.value.slice(0, 10)
})

const totalRevenue = computed(() => {
  return orders.value.reduce((total, order) => total + (order.total_price || 0), 0)
})

const pendingOrders = computed(() => {
  return orders.value.filter(o => o.status === 'pending').length
})

const completedOrders = computed(() => {
  return orders.value.filter(o => o.status === 'completed').length
})

// Mock chart data
const salesData = computed(() => {
  const data = {
    labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
    values: [1200, 1900, 1500, 2100, 1800, 2400, 2000]
  }
  return data
})

const ordersData = computed(() => {
  const data = {
    labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
    values: [12, 19, 15, 21, 18, 24, 20]
  }
  return data
})

const getMaxValue = (values) => {
  return Math.max(...values)
}

onMounted(fetchAdmin)
</script>

<template>
  <AdminLayout>
    <div v-if="loading" class="flex items-center justify-center py-20">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-gold"></div>
    </div>

    <div v-else class="space-y-6">
      <!-- Stats Cards -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Revenue Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
          <div class="flex items-center justify-between mb-4">
            <div class="p-3 bg-green-100 rounded-lg">
              <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
            </div>
            <span class="text-green-600 text-sm font-medium bg-green-50 px-2 py-1 rounded-full">+12.5%</span>
          </div>
          <p class="text-gray-500 text-sm font-medium">Total Revenue</p>
          <p class="text-2xl font-bold text-gray-900 mt-1">${{ totalRevenue.toLocaleString() }}</p>
          <p class="text-gray-400 text-xs mt-2">vs last month</p>
        </div>

        <!-- Orders Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
          <div class="flex items-center justify-between mb-4">
            <div class="p-3 bg-blue-100 rounded-lg">
              <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
              </svg>
            </div>
            <span class="text-blue-600 text-sm font-medium bg-blue-50 px-2 py-1 rounded-full">+8.2%</span>
          </div>
          <p class="text-gray-500 text-sm font-medium">Total Orders</p>
          <p class="text-2xl font-bold text-gray-900 mt-1">{{ dashboard.total_orders || orders.length }}</p>
          <p class="text-gray-400 text-xs mt-2">{{ pendingOrders }} pending</p>
        </div>

        <!-- Users Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
          <div class="flex items-center justify-between mb-4">
            <div class="p-3 bg-purple-100 rounded-lg">
              <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
              </svg>
            </div>
            <span class="text-purple-600 text-sm font-medium bg-purple-50 px-2 py-1 rounded-full">+5.1%</span>
          </div>
          <p class="text-gray-500 text-sm font-medium">Total Users</p>
          <p class="text-2xl font-bold text-gray-900 mt-1">{{ dashboard.total_users || users.length }}</p>
          <p class="text-gray-400 text-xs mt-2">Active customers</p>
        </div>

        <!-- Products Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
          <div class="flex items-center justify-between mb-4">
            <div class="p-3 bg-amber-100 rounded-lg">
              <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
              </svg>
            </div>
            <span class="text-amber-600 text-sm font-medium bg-amber-50 px-2 py-1 rounded-full">+3.4%</span>
          </div>
          <p class="text-gray-500 text-sm font-medium">Products</p>
          <p class="text-2xl font-bold text-gray-900 mt-1">{{ dashboard.total_products || 0 }}</p>
          <p class="text-gray-400 text-xs mt-2">In catalog</p>
        </div>
      </div>

      <!-- Charts Section -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Sales Chart -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
          <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-semibold text-gray-900">Sales Overview</h3>
            <select v-model="timeRange" class="text-sm border border-gray-200 rounded-lg px-3 py-2">
              <option value="7d">Last 7 days</option>
              <option value="30d">Last 30 days</option>
              <option value="90d">Last 90 days</option>
            </select>
          </div>
          <div class="h-64 flex items-end gap-4">
            <div 
              v-for="(value, index) in salesData.values" 
              :key="index"
              class="flex-1 flex flex-col items-center gap-2"
            >
              <div 
                class="w-full bg-gradient-to-t from-gold to-amber-400 rounded-t-lg transition-all duration-300 hover:from-amber-500 hover:to-amber-300"
                :style="{ height: `${(value / getMaxValue(salesData.values)) * 100}%` }"
              ></div>
              <span class="text-xs text-gray-500">{{ salesData.labels[index] }}</span>
            </div>
          </div>
        </div>

        <!-- Orders Chart -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
          <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-semibold text-gray-900">Orders Trend</h3>
            <select v-model="timeRange" class="text-sm border border-gray-200 rounded-lg px-3 py-2">
              <option value="7d">Last 7 days</option>
              <option value="30d">Last 30 days</option>
              <option value="90d">Last 90 days</option>
            </select>
          </div>
          <div class="h-64 flex items-end gap-4">
            <div 
              v-for="(value, index) in ordersData.values" 
              :key="index"
              class="flex-1 flex flex-col items-center gap-2"
            >
              <div 
                class="w-full bg-gradient-to-t from-blue-500 to-blue-400 rounded-t-lg transition-all duration-300 hover:from-blue-600 hover:to-blue-500"
                :style="{ height: `${(value / getMaxValue(ordersData.values)) * 100}%` }"
              ></div>
              <span class="text-xs text-gray-500">{{ ordersData.labels[index] }}</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Recent Orders Table -->
      <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="p-6 border-b border-gray-200">
          <div class="flex items-center justify-between">
            <h3 class="text-lg font-semibold text-gray-900">Recent Orders</h3>
            <router-link to="/admin/orders" class="text-sm text-gold hover:text-amber-600 font-medium">
              View All
            </router-link>
          </div>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full">
            <thead class="bg-gray-50">
              <tr>
                <th class="text-left py-3 px-6 text-xs font-medium text-gray-500 uppercase tracking-wider">Order ID</th>
                <th class="text-left py-3 px-6 text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                <th class="text-left py-3 px-6 text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                <th class="text-left py-3 px-6 text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                <th class="text-left py-3 px-6 text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
              <tr 
                v-for="order in recentOrders" 
                :key="order.id"
                class="hover:bg-gray-50 transition-colors"
              >
                <td class="py-4 px-6 text-sm font-medium text-gray-900">#{{ order.id }}</td>
                <td class="py-4 px-6 text-sm text-gray-600">{{ order.user?.name || 'Guest' }}</td>
                <td class="py-4 px-6 text-sm text-gray-900 font-medium">${{ order.total_price }}</td>
                <td class="py-4 px-6">
                  <span 
                    :class="[
                      'px-3 py-1 rounded-full text-xs font-medium capitalize',
                      order.status === 'completed' ? 'bg-green-100 text-green-800' :
                      order.status === 'pending' ? 'bg-yellow-100 text-yellow-800' :
                      order.status === 'processing' ? 'bg-blue-100 text-blue-800' :
                      order.status === 'shipped' ? 'bg-purple-100 text-purple-800' :
                      'bg-gray-100 text-gray-800'
                    ]"
                  >
                    {{ order.status }}
                  </span>
                </td>
                <td class="py-4 px-6 text-sm text-gray-500">
                  {{ new Date(order.created_at).toLocaleDateString() }}
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>