import api from './axios'

// Protected — requires a logged-in user. The axios interceptor
// attaches the Bearer token automatically.

export const getWishlist = () => {
  return api.get('/wishlist')
}

export const addToWishlist = (productId) => {
  return api.post('/wishlist', { product_id: productId })
}

export const removeFromWishlist = (productId) => {
  return api.delete(`/wishlist/${productId}`)
}
