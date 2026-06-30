<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'
import Authlayout from '../layouts/Authlayout.vue'

const router = useRouter()
const authStore = useAuthStore()

const email = ref('')
const submitted = ref(false)
const loading = ref(false)
const error = ref('')

const handleSubmit = async () => {
  if (!email.value) {
    error.value = 'Please enter your email address'
    return
  }

  loading.value = true
  error.value = ''

  try {
    await authStore.forgotPassword(email.value)
    submitted.value = true
  } catch (err) {
    error.value = authStore.error || 'Failed to send reset link. Please try again.'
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
          Forgot Password
        </h1>
        <p class="text-gray-600">
          Enter your email address and we'll send you a link to reset your password.
        </p>
      </div>

      <div v-if="submitted" class="bg-green-50 border border-green-200 rounded-lg p-6 mb-6">
        <div class="flex items-center">
          <svg class="w-6 h-6 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
          </svg>
          <div>
            <p class="font-medium text-green-800">Reset Link Sent</p>
            <p class="text-sm text-green-600">Check your email for the password reset link.</p>
          </div>
        </div>
        <button 
          @click="handleBackToLogin"
          class="mt-4 btn-outline-luxury w-full"
        >
          Back to Login
        </button>
      </div>

      <form v-else @submit.prevent="handleSubmit" class="space-y-6">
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

        <button
          type="submit"
          :disabled="loading"
          class="w-full btn-luxury"
        >
          <span v-if="loading">Sending...</span>
          <span v-else>Send Reset Link</span>
        </button>

        <div class="text-center">
          <router-link 
            to="/login"
            class="text-sm text-gray-600 hover:text-gold transition-colors"
          >
            Back to Login
          </router-link>
        </div>
      </form>
    </div>
  </Authlayout>
</template>
