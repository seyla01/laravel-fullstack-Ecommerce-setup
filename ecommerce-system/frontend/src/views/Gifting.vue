<script setup>
import { ref } from 'vue'

const services = ref([
  {
    id: 1,
    title: 'Personalized Engraving',
    description: 'Add a personal touch with custom engraving on your fragrance bottle. Perfect for special occasions and meaningful gifts.',
    price: 'From $25',
    icon: '✍️',
    features: ['Custom text or initials', 'Choice of fonts', 'Premium gold or silver finish']
  },
  {
    id: 2,
    title: 'Signature Gift Wrapping',
    description: 'Our signature luxury wrapping service featuring premium papers, silk ribbons, and wax seals for an unforgettable unboxing experience.',
    price: 'From $15',
    icon: '🎁',
    features: ['Hand-wrapped with care', 'Premium materials', 'Customizable ribbon colors']
  },
  {
    id: 3,
    title: 'Custom Fragrance Creation',
    description: 'Work with our master perfumers to create a bespoke fragrance tailored to your preferences or that of your loved one.',
    price: 'From $500',
    icon: '⚗️',
    features: ['Personal consultation', 'Unique formulation', 'Exclusive rights']
  },
  {
    id: 4,
    title: 'Luxury Gift Sets',
    description: 'Curated collections featuring our finest fragrances, beautifully presented in handcrafted boxes with complementary accessories.',
    price: 'From $150',
    icon: '📦',
    features: ['Multiple fragrances', 'Premium packaging', 'Exclusive accessories']
  }
])

const occasions = ref([
  'Weddings',
  'Anniversaries',
  'Birthdays',
  'Corporate Gifts',
  'Holidays',
  'Graduations'
])

const selectedService = ref(null)
const engravingText = ref('')
const wrappingStyle = ref('classic')
const giftMessage = ref('')

const selectService = (service) => {
  selectedService.value = service
}
</script>

