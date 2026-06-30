<script setup>
import { ref, onMounted, onBeforeUnmount } from 'vue'
import { useRouter } from 'vue-router'
import { getHomeData } from '../api/products'
import ProductCard from '../components/ProductCard.vue'
import Loading from '../components/Loading.vue'
import Mainlayout from '../layouts/Mainlayout.vue'

const router = useRouter()

const products = ref([])
const categories = ref([])
const bestsellers = ref([])
const newArrivals = ref([])
const loading = ref(true)

// Signature element: a cursor-following "scent trail" of soft gold particles
// that drift behind the pointer inside the hero — a quiet nod to fragrance
// dispersing through air. Disabled if the user prefers reduced motion.
const heroRef = ref(null)
const trailDots = ref([])
let dotId = 0
let prefersReducedMotion = false

const handleHeroMove = (e) => {
  if (prefersReducedMotion) return
  const rect = heroRef.value.getBoundingClientRect()
  const x = e.clientX - rect.left
  const y = e.clientY - rect.top
  const id = dotId++
  trailDots.value.push({ id, x, y })
  if (trailDots.value.length > 18) trailDots.value.shift()
  setTimeout(() => {
    trailDots.value = trailDots.value.filter((d) => d.id !== id)
  }, 900)
}

// Scroll-reveal: sections fade/rise into place once, no scattered effects
const revealRefs = ref([])
const registerReveal = (el) => {
  if (el) revealRefs.value.push(el)
}
let observer = null

const fetchHome = async () => {
  try {
    const response = await getHomeData()
    products.value = response.data.products || []
    categories.value = response.data.categories || []
    bestsellers.value = response.data.bestsellers || []
    newArrivals.value = response.data.new_arrivals || []
  } catch (error) {
    console.error('Failed to fetch home data:', error)
  } finally {
    loading.value = false
  }
}

const navigateToProducts = () => {
  router.push('/products')
}

const navigateToCategory = (categoryId) => {
  router.push(`/categories/${categoryId}`)
}

onMounted(() => {
  fetchHome()

  prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches

  observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible')
          observer.unobserve(entry.target)
        }
      })
    },
    { threshold: 0.15 }
  )
  revealRefs.value.forEach((el) => observer.observe(el))
})

onBeforeUnmount(() => {
  if (observer) observer.disconnect()
})
</script>

