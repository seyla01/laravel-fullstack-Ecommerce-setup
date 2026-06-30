<script setup>
import { ref, onMounted, computed } from 'vue'
import { useAuthStore } from '../stores/auth'
import Mainlayout from '../layouts/Mainlayout.vue'
import Loading from '../components/Loading.vue'

const authStore = useAuthStore()

const loading = ref(false)
const saving = ref(false)
const activeTab = ref('profile')

// Profile Information
const profileForm = ref({
  firstName: '',
  lastName: '',
  email: '',
  phone: '',
  address: '',
  city: '',
  state: '',
  zipCode: '',
  country: 'United States'
})

// Password Change
const passwordForm = ref({
  currentPassword: '',
  newPassword: '',
  confirmPassword: ''
})

const passwordError = ref('')
const profileSuccess = ref('')

const canSaveProfile = computed(() => {
  return profileForm.value.firstName && 
         profileForm.value.lastName && 
         profileForm.value.email
})

const canChangePassword = computed(() => {
  return passwordForm.value.currentPassword && 
         passwordForm.value.newPassword && 
         passwordForm.value.newPassword === passwordForm.value.confirmPassword &&
         passwordForm.value.newPassword.length >= 8
})

const loadUserProfile = async () => {
  loading.value = true
  try {
    await authStore.fetchUser()
    if (authStore.user) {
      profileForm.value.firstName = authStore.user.first_name || ''
      profileForm.value.lastName = authStore.user.last_name || ''
      profileForm.value.email = authStore.user.email || ''
      profileForm.value.phone = authStore.user.phone || ''
      profileForm.value.address = authStore.user.address || ''
      profileForm.value.city = authStore.user.city || ''
      profileForm.value.state = authStore.user.state || ''
      profileForm.value.zipCode = authStore.user.zip_code || ''
      profileForm.value.country = authStore.user.country || 'United States'
    }
  } catch (error) {
    console.error('Failed to load profile:', error)
  } finally {
    loading.value = false
  }
}

const handleSaveProfile = async () => {
  saving.value = true
  profileSuccess.value = ''
  try {
    // Update user profile via API
    await authStore.updateProfile(profileForm.value)
    profileSuccess.value = 'Profile updated successfully!'
    setTimeout(() => {
      profileSuccess.value = ''
    }, 3000)
  } catch (error) {
    console.error('Failed to update profile:', error)
    alert('Failed to update profile. Please try again.')
  } finally {
    saving.value = false
  }
}

const handleChangePassword = async () => {
  if (passwordForm.value.newPassword !== passwordForm.value.confirmPassword) {
    passwordError.value = 'Passwords do not match'
    return
  }

  if (passwordForm.value.newPassword.length < 8) {
    passwordError.value = 'Password must be at least 8 characters'
    return
  }

  saving.value = true
  passwordError.value = ''
  try {
    await authStore.changePassword({
      current_password: passwordForm.value.currentPassword,
      new_password: passwordForm.value.newPassword,
      new_password_confirmation: passwordForm.value.confirmPassword
    })
    
    // Reset form
    passwordForm.value = {
      currentPassword: '',
      newPassword: '',
      confirmPassword: ''
    }
    
    profileSuccess.value = 'Password changed successfully!'
    setTimeout(() => {
      profileSuccess.value = ''
    }, 3000)
  } catch (error) {
    console.error('Failed to change password:', error)
    passwordError.value = authStore.error || 'Failed to change password. Please check your current password.'
  } finally {
    saving.value = false
  }
}

onMounted(loadUserProfile)
</script>

