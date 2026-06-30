<script setup>
import { ref } from 'vue'

const timeline = ref([
  {
    year: '1892',
    title: 'The Beginning',
    description: 'Essence de Luxe was founded in Grasse, France, the perfume capital of the world, by master perfumer Henri Laurent.'
  },
  {
    year: '1925',
    title: 'Royal Recognition',
    description: 'Our signature fragrance "Éclat Royal" was commissioned by the French royal family, establishing our reputation for excellence.'
  },
  {
    year: '1960',
    title: 'Global Expansion',
    description: 'Opening our first boutique in Paris, followed by locations in London and New York, bringing French perfumery to the world.'
  },
  {
    year: '1985',
    title: 'Sustainable Innovation',
    description: 'Pioneering eco-friendly extraction methods and partnering with ethical ingredient suppliers.'
  },
  {
    year: '2010',
    title: 'Modern Renaissance',
    description: 'Launching our contemporary collection while honoring traditional craftsmanship techniques.'
  },
  {
    year: '2024',
    title: 'Digital Heritage',
    description: 'Bringing our legacy to the digital age while maintaining the artistry and soul of perfumery.'
  }
])

const values = ref([
  {
    icon: '🌿',
    title: 'Sustainable Sourcing',
    description: 'We partner with ethical suppliers who share our commitment to environmental stewardship and fair trade practices.'
  },
  {
    icon: '🎨',
    title: 'Artisanal Craftsmanship',
    description: 'Each fragrance is handcrafted by master perfumers using time-honored techniques passed down through generations.'
  },
  {
    icon: '⚗️',
    title: 'Scientific Excellence',
    description: 'Combining traditional artistry with modern science to create fragrances of exceptional quality and longevity.'
  },
  {
    icon: '🌍',
    title: 'Global Heritage',
    description: 'Sourcing the finest ingredients from around the world while respecting local communities and traditions.'
  }
])

const artisans = ref([
  {
    name: 'Marie Laurent',
    role: 'Master Perfumer',
    years: '25 years',
    description: 'Fourth-generation perfumer continuing the family legacy of creating signature scents.'
  },
  {
    name: 'Jean-Pierre Moreau',
    role: 'Ingredient Specialist',
    years: '18 years',
    description: 'Expert in rare botanical ingredients and sustainable sourcing practices.'
  },
  {
    name: 'Sophie Chen',
    role: 'Creative Director',
    years: '12 years',
    description: 'Bridging traditional perfumery with contemporary artistic vision.'
  }
])
</script>