<template>
  <Mainlayout>
    <!-- Hero Section -->
    <section
      ref="heroRef"
      @mousemove="handleHeroMove"
      class="relative min-h-[92vh] flex items-center overflow-hidden bg-[#0B0B0A]"
    >
      <div class="absolute inset-0 bg-[radial-gradient(circle_at_70%_30%,rgba(212,175,55,0.10),transparent_60%)]"></div>
      <div class="absolute inset-0 sensory-overlay"></div>

      <!-- scent-trail dots -->
      <span
        v-for="dot in trailDots"
        :key="dot.id"
        class="scent-dot"
        :style="{ left: dot.x + 'px', top: dot.y + 'px' }"
      ></span>

      <div class="relative z-10 grid grid-cols-1 lg:grid-cols-[1.1fr_0.9fr] gap-12 max-w-7xl mx-auto px-8 w-full items-center">
        <div class="text-left">
          <span class="block text-gold/80 text-xs uppercase tracking-[0.3em] mb-6">
            Maison de Parfum — Est. 1921
          </span>
          <h1 class="font-playfair text-6xl md:text-7xl lg:text-8xl text-white leading-[0.95] mb-8 tracking-tight">
            Scent is
            <span class="text-gradient-gold block">memory, bottled.</span>
          </h1>
          <p class="text-gray-400 text-lg max-w-md mb-10 leading-relaxed font-light">
            ÉLIXIR fragrances are composed in small batches by perfumers who treat
            each note as a sentence in a longer story — yours.
          </p>
          <div class="flex flex-col sm:flex-row gap-4">
            <button @click="navigateToProducts" class="btn-luxury">
              Explore the Collection
            </button>
            <router-link to="/heritage" class="btn-outline-luxury">
              Our Heritage
            </router-link>
          </div>
        </div>

        <div class="hidden lg:flex justify-center">
          <div class="hero-bottle-frame">
            <div class="hero-bottle-glow"></div>
            <span class="font-playfair text-2xl text-white/70 tracking-widest">ÉLIXIR</span>
          </div>
        </div>
      </div>

      <div class="absolute bottom-8 left-0 right-0 flex justify-center text-gray-500 text-xs uppercase tracking-[0.25em]">
        Scroll to discover
      </div>
    </section>

    <!-- Curated Collections -->
    <section :ref="registerReveal" class="reveal py-28 px-8 bg-[#FAF8F5]">
      <div class="max-w-7xl mx-auto">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between mb-16 gap-4">
          <h2 class="font-playfair text-4xl md:text-5xl text-gray-900">
            Curated Collections
          </h2>
          <p class="text-gray-600 max-w-sm">
            Three fragrance families, three distinct moods — chosen by how you
            want to be remembered.
          </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
          <div
            v-for="category in categories.slice(0, 3)"
            :key="category.id"
            @click="navigateToCategory(category.id)"
            class="luxury-card luxury-card-gold bg-white p-8 cursor-pointer group"
          >
            <h3 class="font-playfair text-2xl text-gray-900 mb-3 group-hover:text-gold transition-colors">
              {{ category.name }}
            </h3>
            <p class="text-gray-600">{{ category.description }}</p>
            <span class="inline-block mt-4 text-sm text-gold opacity-0 group-hover:opacity-100 transition-opacity">
              Discover →
            </span>
          </div>
        </div>
      </div>
    </section>

    <!-- Bestsellers -->
    <section :ref="registerReveal" class="reveal py-28 px-8 bg-white">
      <div class="max-w-7xl mx-auto">
        <h2 class="font-playfair text-4xl md:text-5xl text-gray-900 mb-4 text-center">
          Beloved Fragrances
        </h2>
        <p class="text-gray-600 text-center mb-16 max-w-2xl mx-auto">
          The scents our clients return to, season after season.
        </p>

        <div v-if="loading" class="flex justify-center">
          <Loading text="Loading fragrances..." />
        </div>

        <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
          <ProductCard
            v-for="product in bestsellers.slice(0, 4)"
            :key="product.id"
            :product="product"
          />
        </div>
      </div>
    </section>

    <!-- New Arrivals -->
    <section :ref="registerReveal" class="reveal py-28 px-8 bg-[#FAF8F5]">
      <div class="max-w-7xl mx-auto">
        <h2 class="font-playfair text-4xl md:text-5xl text-gray-900 mb-4 text-center">
          New Arrivals
        </h2>
        <p class="text-gray-600 text-center mb-16 max-w-2xl mx-auto">
          The newest chapters in the ÉLIXIR story.
        </p>

        <div v-if="loading" class="flex justify-center">
          <Loading text="Loading new arrivals..." />
        </div>

        <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
          <ProductCard
            v-for="product in newArrivals.slice(0, 4)"
            :key="product.id"
            :product="product"
          />
        </div>
      </div>
    </section>

    <!-- The House & Heritage Preview -->
    <section :ref="registerReveal" class="reveal py-28 px-8 bg-[#0B0B0A] text-white">
      <div class="max-w-4xl mx-auto text-center">
        <span class="block text-gold/70 text-xs uppercase tracking-[0.3em] mb-6">Since 1921</span>
        <h2 class="font-playfair text-4xl md:text-5xl mb-6">A Century of Craft</h2>
        <p class="text-gray-400 text-lg mb-10 leading-relaxed">
          ÉLIXIR began in a single Grasse workshop and has never left it in
          spirit. Every bottle is still composed by hand, tested by nose, and
          finished with the same patience that founded the house.
        </p>
        <router-link to="/heritage" class="btn-luxury">
          Discover Our Story
        </router-link>
      </div>
    </section>

    <!-- Bespoke Gifting -->
    <section :ref="registerReveal" class="reveal py-28 px-8 bg-[#FAF8F5]">
      <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center">
          <div>
            <h2 class="font-playfair text-4xl md:text-5xl text-gray-900 mb-6">
              Bespoke Gifting
            </h2>
            <p class="text-gray-600 text-lg mb-6">
              A gift from ÉLIXIR is composed, not just wrapped. Choose
              engraving, signature packaging, or a fragrance built from
              scratch for the person you're giving it to.
            </p>
            <ul class="space-y-4 mb-8">
              <li class="flex items-center text-gray-700">
                <span class="w-1.5 h-1.5 bg-gold rounded-full mr-3"></span>
                Personalized Engraving
              </li>
              <li class="flex items-center text-gray-700">
                <span class="w-1.5 h-1.5 bg-gold rounded-full mr-3"></span>
                Signature Gift Wrapping
              </li>
              <li class="flex items-center text-gray-700">
                <span class="w-1.5 h-1.5 bg-gold rounded-full mr-3"></span>
                Custom Fragrance Creation
              </li>
            </ul>
            <router-link to="/gifting" class="btn-luxury">
              Explore Gifting Services
            </router-link>
          </div>
          <div class="aspect-square bg-gradient-to-br from-[#F4E4BC] to-[#D4AF37] flex items-center justify-center rounded-lg luxury-card">
            <span class="text-gray-700 font-playfair text-2xl">Luxury Gifting</span>
          </div>
        </div>
      </div>
    </section>

    <!-- Promotional Banner -->
    <section :ref="registerReveal" class="reveal relative py-28 px-8 bg-gradient-to-r from-[#0B0B0A] to-[#1A1A1A] overflow-hidden">
      <div class="absolute inset-0 sensory-overlay"></div>
      <div class="relative z-10 max-w-7xl mx-auto text-center">
        <span class="inline-block px-4 py-2 border border-gold/40 text-gold text-xs font-medium uppercase tracking-[0.25em] mb-6">
          Limited Time
        </span>
        <h2 class="font-playfair text-4xl md:text-6xl text-white mb-6">
          Complimentary Gift Wrapping
        </h2>
        <p class="text-gray-400 text-lg mb-10 max-w-2xl mx-auto">
          On every order over $150, wrapped the way it's meant to be opened.
        </p>
        <router-link to="/products" class="btn-luxury">
          Shop Now
        </router-link>
      </div>
    </section>

    <!-- Customer Reviews -->
    <section :ref="registerReveal" class="reveal py-28 px-8 bg-white">
      <div class="max-w-7xl mx-auto">
        <h2 class="font-playfair text-4xl md:text-5xl text-gray-900 mb-4 text-center">
          What Our Clients Say
        </h2>
        <p class="text-gray-600 text-center mb-16 max-w-2xl mx-auto">
          Real words, from people who wear ÉLIXIR every day.
        </p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
          <div class="luxury-card bg-[#FAF8F5] p-8">
            <div class="flex text-gold mb-4">
              <svg v-for="n in 5" :key="n" class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
              </svg>
            </div>
            <p class="text-gray-600 italic mb-6">
              "The most exquisite fragrance I've ever worn. The complexity and
              longevity are unmatched. ÉLIXIR has become my signature scent."
            </p>
            <div class="flex items-center">
              <div class="w-12 h-12 bg-gray-300 rounded-full mr-4"></div>
              <div>
                <p class="font-semibold text-gray-900">Alexandra M.</p>
                <p class="text-sm text-gray-500">Verified Buyer</p>
              </div>
            </div>
          </div>

          <div class="luxury-card bg-[#FAF8F5] p-8">
            <div class="flex text-gold mb-4">
              <svg v-for="n in 5" :key="n" class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
              </svg>
            </div>
            <p class="text-gray-600 italic mb-6">
              "Exceptional quality and attention to detail. The packaging
              alone speaks to the luxury experience. Highly recommend."
            </p>
            <div class="flex items-center">
              <div class="w-12 h-12 bg-gray-300 rounded-full mr-4"></div>
              <div>
                <p class="font-semibold text-gray-900">James W.</p>
                <p class="text-sm text-gray-500">Verified Buyer</p>
              </div>
            </div>
          </div>

          <div class="luxury-card bg-[#FAF8F5] p-8">
            <div class="flex text-gold mb-4">
              <svg v-for="n in 5" :key="n" class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
              </svg>
            </div>
            <p class="text-gray-600 italic mb-6">
              "A truly transformative experience. The fragrance evolves
              beautifully throughout the day. Worth every penny."
            </p>
            <div class="flex items-center">
              <div class="w-12 h-12 bg-gray-300 rounded-full mr-4"></div>
              <div>
                <p class="font-semibold text-gray-900">Sophie L.</p>
                <p class="text-sm text-gray-500">Verified Buyer</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Newsletter -->
    <section :ref="registerReveal" class="reveal py-28 px-8 bg-[#0B0B0A]">
      <div class="max-w-3xl mx-auto text-center">
        <h2 class="font-playfair text-4xl md:text-5xl text-white mb-4">
          Join Our Inner Circle
        </h2>
        <p class="text-gray-400 text-lg mb-8">
          New collections, private offers, and notes on the art of perfumery —
          before anyone else hears of them.
        </p>
        <form class="flex flex-col sm:flex-row gap-4 justify-center">
          <input
            type="email"
            placeholder="Enter your email"
            class="px-6 py-4 bg-white/5 border border-white/15 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-gold flex-1 max-w-md transition-colors"
          />
          <button type="submit" class="btn-luxury">
            Subscribe
          </button>
        </form>
        <p class="text-gray-500 text-sm mt-4">
          By subscribing, you agree to our Privacy Policy and consent to
          receive updates.
        </p>
      </div>
    </section>
  </Mainlayout>
