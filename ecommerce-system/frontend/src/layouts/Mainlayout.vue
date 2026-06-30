<script setup>
import { useRoute } from 'vue-router'
import Navbar from '../components/Navbar.vue'
import Footer from '../components/Footer.vue'

const route = useRoute()

// Pages that should show the inline hero banner (above the page hero)
const heroPages = new Set(['/'])
const showHero = heroPages.has(route.path)
</script>

<template>
  <div class="min-h-screen flex flex-col bg-surface-50">
    <Navbar />

    <!-- Main Content (pt-20 accounts for fixed navbar) -->
    <main class="flex-1 pt-20">
      <slot />
    </main>

    <Footer />
  </div>
</template>
