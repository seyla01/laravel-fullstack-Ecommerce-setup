<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'
import Authlayout from '../layouts/Authlayout.vue'

const router = useRouter()
const authStore = useAuthStore()

const name = ref('')
const email = ref('')
const password = ref('')
const confirmPassword = ref('')
const loading = ref(false)
const error = ref('')

const handleRegister = async () => {
  if (password.value !== confirmPassword.value) {
    error.value = 'Passwords do not match'
    return
  }

  loading.value = true
  error.value = ''
  
  try {
    await authStore.register({ name: name.value, email: email.value, password: password.value })
    router.push('/login')
  } catch (err) {
    error.value = err.response?.data?.message || 'Registration failed.'
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <Authlayout>
    <div class="bg-white rounded-2xl shadow-xl shadow-gray-200/50 p-8 lg:p-10 border border-gray-100">
      <!-- Logo -->
      <div class="text-center mb-8">
        <div class="w-14 h-14 mx-auto mb-4 bg-gradient-to-br from-gold to-amber-600 rounded-2xl flex items-center justify-center shadow-lg shadow-gold/20">
          <span class="font-playfair text-2xl font-bold text-white">É</span>
        </div>
        <h1 class="font-playfair text-2xl font-bold text-gray-900 mb-1">Join ÉLIXIR</h1>
        <p class="text-gray-500 text-sm">Create your account to get started</p>
      </div>

      <!-- Error -->
      <div v-if="error" class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl text-red-600 text-sm flex items-center gap-3">
        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        {{ error }}
      </div>

      <form @submit.prevent="handleRegister" class="space-y-5">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1.5">Full Name</label>
          <input v-model="name" type="text" required class="w-full input-luxury" placeholder="John Doe" />
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1.5">Email</label>
          <input v-model="email" type="email" required class="w-full input-luxury" placeholder="your@email.com" />
        </div>

        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Password</label>
            <input v-model="password" type="password" required minlength="8" class="w-full input-luxury" placeholder="••••••••" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Confirm</label>
            <input v-model="confirmPassword" type="password" required minlength="8" class="w-full input-luxury" placeholder="••••••••" />
          </div>
        </div>

        <label class="flex items-start gap-3 cursor-pointer">
          <input type="checkbox" required class="w-4 h-4 mt-0.5 text-gold border-gray-300 rounded focus:ring-gold/30" />
          <span class="text-sm text-gray-600">
            I agree to the <a href="#" class="text-gold hover:underline font-medium">Terms</a> and <a href="#" class="text-gold hover:underline font-medium">Privacy Policy</a>
          </span>
        </label>

        <button type="submit" :disabled="loading" class="w-full btn-luxury">
          <svg v-if="loading" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
          </svg>
          <span>{{ loading ? 'Creating account...' : 'Create Account' }}</span>
        </button>
      </form>

      <div class="relative my-8">
        <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-gray-200"></div></div>
        <div class="relative flex justify-center"><span class="bg-white px-4 text-xs text-gray-400 uppercase tracking-wider">Already registered?</span></div>
      </div>

      <p class="text-center text-sm text-gray-600">
        <router-link to="/login" class="text-gold hover:text-gold-600 font-semibold">Sign in</router-link>
      </p>
    </div>
  </Authlayout>
</template>