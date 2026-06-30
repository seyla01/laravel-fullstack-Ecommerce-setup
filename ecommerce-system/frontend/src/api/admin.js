import api from './axios'

export const getAdminDashboard = () => {
  return api.get('/admin/dashboard')
}

export const getAllUsers = () => {
  return api.get('/admin/users')
}

export const deleteUser = (id) => {
  return api.delete(`/admin/users/${id}`)
}

export const getAllOrders = () => {
  return api.get('/admin/orders')
}

export const updateOrderStatus = (id, data) => {
  return api.put(`/admin/orders/${id}/status`, data)
}
