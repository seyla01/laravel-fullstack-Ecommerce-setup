<script setup>
import { ref, watch, computed } from 'vue'

const props = defineProps({
  product: {
    type: Object,
    default: () => ({})
  },
  categories: {
    type: Array,
    default: () => []
  },
  loading: {
    type: Boolean,
    default: false
  }
})

const emit = defineEmits(['submit'])

const form = ref({
  name: '',
  description: '',
  price: '',
  category_id: '',
  stock: '',
  images: []
})

const errors = ref({})
const imagePreviews = ref([])

watch(() => props.product, (newProduct) => {
  if (newProduct && newProduct.id) {
    form.value = {
      name: newProduct.name || '',
      description: newProduct.description || '',
      price: newProduct.price || '',
      category_id: newProduct.category_id || '',
      stock: newProduct.stock || '',
      images: []
    }
    if (newProduct.images && Array.isArray(newProduct.images)) {
      imagePreviews.value = newProduct.images
    }
  }
}, { immediate: true })

const handleImageUpload = (event) => {
  const files = Array.from(event.target.files)
  files.forEach(file => {
    if (file.type.startsWith('image/')) {
      form.value.images.push(file)
      const reader = new FileReader()
      reader.onload = (e) => {
        imagePreviews.value.push(e.target.result)
      }
      reader.readAsDataURL(file)
    }
  })
}

const removeImage = (index) => {
  imagePreviews.value.splice(index, 1)
  form.value.images.splice(index, 1)
}

const handleSubmit = () => {
  errors.value = {}
  
  if (!form.value.name) {
    errors.value.name = 'Name is required'
  }
  
  if (!form.value.price) {
    errors.value.price = 'Price is required'
  }
  
  if (!form.value.category_id) {
    errors.value.category_id = 'Category is required'
  }
  
  if (!form.value.stock && form.value.stock !== 0) {
    errors.value.stock = 'Stock is required'
  }
  
  if (Object.keys(errors.value).length === 0) {
    emit('submit', form.value)
  }
}

const formatPrice = (value) => {
  if (!value) return ''
  return parseFloat(value).toFixed(2)
}
</script>

<template>
  <form @submit.prevent="handleSubmit" class="space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Name *</label>
        <input
          v-model="form.name"
          type="text"
          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gold focus:border-transparent"
          :class="{ 'border-red-500': errors.name }"
        />
        <p v-if="errors.name" class="mt-1 text-sm text-red-600">{{ errors.name }}</p>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Price ($) *</label>
        <input
          v-model="form.price"
          type="number"
          step="0.01"
          min="0"
          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gold focus:border-transparent"
          :class="{ 'border-red-500': errors.price }"
        />
        <p v-if="errors.price" class="mt-1 text-sm text-red-600">{{ errors.price }}</p>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Category *</label>
        <select
          v-model="form.category_id"
          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gold focus:border-transparent"
          :class="{ 'border-red-500': errors.category_id }"
        >
          <option value="">Select a category</option>
          <option v-for="category in categories" :key="category.id" :value="category.id">
            {{ category.name }}
          </option>
        </select>
        <p v-if="errors.category_id" class="mt-1 text-sm text-red-600">{{ errors.category_id }}</p>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Stock (Inventory) *</label>
        <input
          v-model="form.stock"
          type="number"
          min="0"
          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gold focus:border-transparent"
          :class="{ 'border-red-500': errors.stock }"
        />
        <p v-if="errors.stock" class="mt-1 text-sm text-red-600">{{ errors.stock }}</p>
      </div>
    </div>

    <div>
      <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
      <textarea
        v-model="form.description"
        rows="4"
        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gold focus:border-transparent"
        placeholder="Enter product description..."
      ></textarea>
    </div>

    <div>
      <label class="block text-sm font-medium text-gray-700 mb-2">Images</label>
      <input
        type="file"
        accept="image/*"
        multiple
        @change="handleImageUpload"
        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gold focus:border-transparent"
      />
      <p class="mt-1 text-sm text-gray-500">You can select multiple images</p>
    </div>

    <div v-if="imagePreviews.length > 0" class="grid grid-cols-4 gap-4">
      <div 
        v-for="(preview, index) in imagePreviews" 
        :key="index"
        class="relative group"
      >
        <img 
          :src="preview" 
          alt="Product preview" 
          class="w-full h-24 object-cover rounded-lg border border-gray-200"
        />
        <button
          @click="removeImage(index)"
          class="absolute top-1 right-1 p-1 bg-red-500 text-white rounded-full opacity-0 group-hover:opacity-100 transition-opacity"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
          </svg>
        </button>
      </div>
    </div>

    <div class="flex justify-end gap-3">
      <slot name="cancel-button"></slot>
      <button
        type="submit"
        :disabled="loading"
        class="px-6 py-2 bg-gold text-white rounded-lg hover:bg-amber-600 transition-colors disabled:bg-gray-400 disabled:cursor-not-allowed"
      >
        {{ loading ? 'Saving...' : (product?.id ? 'Update' : 'Create') }}
      </button>
    </div>
  </form>
</template>
