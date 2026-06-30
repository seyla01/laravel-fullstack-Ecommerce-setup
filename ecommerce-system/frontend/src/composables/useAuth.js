import { storeToRefs } from 'pinia'
import { useAuthStore } from '../stores/auth'

/**
 * Composable wrapper around the Pinia auth store.
 *
 * Uses `storeToRefs` so that refs (user, isLoggedIn, etc.) are
 * preserved as reactive refs rather than being auto-unwrapped.
 */
export function useAuth() {
  const store = useAuthStore()
  const { user, isAuthenticated, loading, error } = storeToRefs(store)

  return {
    /** The authenticated user object (null when logged out). */
    user,

    /** True when a valid token exists. */
    isLoggedIn: isAuthenticated,

    /** True while an auth request is in flight. */
    loading,

    /** Last auth error message, or null. */
    error,

    /** Log the user out and clear the stored token. */
    logout: store.logout,

    /** Attempt to log in with email/password. */
    login: store.login,

    /** Register a new account. */
    register: store.register,
  }
}
