import api from './axios'

export const checkout = (payload) => {
  // payload: { address, phone, payment_method } — adjust to match
  // whatever fields your Laravel `orders` table / controller expects.
  return api.post('/checkout', payload)
}

export const getOrders = () => {
  return api.get('/orders')
}

export const getOrderById = (id) => {
  return api.get(`/orders/${id}`)
}
