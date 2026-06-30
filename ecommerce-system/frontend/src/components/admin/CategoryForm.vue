<script setup>
import { ref, watch } from 'vue'

const props = defineProps({
  category: {
    type: Object,
    default: () => ({})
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
  image: null
})

const errors = ref({})

watch(() => props.category, (newCategory) => {
  if (newCategory && newCategory.id) {
    form.value = {
      name: newCategory.name || '',
      description: newCategory.description || '',
      image: null
    }
  }
}, { immediate: true })

const handleImageUpload = (event) => {
  const file = event.target.files[0]
  if (file) {
    form.value.image = file
  }
}

const handleSubmit = () => {
  errors.value = {}
  
  if (!form.value.name) {
    errors.value.name = 'Name is required'
  }
  
  if (Object.keys(errors.value).length === 0) {
    emit('submit', form.value)
  }
}
</script>

<template>
  <form @submit.prevent="handleSubmit" class="space-y-6">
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
      <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
      <textarea
        v-model="form.description"
        rows="4"
        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gold focus:border-transparent"
        placeholder="Enter category description..."
      ></textarea>
    </div>

    <div>
      <label class="block text-sm font-medium text-gray-700 mb-2">Image</label>
      <input
        type="file"
        accept="image/*"
        @change="handleImageUpload"
        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gold focus:border-transparent"
      />
      <p v-if="category?.image && !form.image" class="mt-2 text-sm text-gray-500">
        Current image: {{ category.image }}
      </p>
    </div>

    <div class="flex justify-end gap-3">
      <slot name="cancel-button"></slot>
      <button
        type="submit"
        :disabled="loading"
        class="px-6 py-2 bg-gold text-white rounded-lg hover:bg-amber-600 transition-colors disabled:bg-gray-400 disabled:cursor-not-allowed"
      >
        {{ loading ? 'Saving...' : (category?.id ? 'Update' : 'Create') }}
      </button>
    </div>
  </form>
</template>
