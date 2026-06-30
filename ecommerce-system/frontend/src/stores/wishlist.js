import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import api from '../api'

export const useWishlistStore = defineStore('wishlist', () => {
  const items = ref([])
  const loading = ref(false)
  const error = ref(null)

  const wishlistCount = computed(() => items.value.length)

  const isInWishlist = computed(() => (productId) => {
    return items.value.some(item => item.product_id === productId || item.id === productId)
  })

  const fetchWishlist = async () => {
    loading.value = true
    error.value = null
    try {
      const response = await api.get('/wishlists')
      items.value = response.data.data || response.data || []
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to fetch wishlist'
      console.error('Fetch wishlist error:', err)
    } finally {
      loading.value = false
    }
  }

  const addToWishlist = async (productId) => {
    loading.value = true
    error.value = null
    try {
      const response = await api.post('/wishlists', {
        product_id: productId
      })
      await fetchWishlist()
      return response.data
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to add to wishlist'
      throw err
    } finally {
      loading.value = false
    }
  }

  const removeFromWishlist = async (wishlistId) => {
    loading.value = true
    error.value = null
    try {
      const response = await api.delete(`/wishlists/${wishlistId}`)
      await fetchWishlist()
      return response.data
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to remove from wishlist'
      throw err
    } finally {
      loading.value = false
    }
  }

  const toggleWishlist = async (productId) => {
    if (isInWishlist.value(productId)) {
      const item = items.value.find(item => item.product_id === productId || item.id === productId)
      if (item) {
        await removeFromWishlist(item.id)
        return false
      }
    } else {
      await addToWishlist(productId)
      return true
    }
  }

  const clearWishlist = () => {
    items.value = []
  }

  return {
    items,
    loading,
    error,
    wishlistCount,
    isInWishlist,
    fetchWishlist,
    addToWishlist,
    removeFromWishlist,
    toggleWishlist,
    clearWishlist
  }
})
