import api from './axios'

/**
 * Fetch shop data (products + categories) with optional filters.
 *
 * Matches the backend GET /api/shop endpoint.
 */
export const getShopData = (params = {}) => {
  // params: { search, category_id, min_price, max_price, sort_by, page }
  return api.get('/shop', { params })
}
