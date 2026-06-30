<script setup>
import { useRouter } from 'vue-router'

const router = useRouter()

const navigateTo = (path) => {
  router.push(path)
}
</script>

<template>
  <footer class="bg-[#0A0A0A] text-white">
    <!-- Decorative top border -->
    <div class="h-px bg-gradient-to-r from-transparent via-gold/30 to-transparent mx-8"></div>

    <div class="max-w-7xl mx-auto px-6 lg:px-8 py-16">
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-12 lg:gap-16">
        <!-- Brand -->
        <div class="lg:col-span-1">
          <h3 class="font-playfair text-3xl font-bold text-gradient-gold mb-4">ÉLIXIR</h3>
          <p class="text-gray-400/80 text-sm leading-relaxed">
            Discover the art of luxury perfumery. Crafted with the finest ingredients from around the world.
          </p>
        </div>

        <!-- Quick Links -->
        <div>
          <h4 class="font-playfair text-base font-semibold mb-5 text-gold/90 uppercase tracking-wider text-xs">Quick Links</h4>
          <ul class="space-y-3">
            <li>
              <a @click="navigateTo('/')" class="text-gray-400 hover:text-gold transition-colors duration-200 cursor-pointer text-sm">Home</a>
            </li>
            <li>
              <a @click="navigateTo('/products')" class="text-gray-400 hover:text-gold transition-colors duration-200 cursor-pointer text-sm">Products</a>
            </li>
            <li>
              <a @click="navigateTo('/fragrance-library')" class="text-gray-400 hover:text-gold transition-colors duration-200 cursor-pointer text-sm">Fragrance Library</a>
            </li>
            <li>
              <a @click="navigateTo('/heritage')" class="text-gray-400 hover:text-gold transition-colors duration-200 cursor-pointer text-sm">Heritage</a>
            </li>
          </ul>
        </div>

        <!-- Customer Service -->
        <div>
          <h4 class="font-playfair text-base font-semibold mb-5 text-gold/90 uppercase tracking-wider text-xs">Customer Service</h4>
          <ul class="space-y-3">
            <li>
              <a @click="navigateTo('/profile')" class="text-gray-400 hover:text-gold transition-colors duration-200 cursor-pointer text-sm">My Account</a>
            </li>
            <li>
              <a @click="navigateTo('/orders')" class="text-gray-400 hover:text-gold transition-colors duration-200 cursor-pointer text-sm">Order Tracking</a>
            </li>
            <li>
              <a href="#" class="text-gray-400 hover:text-gold transition-colors duration-200 text-sm">Shipping Info</a>
            </li>
            <li>
              <a href="#" class="text-gray-400 hover:text-gold transition-colors duration-200 text-sm">Returns</a>
            </li>
          </ul>
        </div>

        <!-- Contact -->
        <div>
          <h4 class="font-playfair text-base font-semibold mb-5 text-gold/90 uppercase tracking-wider text-xs">Contact</h4>
          <ul class="space-y-4">
            <li class="text-sm">
              <span class="block text-gray-400 mb-1">Email</span>
              <a href="mailto:contact@elixir.com" class="text-white hover:text-gold transition-colors">contact@elixir.com</a>
            </li>
            <li class="text-sm">
              <span class="block text-gray-400 mb-1">Phone</span>
              <a href="tel:+15551234567" class="text-white hover:text-gold transition-colors">+1 (555) 123-4567</a>
            </li>
            <li class="text-sm">
              <span class="block text-gray-400 mb-1">Address</span>
              <span class="text-white">123 Luxury Avenue<br>New York, NY 10001</span>
            </li>
          </ul>
        </div>
      </div>

      <!-- Bottom bar -->
      <div class="mt-16 pt-8 border-t border-white/10 flex flex-col md:flex-row justify-between items-center gap-6">
        <div class="flex space-x-5">
          <a href="#" class="w-10 h-10 rounded-full border border-white/10 flex items-center justify-center text-gray-400 hover:border-gold hover:text-gold hover:bg-gold/5 transition-all duration-200 group">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
          </a>
          <a href="#" class="w-10 h-10 rounded-full border border-white/10 flex items-center justify-center text-gray-400 hover:border-gold hover:text-gold hover:bg-gold/5 transition-all duration-200">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
          </a>
          <a href="#" class="w-10 h-10 rounded-full border border-white/10 flex items-center justify-center text-gray-400 hover:border-gold hover:text-gold hover:bg-gold/5 transition-all duration-200">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"/></svg>
          </a>
          <a href="#" class="w-10 h-10 rounded-full border border-white/10 flex items-center justify-center text-gray-400 hover:border-gold hover:text-gold hover:bg-gold/5 transition-all duration-200">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0c-6.627 0-12 5.372-12 12 0 5.084 3.163 9.426 7.627 11.174-.105-.949-.2-2.405.042-3.441.218-.937 1.407-5.965 1.407-5.965s-.359-.719-.359-1.782c0-1.668.967-2.914 2.171-2.914 1.023 0 1.518.769 1.518 1.69 0 1.029-.655 2.568-.994 3.995-.283 1.194.599 2.169 1.777 2.169 2.133 0 3.772-2.249 3.772-5.495 0-2.873-2.064-4.882-5.012-4.882-3.414 0-5.418 2.561-5.418 5.207 0 1.031.397 2.138.893 2.738.098.119.112.224.083.345l-.333 1.36c-.053.22-.174.267-.402.161-1.499-.698-2.436-2.889-2.436-4.649 0-3.785 2.75-7.262 7.929-7.262 4.163 0 7.398 2.967 7.398 6.931 0 4.136-2.607 7.464-6.227 7.464-1.216 0-2.359-.631-2.75-1.378l-.748 2.853c-.271 1.043-1.002 2.35-1.492 3.146 1.124.347 2.317.535 3.554.535 6.627 0 12-5.373 12-12 0-6.628-5.373-12-12-12z"/></svg>
          </a>
        </div>
        <div class="text-gray-500 text-sm">
          &copy; 2024 ÉLIXIR. All rights reserved.
        </div>
      </div>
    </div>
  </footer>
</template>
