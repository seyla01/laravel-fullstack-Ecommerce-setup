import api from './axios'

export const getCart = () => {
  return api.get('/cart')
}

export const addToCart = (productId, quantity = 1) => {
  return api.post('/cart', { product_id: productId, quantity })
}

export const updateCartItem = (cartItemId, quantity) => {
  return api.put(`/cart/${cartItemId}`, { quantity })
}

export const removeCartItem = (cartItemId) => {
  return api.delete(`/cart/${cartItemId}`)
}
