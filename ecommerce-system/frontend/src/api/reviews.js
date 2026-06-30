import api from './axios'

// Get all reviews (admin)
export const getAllReviews = () => {
  return api.get('/reviews')
}

// Get reviews for a specific product (customer)
export const getProductReviews = (productId) => {
  return api.get(`/products/${productId}/reviews`)
}

export const addReview = (productId, payload) => {
  // payload: { rating, comment }
  return api.post(`/products/${productId}/reviews`, payload)
}

export const updateReview = (id, payload) => {
  return api.put(`/reviews/${id}`, payload)
}

export const deleteReview = (id) => {
  return api.delete(`/reviews/${id}`)
}

export const approveReview = (id) => {
  return api.put(`/reviews/${id}/approve`)
}

export const rejectReview = (id) => {
  return api.put(`/reviews/${id}/reject`)
}
