import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import api from '../api'

export const useCartStore = defineStore('cart', () => {
  const items = ref([])
  const loading = ref(false)
  const error = ref(null)

  const cartCount = computed(() => items.value.length)
  
  const cartTotal = computed(() => {
    return items.value.reduce((total, item) => {
      const price = item.product?.price || item.price || 0
      return total + (price * (item.quantity || 1))
    }, 0)
  })

  const fetchCart = async () => {
    loading.value = true
    error.value = null
    try {
      const response = await api.get('/carts')
      items.value = response.data.data || response.data || []
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to fetch cart'
      console.error('Fetch cart error:', err)
    } finally {
      loading.value = false
    }
  }

  const addToCart = async (productId, quantity = 1) => {
    loading.value = true
    error.value = null
    try {
      const response = await api.post('/carts', {
        product_id: productId,
        quantity
      })
      await fetchCart()
      return response.data
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to add to cart'
      throw err
    } finally {
      loading.value = false
    }
  }

  const updateCartItem = async (cartId, quantity) => {
    loading.value = true
    error.value = null
    try {
      const response = await api.put(`/carts/${cartId}`, { quantity })
      await fetchCart()
      return response.data
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to update cart'
      throw err
    } finally {
      loading.value = false
    }
  }

  const removeFromCart = async (cartId) => {
    loading.value = true
    error.value = null
    try {
      const response = await api.delete(`/carts/${cartId}`)
      await fetchCart()
      return response.data
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to remove from cart'
      throw err
    } finally {
      loading.value = false
    }
  }

  const clearCart = () => {
    items.value = []
  }

  return {
    items,
    loading,
    error,
    cartCount,
    cartTotal,
    fetchCart,
    addToCart,
    updateCartItem,
    removeFromCart,
    clearCart
  }
})
