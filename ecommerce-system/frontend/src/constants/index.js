/**
 * Application constants
 */

export const ORDER_STATUSES = {
  PENDING: 'pending',
  PROCESSING: 'processing',
  SHIPPING: 'shipping',
  COMPLETED: 'completed',
  CANCELLED: 'cancelled'
}

export const STATUS_BADGE_CLASSES = {
  pending: 'bg-yellow-100 text-yellow-800',
  processing: 'bg-blue-100 text-blue-800',
  shipping: 'bg-purple-100 text-purple-800',
  completed: 'bg-green-100 text-green-800',
  cancelled: 'bg-red-100 text-red-800'
}

export const COUPON_CODES = {
  LUXURY10: { code: 'LUXURY10', discount: 0.10 },
  WELCOME20: { code: 'WELCOME20', discount: 0.20 }
}

export const TAX_RATE = 0.10
export const FREE_SHIPPING_THRESHOLD = 200
export const GIFT_WRAPPING_COST = 25
