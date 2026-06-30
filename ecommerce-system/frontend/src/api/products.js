import api from './axios'

// Public endpoints — no auth token required, but the interceptor will
// attach one automatically if the user happens to be logged in.

export const getHomeData = () => {
  // Expecting: { products, categories, bestsellers, new_arrivals }
  return api.get('/home')
}

export const getCategories = () => {
  return api.get('/categories')
}

export const getProducts = (params = {}) => {
  // params can include: page, category_id, search, min_price, max_price
  return api.get('/products', { params })
}

export const getProductById = (id) => {
  return api.get(`/products/${id}`)
}

export const searchProducts = (query) => {
  return api.get('/products', { params: { search: query } })
}
