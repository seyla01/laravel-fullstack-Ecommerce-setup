import api from './axios'

// All endpoints here match Laravel Sanctum's typical auth flow.
// Each function returns the raw axios promise so the caller can
// decide how to handle loading/errors.

export const register = (payload) => {
  // payload: { name, email, password, password_confirmation }
  return api.post('/register', payload)
}

export const login = (payload) => {
  // payload: { email, password }
  return api.post('/login', payload)
}

export const logout = () => {
  return api.post('/logout')
}

export const getProfile = () => {
  return api.get('/profile')
}

export const updateProfile = (payload) => {
  // payload: { name, email }
  return api.put('/profile', payload)
}

export const changePassword = (payload) => {
  // payload: { current_password, password, password_confirmation }
  return api.put('/profile/password', payload)
}