</template>

<style scoped>
/* Scroll-reveal: one quiet rise-and-fade per section, no scattered effects */
.reveal {
  opacity: 0;
  transform: translateY(24px);
  transition: opacity 0.7s ease, transform 0.7s ease;
}
.reveal.is-visible {
  opacity: 1;
  transform: translateY(0);
}
@media (prefers-reduced-motion: reduce) {
  .reveal {
    transition: none;
    opacity: 1;
    transform: none;
  }
}

/* Signature hero element: bottle silhouette with a slow ambient glow */
.hero-bottle-frame {
  position: relative;
  width: 280px;
  height: 380px;
  border: 1px solid rgba(212, 175, 55, 0.25);
  border-radius: 4px;
  display: flex;
  align-items: center;
  justify-content: center;
}
.hero-bottle-glow {
  position: absolute;
  inset: -40px;
  background: radial-gradient(circle, rgba(212, 175, 55, 0.18), transparent 70%);
  animation: pulse-glow 6s ease-in-out infinite;
}
@keyframes pulse-glow {
  0%, 100% { opacity: 0.5; transform: scale(1); }
  50% { opacity: 0.9; transform: scale(1.08); }
}

/* Scent trail dots that follow the cursor in the hero, then dissolve */
.scent-dot {
  position: absolute;
  width: 6px;
  height: 6px;
  border-radius: 50%;
  background: rgba(212, 175, 55, 0.55);
  pointer-events: none;
  transform: translate(-50%, -50%);
  animation: dot-fade 0.9s ease forwards;
}
@keyframes dot-fade {
  0% { opacity: 0.8; transform: translate(-50%, -50%) scale(1); }
  100% { opacity: 0; transform: translate(-50%, -50%) scale(2.2); }
}
</style>