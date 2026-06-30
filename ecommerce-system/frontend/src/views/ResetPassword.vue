<script setup>
import { ref, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'
import Authlayout from '../layouts/Authlayout.vue'

const route = useRoute()
const router = useRouter()
const authStore = useAuthStore()

const token = ref('')
const email = ref('')
const password = ref('')
const passwordConfirmation = ref('')
const loading = ref(false)
const error = ref('')

onMounted(() => {
  token.value = route.params.token || ''
  email.value = route.query.email || ''
})

const handleSubmit = async () => {
  if (!password.value || !passwordConfirmation.value) {
    error.value = 'Please enter both password fields'
    return
  }

  if (password.value !== passwordConfirmation.value) {
    error.value = 'Passwords do not match'
    return
  }

  if (password.value.length < 8) {
    error.value = 'Password must be at least 8 characters'
    return
  }

  loading.value = true
  error.value = ''

  try {
    await authStore.resetPassword({
      token: token.value,
      email: email.value,
      password: password.value,
      password_confirmation: passwordConfirmation.value
    })
    router.push('/login')
  } catch (err) {
    error.value = authStore.error || 'Failed to reset password. Please try again.'
  } finally {
    loading.value = false
  }
}

const handleBackToLogin = () => {
  router.push('/login')
}
</script>

<template>
  <Authlayout>
    <div class="max-w-md mx-auto">
      <div class="text-center mb-8">
        <h1 class="font-playfair text-3xl md:text-4xl text-gray-900 mb-4">
          Reset Password
        </h1>
        <p class="text-gray-600">
          Enter your new password below.
        </p>
      </div>

      <form @submit.prevent="handleSubmit" class="space-y-6">
        <div v-if="error" class="bg-red-50 border border-red-200 rounded-lg p-4">
          <p class="text-sm text-red-600">{{ error }}</p>
        </div>

        <div>
          <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
            Email Address
          </label>
          <input
            id="email"
            v-model="email"
            type="email"
            required
            placeholder="your@email.com"
            class="w-full input-luxury"
          />
        </div>

        <div>
          <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
            New Password
          </label>
          <input
            id="password"
            v-model="password"
            type="password"
            required
            placeholder="••••••••"
            class="w-full input-luxury"
          />
        </div>

        <div>
          <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
            Confirm New Password
          </label>
          <input
            id="password_confirmation"
            v-model="passwordConfirmation"
            type="password"
            required
            placeholder="••••••••"
            class="w-full input-luxury"
          />
        </div>

        <button
          type="submit"
          :disabled="loading"
          class="w-full btn-luxury"
        >
          <span v-if="loading">Resetting...</span>
          <span v-else>Reset Password</span>
        </button>

        <div class="text-center">
          <button 
            @click="handleBackToLogin"
            class="text-sm text-gray-600 hover:text-gold transition-colors"
          >
            Back to Login
          </button>
        </div>
      </form>
    </div>
  </Authlayout>
</template>
