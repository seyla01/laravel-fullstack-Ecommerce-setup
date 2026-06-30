<script setup>
import { ref, onMounted } from "vue";
import { getOrders } from "../api/orders";

const orders = ref([]);
const loading = ref(true);

const fetchOrders = async () => {
    try {
        const response = await getOrders();
        orders.value = response.data || [];
    } catch (error) {
        console.error(error);
    } finally {
        loading.value = false;
    }
};

onMounted(fetchOrders);

const getStatusColor = (status) => {
    const colors = {
        'pending': 'bg-yellow-100 text-yellow-800',
        'processing': 'bg-blue-100 text-blue-800',
        'shipped': 'bg-purple-100 text-purple-800',
        'delivered': 'bg-green-100 text-green-800',
        'cancelled': 'bg-red-100 text-red-800'
    };
    return colors[status] || 'bg-gray-100 text-gray-800';
};
</script>

<template>
  <div class="min-h-screen bg-surface-50 py-16 px-8">
    <div class="max-w-6xl mx-auto">
      <h1 class="font-playfair text-4xl md:text-5xl text-surface-900 mb-4">
        Order History
      </h1>
      <p class="text-surface-600 mb-8">
        Track your fragrance orders and their journey to you.
      </p>

      <div v-if="loading" class="text-center py-16">
        <div class="inline-block animate-spin rounded-full h-12 w-12 border-b-2 border-gold-600"></div>
        <p class="mt-4 text-surface-600">Loading your orders...</p>
      </div>

      <div v-else-if="orders.length === 0" class="text-center py-16">
        <div class="text-surface-400 mb-4">
          <svg class="w-16 h-16 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
          </svg>
        </div>
        <h3 class="font-playfair text-2xl text-surface-900 mb-2">No orders yet</h3>
        <p class="text-surface-600 mb-6">
          Begin your fragrance journey with your first order.
        </p>
        <router-link 
          to="/fragrance-library"
          class="inline-block px-6 py-3 bg-gold-600 text-surface-50 font-medium hover:bg-gold-700 transition-colors rounded-lg"
        >
          Explore Fragrances
        </router-link>
      </div>

      <div v-else class="space-y-6">
        <div 
          v-for="order in orders" 
          :key="order.id"
          class="bg-white rounded-lg shadow-lg p-6 luxury-card"
        >
          <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
            <div>
              <h3 class="font-playfair text-xl text-surface-900 mb-1">
                Order #{{ order.id }}
              </h3>
              <p class="text-surface-500 text-sm">
                {{ new Date(order.created_at).toLocaleDateString('en-US', { 
                  year: 'numeric', 
                  month: 'long', 
                  day: 'numeric' 
                }) }}
              </p>
            </div>
            <div class="mt-4 md:mt-0">
              <span 
                :class="[
                  'px-3 py-1 rounded-full text-sm font-medium capitalize',
                  getStatusColor(order.status)
                ]"
              >
                {{ order.status }}
              </span>
            </div>
          </div>

          <div class="border-t border-surface-200 pt-4">
            <div class="flex justify-between items-center">
              <div>
                <p class="text-surface-600 text-sm">
                  {{ order.items?.length || 0 }} item{{ order.items?.length !== 1 ? 's' : '' }}
                </p>
              </div>
              <div class="text-right">
                <p class="text-surface-900 font-semibold text-lg">
                  ${{ order.total_price }}
                </p>
              </div>
            </div>
          </div>

          <div class="mt-4 flex gap-4">
            <button class="text-gold-600 hover:text-gold-700 font-medium text-sm">
              View Details
            </button>
            <button 
              v-if="order.status === 'delivered'"
              class="text-surface-600 hover:text-surface-700 font-medium text-sm"
            >
              Reorder
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>