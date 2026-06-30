<script setup>
import { ref, computed, onBeforeUnmount } from 'vue'
import { useRouter } from 'vue-router'
import { useAuth } from '../composables/useAuth'

const router = useRouter()
const { user, isLoggedIn, logout } = useAuth()

const searchQuery = ref('')
const menuOpen = ref(false)
const scrolled = ref(false)

// Track scroll for glass effect
const handleScroll = () => {
  scrolled.value = window.scrollY > 20
}
window.addEventListener('scroll', handleScroll, { passive: true })
onBeforeUnmount(() => {
  window.removeEventListener('scroll', handleScroll)
})

const handleSearch = () => {
  if (!searchQuery.value.trim()) return
  router.push({ path: '/products', query: { search: searchQuery.value } })
  searchQuery.value = ''
  menuOpen.value = false
}

const handleLogout = async () => {
  await logout()
  router.push('/login')
}

const userInitial = computed(() => (user.value?.name ? user.value.name.charAt(0).toUpperCase() : '?'))
</script>

<template>
  <header 
    :class="[
      'fixed top-0 left-0 right-0 z-50 transition-all duration-300',
      scrolled 
        ? 'bg-[#0B0B0A]/90 backdrop-blur-xl border-b border-white/10 shadow-lg shadow-black/10' 
        : 'bg-[#0B0B0A]'
    ]"
  >
    <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between gap-6">
      <!-- Logo -->
      <router-link to="/" class="font-playfair text-2xl text-white tracking-wide shrink-0 hover:text-gold transition-colors">
        ÉLIXIR
      </router-link>

      <!-- Nav links -->
      <nav class="hidden md:flex items-center gap-8 text-sm text-gray-300">
        <router-link 
          to="/" 
          class="relative hover:text-gold transition-colors duration-200 after:absolute after:-bottom-1 after:left-0 after:right-0 after:h-0.5 after:bg-gold after:scale-x-0 hover:after:scale-x-100 after:transition-transform after:duration-200"
        >
          Home
        </router-link>
        <router-link 
          to="/products" 
          class="relative hover:text-gold transition-colors duration-200 after:absolute after:-bottom-1 after:left-0 after:right-0 after:h-0.5 after:bg-gold after:scale-x-0 hover:after:scale-x-100 after:transition-transform after:duration-200"
        >
          Shop
        </router-link>
        <router-link 
          to="/fragrance-library" 
          class="relative hover:text-gold transition-colors duration-200 after:absolute after:-bottom-1 after:left-0 after:right-0 after:h-0.5 after:bg-gold after:scale-x-0 hover:after:scale-x-100 after:transition-transform after:duration-200"
        >
          Library
        </router-link>
      </nav>

      <!-- Search -->
      <form @submit.prevent="handleSearch" class="hidden md:flex flex-1 max-w-xs">
        <div class="relative w-full group">
          <svg 
            class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-500 group-focus-within:text-gold transition-colors duration-200" 
            fill="none" 
            stroke="currentColor" 
            viewBox="0 0 24 24"
          >
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
          </svg>
          <input
            v-model="searchQuery"
            type="text"
            placeholder="Search fragrances..."
            class="w-full pl-10 pr-4 py-2.5 bg-white/5 border border-white/15 rounded-lg text-sm text-white placeholder-gray-500 focus:outline-none focus:border-gold focus:bg-white/10 transition-all duration-200"
          />
        </div>
      </form>

      <!-- Right actions -->
      <div class="flex items-center gap-4 text-gray-300">
        <router-link to="/wishlist" class="hover:text-gold transition-colors duration-200 relative group" title="Wishlist">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
          </svg>
        </router-link>

        <router-link to="/cart" class="hover:text-gold transition-colors duration-200 relative group" title="Cart">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
          </svg>
        </router-link>

        <template v-if="isLoggedIn">
          <router-link to="/orders" class="hidden sm:inline text-sm hover:text-gold transition-colors duration-200">
            Orders
          </router-link>
          <router-link
            to="/profile"
            class="w-8 h-8 rounded-full bg-gradient-to-br from-gold to-amber-600 text-white flex items-center justify-center text-xs font-bold shadow-lg shadow-gold/20 hover:shadow-gold/30 transition-shadow"
            title="Profile"
          >
            {{ userInitial }}
          </router-link>
          <button @click="handleLogout" class="text-sm hover:text-gold transition-colors duration-200">
            Logout
          </button>
        </template>
        <template v-else>
          <router-link to="/login" class="text-sm hover:text-gold transition-colors duration-200">Login</router-link>
        </template>

        <!-- Mobile menu toggle -->
        <button 
          class="md:hidden p-2 rounded-lg hover:bg-white/10 transition-colors" 
          @click="menuOpen = !menuOpen"
          :aria-label="menuOpen ? 'Close menu' : 'Open menu'"
        >
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path v-if="!menuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
          </svg>
        </button>
      </div>
    </div>

    <!-- Mobile search/menu -->
    <transition
      enter-active-class="transition-all duration-200 ease-out"
      leave-active-class="transition-all duration-150 ease-in"
      enter-from-class="opacity-0 -translate-y-2"
      leave-to-class="opacity-0 -translate-y-2"
    >
      <div v-if="menuOpen" class="md:hidden border-t border-white/10 bg-[#0B0B0A]/95 backdrop-blur-xl">
        <div class="px-6 py-4 space-y-3">
          <form @submit.prevent="handleSearch">
            <div class="relative">
              <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
              </svg>
              <input
                v-model="searchQuery"
                type="text"
                placeholder="Search fragrances..."
                class="w-full pl-10 pr-4 py-2.5 bg-white/5 border border-white/15 rounded-lg text-sm text-white placeholder-gray-500 focus:outline-none focus:border-gold"
              />
            </div>
          </form>
          <div class="flex flex-col gap-1">
            <router-link to="/" class="px-4 py-2.5 text-sm text-gray-300 hover:text-white hover:bg-white/5 rounded-lg transition-colors" @click="menuOpen = false">Home</router-link>
            <router-link to="/products" class="px-4 py-2.5 text-sm text-gray-300 hover:text-white hover:bg-white/5 rounded-lg transition-colors" @click="menuOpen = false">Shop</router-link>
            <router-link to="/fragrance-library" class="px-4 py-2.5 text-sm text-gray-300 hover:text-white hover:bg-white/5 rounded-lg transition-colors" @click="menuOpen = false">Library</router-link>
          </div>
        </div>
      </div>
    </transition>
  </header>
</template>