<template>
  <div class="min-h-screen bg-surface-50">
    <!-- Hero Section -->
    <section class="relative h-screen flex items-center justify-center overflow-hidden">
      <div class="absolute inset-0 bg-gradient-to-br from-surface-900 via-surface-800 to-surface-950"></div>
      <div class="absolute inset-0 sensory-overlay"></div>
      
      <div class="relative z-10 text-center px-8 max-w-4xl mx-auto animate-fade-in">
        <h1 class="font-playfair text-6xl md:text-8xl text-surface-50 mb-6 tracking-tight">
          Our Heritage
        </h1>
        <p class="text-xl md:text-2xl text-surface-200 mb-8 font-light leading-relaxed">
          A legacy of craftsmanship spanning over a century, where tradition meets innovation 
          in the art of perfumery.
        </p>
      </div>
    </section>

    <!-- Our Story -->
    <section class="py-24 px-8 bg-white">
      <div class="max-w-6xl mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center">
          <div>
            <h2 class="font-playfair text-4xl md:text-5xl text-surface-900 mb-6">
              The Art of Perfumery
            </h2>
            <p class="text-surface-600 text-lg mb-6 leading-relaxed">
              Since 1892, Essence de Luxe has been at the forefront of perfumery, 
              creating fragrances that capture the essence of luxury and sophistication. 
              Our journey began in the heart of Grasse, France, where the finest 
              ingredients have been cultivated for centuries.
            </p>
            <p class="text-surface-600 text-lg mb-6 leading-relaxed">
              Today, we continue to honor our heritage while embracing innovation, 
              crafting scents that tell stories and evoke memories. Each bottle is a 
              testament to our commitment to excellence and our passion for the art 
              of fragrance.
            </p>
          </div>
          <div class="aspect-square bg-surface-100 flex items-center justify-center">
            <span class="text-surface-400 font-playfair text-2xl">Heritage Image</span>
          </div>
        </div>
      </div>
    </section>

    <!-- Timeline -->
    <section class="py-24 px-8 bg-surface-100">
      <div class="max-w-6xl mx-auto">
        <h2 class="font-playfair text-4xl md:text-5xl text-surface-900 mb-4 text-center">
          Our Journey
        </h2>
        <p class="text-surface-600 text-center mb-16 max-w-2xl mx-auto">
          Over a century of excellence, marked by innovation and tradition.
        </p>
        
        <div class="relative">
          <!-- Timeline Line -->
          <div class="absolute left-1/2 transform -translate-x-1/2 h-full w-0.5 bg-gold-400 hidden md:block"></div>
          
          <div class="space-y-12">
            <div 
              v-for="(item, index) in timeline" 
              :key="index"
              class="relative flex flex-col md:flex-row items-center"
              :class="index % 2 === 0 ? 'md:flex-row' : 'md:flex-row-reverse'"
            >
              <div class="flex-1">
                <div 
                  class="bg-white p-8 rounded-lg shadow-lg luxury-card"
                  :class="index % 2 === 0 ? 'md:mr-8' : 'md:ml-8'"
                >
                  <span class="text-gold-600 font-playfair text-2xl font-bold">{{ item.year }}</span>
                  <h3 class="font-playfair text-xl text-surface-900 mt-2 mb-3">{{ item.title }}</h3>
                  <p class="text-surface-600">{{ item.description }}</p>
                </div>
              </div>
              
              <div class="hidden md:flex w-12 h-12 bg-gold-600 rounded-full items-center justify-center z-10">
                <span class="text-surface-50 font-bold">{{ index + 1 }}</span>
              </div>
              
              <div class="flex-1"></div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Our Values -->
    <section class="py-24 px-8 bg-surface-900 text-surface-50">
      <div class="max-w-6xl mx-auto">
        <h2 class="font-playfair text-4xl md:text-5xl mb-4 text-center">
          Our Values
        </h2>
        <p class="text-surface-300 text-center mb-16 max-w-2xl mx-auto">
          The principles that guide everything we do.
        </p>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
          <div 
            v-for="(value, index) in values" 
            :key="index"
            class="bg-surface-800 p-8 rounded-lg luxury-card"
          >
            <div class="text-4xl mb-4">{{ value.icon }}</div>
            <h3 class="font-playfair text-xl text-surface-50 mb-3">{{ value.title }}</h3>
            <p class="text-surface-400">{{ value.description }}</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Our Artisans -->
    <section class="py-24 px-8 bg-white">
      <div class="max-w-6xl mx-auto">
        <h2 class="font-playfair text-4xl md:text-5xl text-surface-900 mb-4 text-center">
          Meet Our Artisans
        </h2>
        <p class="text-surface-600 text-center mb-16 max-w-2xl mx-auto">
          The master craftsmen behind our exceptional fragrances.
        </p>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
          <div 
            v-for="(artisan, index) in artisans" 
            :key="index"
            class="text-center luxury-card"
          >
            <div class="aspect-square bg-surface-100 rounded-full mb-6 flex items-center justify-center mx-auto w-48 h-48">
              <span class="text-surface-400">Portrait</span>
            </div>
            <h3 class="font-playfair text-2xl text-surface-900 mb-1">{{ artisan.name }}</h3>
            <p class="text-gold-600 font-medium mb-3">{{ artisan.role }}</p>
            <p class="text-surface-500 text-sm mb-4">{{ artisan.years }} with Essence de Luxe</p>
            <p class="text-surface-600">{{ artisan.description }}</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Sustainability -->
    <section class="py-24 px-8 bg-surface-100">
      <div class="max-w-6xl mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center">
          <div class="aspect-square bg-surface-200 flex items-center justify-center">
            <span class="text-surface-400 font-playfair text-2xl">Sustainability Image</span>
          </div>
          <div>
            <h2 class="font-playfair text-4xl md:text-5xl text-surface-900 mb-6">
              Our Commitment to Sustainability
            </h2>
            <p class="text-surface-600 text-lg mb-6 leading-relaxed">
              At Essence de Luxe, we believe that luxury and sustainability go hand in hand. 
              We are committed to reducing our environmental footprint while maintaining 
              the exceptional quality our customers expect.
            </p>
            <ul class="space-y-4 mb-8">
              <li class="flex items-start">
                <span class="w-2 h-2 bg-gold-600 rounded-full mr-3 mt-2"></span>
                <span class="text-surface-700">Ethically sourced ingredients from certified suppliers</span>
              </li>
              <li class="flex items-start">
                <span class="w-2 h-2 bg-gold-600 rounded-full mr-3 mt-2"></span>
                <span class="text-surface-700">Eco-friendly packaging made from recycled materials</span>
              </li>
              <li class="flex items-start">
                <span class="w-2 h-2 bg-gold-600 rounded-full mr-3 mt-2"></span>
                <span class="text-surface-700">Carbon-neutral production facilities</span>
              </li>
              <li class="flex items-start">
                <span class="w-2 h-2 bg-gold-600 rounded-full mr-3 mt-2"></span>
                <span class="text-surface-700">Support for local communities in ingredient sourcing regions</span>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </section>

    <!-- Call to Action -->
    <section class="py-24 px-8 bg-surface-900 text-surface-50">
      <div class="max-w-4xl mx-auto text-center">
        <h2 class="font-playfair text-4xl md:text-5xl mb-6">
          Experience Our Heritage
        </h2>
        <p class="text-surface-300 text-lg mb-8 max-w-2xl mx-auto">
          Discover the fragrances that have defined luxury for over a century. 
          Each scent is a chapter in our ongoing story.
        </p>
        <router-link 
          to="/fragrance-library"
          class="inline-block px-8 py-4 bg-gold-600 text-surface-50 font-playfair text-lg hover:bg-gold-700 transition-all duration-300"
        >
          Explore Our Collection
        </router-link>
      </div>
    </section>
  </div>
</template>