<template>
  <div class="min-h-screen bg-surface-50">
    <!-- Hero Section -->
    <section class="relative h-screen flex items-center justify-center overflow-hidden">
      <div class="absolute inset-0 bg-gradient-to-br from-surface-900 via-surface-800 to-surface-950"></div>
      <div class="absolute inset-0 sensory-overlay"></div>
      
      <div class="relative z-10 text-center px-8 max-w-4xl mx-auto animate-fade-in">
        <h1 class="font-playfair text-6xl md:text-8xl text-surface-50 mb-6 tracking-tight">
          Bespoke Gifting
        </h1>
        <p class="text-xl md:text-2xl text-surface-200 mb-8 font-light leading-relaxed">
          Elevate your gifting experience with our personalized services. 
          From custom engraving to signature luxury unboxing, every detail 
          is crafted to create unforgettable moments.
        </p>
      </div>
    </section>

    <!-- Services Overview -->
    <section class="py-24 px-8 bg-white">
      <div class="max-w-6xl mx-auto">
        <h2 class="font-playfair text-4xl md:text-5xl text-surface-900 mb-4 text-center">
          Our Gifting Services
        </h2>
        <p class="text-surface-600 text-center mb-16 max-w-2xl mx-auto">
          Choose from our range of premium services to make your gift truly extraordinary.
        </p>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
          <div 
            v-for="service in services" 
            :key="service.id"
            @click="selectService(service)"
            class="luxury-card bg-surface-50 p-8 rounded-lg cursor-pointer border-2 transition-all"
            :class="selectedService?.id === service.id ? 'border-gold-600 bg-gold-50' : 'border-transparent hover:border-surface-300'"
          >
            <div class="text-4xl mb-4">{{ service.icon }}</div>
            <h3 class="font-playfair text-2xl text-surface-900 mb-3">{{ service.title }}</h3>
            <p class="text-surface-600 mb-4">{{ service.description }}</p>
            <p class="text-gold-600 font-semibold mb-4">{{ service.price }}</p>
            <ul class="space-y-2">
              <li 
                v-for="(feature, index) in service.features" 
                :key="index"
                class="flex items-center text-surface-700 text-sm"
              >
                <span class="w-1.5 h-1.5 bg-gold-600 rounded-full mr-2"></span>
                {{ feature }}
              </li>
            </ul>
          </div>
        </div>
      </div>
    </section>

    <!-- Customization Form -->
    <section v-if="selectedService" class="py-24 px-8 bg-surface-100">
      <div class="max-w-4xl mx-auto">
        <h2 class="font-playfair text-4xl md:text-5xl text-surface-900 mb-4 text-center">
          Customize Your Gift
        </h2>
        <p class="text-surface-600 text-center mb-12">
          Personalize your {{ selectedService.title.toLowerCase() }}
        </p>
        
        <div class="bg-white p-8 rounded-lg shadow-lg">
          <div class="space-y-8">
            <!-- Engraving Options -->
            <div v-if="selectedService.id === 1">
              <label class="block text-sm font-medium text-surface-700 mb-2">
                Engraving Text
              </label>
              <input
                v-model="engravingText"
                type="text"
                placeholder="Enter your custom text (max 20 characters)"
                maxlength="20"
                class="w-full px-4 py-3 border border-surface-300 rounded-lg focus:ring-2 focus:ring-gold-500 focus:border-transparent"
              />
              <p class="text-surface-500 text-sm mt-2">
                {{ engravingText.length }}/20 characters
              </p>
            </div>

            <!-- Wrapping Style -->
            <div v-if="selectedService.id === 2">
              <label class="block text-sm font-medium text-surface-700 mb-2">
                Wrapping Style
              </label>
              <div class="grid grid-cols-3 gap-4">
                <button
                  v-for="style in ['classic', 'modern', 'vintage']"
                  :key="style"
                  @click="wrappingStyle = style"
                  :class="[
                    'p-4 rounded-lg border-2 transition-all',
                    wrappingStyle === style 
                      ? 'border-gold-600 bg-gold-50' 
                      : 'border-surface-300 hover:border-surface-400'
                  ]"
                >
                  <span class="capitalize font-medium">{{ style }}</span>
                </button>
              </div>
            </div>

            <!-- Gift Message -->
            <div>
              <label class="block text-sm font-medium text-surface-700 mb-2">
                Gift Message
              </label>
              <textarea
                v-model="giftMessage"
                rows="4"
                placeholder="Add a personal message to your gift..."
                class="w-full px-4 py-3 border border-surface-300 rounded-lg focus:ring-2 focus:ring-gold-500 focus:border-transparent"
              ></textarea>
            </div>

            <!-- Occasion Selection -->
            <div>
              <label class="block text-sm font-medium text-surface-700 mb-2">
                Occasion
              </label>
              <div class="flex flex-wrap gap-2">
                <button
                  v-for="occasion in occasions"
                  :key="occasion"
                  class="px-4 py-2 border border-surface-300 rounded-full text-sm hover:border-gold-600 hover:text-gold-600 transition-colors"
                >
                  {{ occasion }}
                </button>
              </div>
            </div>

            <!-- Action Button -->
            <div class="pt-4">
              <button class="w-full py-4 bg-gold-600 text-surface-50 font-playfair text-lg hover:bg-gold-700 transition-colors rounded-lg">
                Add to Cart - {{ selectedService.price }}
              </button>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Gift Guide -->
    <section class="py-24 px-8 bg-surface-900 text-surface-50">
      <div class="max-w-6xl mx-auto">
        <h2 class="font-playfair text-4xl md:text-5xl mb-4 text-center">
          Gift Guide
        </h2>
        <p class="text-surface-300 text-center mb-16 max-w-2xl mx-auto">
          Find the perfect fragrance for every occasion and recipient.
        </p>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
          <div class="bg-surface-800 p-8 rounded-lg luxury-card">
            <h3 class="font-playfair text-2xl mb-4">For Him</h3>
            <p class="text-surface-400 mb-6">
              Bold and sophisticated scents featuring woody, spicy, and oriental notes.
            </p>
            <ul class="space-y-2 text-surface-300">
              <li>• Woody & Amber</li>
              <li>• Spicy & Warm</li>
              <li>• Fresh & Aquatic</li>
            </ul>
          </div>
          
          <div class="bg-surface-800 p-8 rounded-lg luxury-card">
            <h3 class="font-playfair text-2xl mb-4">For Her</h3>
            <p class="text-surface-400 mb-6">
              Elegant and feminine fragrances with floral, fruity, and gourmand notes.
            </p>
            <ul class="space-y-2 text-surface-300">
              <li>• Floral & Romantic</li>
              <li>• Fruity & Fresh</li>
              <li>• Oriental & Sensual</li>
            </ul>
          </div>
          
          <div class="bg-surface-800 p-8 rounded-lg luxury-card">
            <h3 class="font-playfair text-2xl mb-4">Unisex</h3>
            <p class="text-surface-400 mb-6">
              Versatile scents that transcend traditional gender boundaries.
            </p>
            <ul class="space-y-2 text-surface-300">
              <li>• Citrus & Fresh</li>
              <li>• Green & Herbal</li>
              <li>• Clean & Minimal</li>
            </ul>
          </div>
        </div>
      </div>
    </section>

    <!-- Corporate Gifting -->
    <section class="py-24 px-8 bg-white">
      <div class="max-w-6xl mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center">
          <div>
            <h2 class="font-playfair text-4xl md:text-5xl text-surface-900 mb-6">
              Corporate Gifting
            </h2>
            <p class="text-surface-600 text-lg mb-6 leading-relaxed">
              Impress clients and employees with our premium corporate gifting solutions. 
              From personalized fragrance sets to bulk orders with custom branding, 
              we create memorable gifts that reflect your company's values.
            </p>
            <ul class="space-y-4 mb-8">
              <li class="flex items-start">
                <span class="w-2 h-2 bg-gold-600 rounded-full mr-3 mt-2"></span>
                <span class="text-surface-700">Bulk ordering with volume discounts</span>
              </li>
              <li class="flex items-start">
                <span class="w-2 h-2 bg-gold-600 rounded-full mr-3 mt-2"></span>
                <span class="text-surface-700">Custom branding and packaging options</span>
              </li>
              <li class="flex items-start">
                <span class="w-2 h-2 bg-gold-600 rounded-full mr-3 mt-2"></span>
                <span class="text-surface-700">Dedicated account manager</span>
              </li>
              <li class="flex items-start">
                <span class="w-2 h-2 bg-gold-600 rounded-full mr-3 mt-2"></span>
                <span class="text-surface-700">Worldwide shipping</span>
              </li>
            </ul>
            <button class="px-8 py-4 bg-surface-900 text-surface-50 font-playfair text-lg hover:bg-surface-800 transition-colors rounded-lg">
              Contact Corporate Sales
            </button>
          </div>
          <div class="aspect-square bg-surface-100 flex items-center justify-center">
            <span class="text-surface-400 font-playfair text-2xl">Corporate Gifting Image</span>
          </div>
        </div>
      </div>
    </section>

    <!-- Call to Action -->
    <section class="py-24 px-8 bg-surface-100">
      <div class="max-w-4xl mx-auto text-center">
        <h2 class="font-playfair text-4xl md:text-5xl text-surface-900 mb-6">
          Create Unforgettable Moments
        </h2>
        <p class="text-surface-600 text-lg mb-8 max-w-2xl mx-auto">
          Let us help you craft the perfect gift. Our team is here to assist 
          you in creating a truly memorable gifting experience.
        </p>
        <div class="flex gap-4 justify-center">
          <router-link 
            to="/fragrance-library"
            class="px-8 py-4 bg-gold-600 text-surface-50 font-playfair text-lg hover:bg-gold-700 transition-all duration-300 rounded-lg"
          >
            Browse Fragrances
          </router-link>
          <button class="px-8 py-4 border-2 border-surface-900 text-surface-900 font-playfair text-lg hover:bg-surface-900 hover:text-surface-50 transition-all duration-300 rounded-lg">
            Contact Concierge
          </button>
        </div>
      </div>
    </section>
  </div>
</template>