<template>
  <Mainlayout>
    <div v-if="loading" class="flex justify-center py-20">
      <Loading text="Loading profile..." />
    </div>

    <div v-else class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
      <!-- Page Header -->
      <div class="mb-8">
        <h1 class="font-playfair text-4xl md:text-5xl text-gray-900 mb-4">
          My Profile
        </h1>
        <p class="text-gray-600">
          Manage your account information and preferences.
        </p>
      </div>

      <!-- Success Message -->
      <div v-if="profileSuccess" class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4">
        <p class="text-sm text-green-600">{{ profileSuccess }}</p>
      </div>

      <!-- Tabs -->
      <div class="flex gap-4 mb-8 border-b border-gray-200">
        <button
          @click="activeTab = 'profile'"
          :class="[
            'pb-4 px-4 font-medium transition-colors',
            activeTab === 'profile' ? 'text-gold border-b-2 border-gold' : 'text-gray-600 hover:text-gray-900'
          ]"
        >
          Profile Information
        </button>
        <button
          @click="activeTab = 'password'"
          :class="[
            'pb-4 px-4 font-medium transition-colors',
            activeTab === 'password' ? 'text-gold border-b-2 border-gold' : 'text-gray-600 hover:text-gray-900'
          ]"
        >
          Change Password
        </button>
      </div>

      <!-- Profile Information Tab -->
      <div v-if="activeTab === 'profile'" class="luxury-card bg-white p-8">
        <h2 class="font-playfair text-2xl text-gray-900 mb-6">Profile Information</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">First Name</label>
            <input
              v-model="profileForm.firstName"
              type="text"
              class="w-full input-luxury"
            />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Last Name</label>
            <input
              v-model="profileForm.lastName"
              type="text"
              class="w-full input-luxury"
            />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
            <input
              v-model="profileForm.email"
              type="email"
              class="w-full input-luxury"
            />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Phone</label>
            <input
              v-model="profileForm.phone"
              type="tel"
              class="w-full input-luxury"
            />
          </div>
          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-2">Address</label>
            <input
              v-model="profileForm.address"
              type="text"
              class="w-full input-luxury"
            />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">City</label>
            <input
              v-model="profileForm.city"
              type="text"
              class="w-full input-luxury"
            />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">State</label>
            <input
              v-model="profileForm.state"
              type="text"
              class="w-full input-luxury"
            />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">ZIP Code</label>
            <input
              v-model="profileForm.zipCode"
              type="text"
              class="w-full input-luxury"
            />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Country</label>
            <select
              v-model="profileForm.country"
              class="w-full input-luxury"
            >
              <option>United States</option>
              <option>Canada</option>
              <option>United Kingdom</option>
              <option>France</option>
            </select>
          </div>
        </div>

        <button
          @click="handleSaveProfile"
          :disabled="!canSaveProfile || saving"
          class="mt-8 btn-luxury disabled:bg-gray-300 disabled:cursor-not-allowed"
        >
          {{ saving ? 'Saving...' : 'Save Changes' }}
        </button>
      </div>

      <!-- Change Password Tab -->
      <div v-if="activeTab === 'password'" class="luxury-card bg-white p-8">
        <h2 class="font-playfair text-2xl text-gray-900 mb-6">Change Password</h2>
        
        <div v-if="passwordError" class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
          <p class="text-sm text-red-600">{{ passwordError }}</p>
        </div>

        <div class="space-y-6">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Current Password</label>
            <input
              v-model="passwordForm.currentPassword"
              type="password"
              class="w-full input-luxury"
            />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">New Password</label>
            <input
              v-model="passwordForm.newPassword"
              type="password"
              placeholder="Minimum 8 characters"
              class="w-full input-luxury"
            />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Confirm New Password</label>
            <input
              v-model="passwordForm.confirmPassword"
              type="password"
              placeholder="Re-enter new password"
              class="w-full input-luxury"
            />
          </div>
        </div>

        <button
          @click="handleChangePassword"
          :disabled="!canChangePassword || saving"
          class="mt-8 btn-luxury disabled:bg-gray-300 disabled:cursor-not-allowed"
        >
          {{ saving ? 'Changing...' : 'Change Password' }}
        </button>
      </div>
    </div>
  </Mainlayout>
</template>