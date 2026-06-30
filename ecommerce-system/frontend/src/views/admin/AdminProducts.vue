<script setup>
import { ref, onMounted } from 'vue'
import { getProducts, createProduct, updateProduct, deleteProduct } from '../../api/product'
import { getCategories } from '../../api/category'
import AdminLayout from '../../layouts/AdminLayout.vue'
import ProductForm from '../../components/admin/ProductForm.vue'
import { formatPrice } from '../../utils/formatters'

const products = ref([])
const categories = ref([])
const loading = ref(true)
const showForm = ref(false)
const editingProduct = ref(null)
const formLoading = ref(false)

const fetchProducts = async () => {
  loading.value = true
  try {
    const response = await getProducts()
    products.value = response.data.data || response.data || []
  } catch (error) {
    console.error('Failed to fetch products:', error)
  } finally {
    loading.value = false
  }
}

const fetchCategories = async () => {
  try {
    const response = await getCategories()
    categories.value = response.data.data || response.data || []
  } catch (error) {
    console.error('Failed to fetch categories:', error)
  }
}

const handleCreate = () => {
  editingProduct.value = null
  showForm.value = true
}

const handleEdit = (product) => {
  editingProduct.value = product
  showForm.value = true
}

const handleDelete = async (id) => {
  if (confirm('Are you sure you want to delete this product?')) {
    try {
      await deleteProduct(id)
      await fetchProducts()
    } catch (error) {
      console.error('Failed to delete product:', error)
      alert('Failed to delete product')
    }
  }
}

const handleFormSubmit = async (formData) => {
  formLoading.value = true
  try {
    const data = new FormData()
    data.append('name', formData.name)
    data.append('description', formData.description)
    data.append('price', formData.price)
    data.append('category_id', formData.category_id)
    data.append('stock', formData.stock)
    
    formData.images.forEach((image, index) => {
      data.append(`images[${index}]`, image)
    })

    if (editingProduct.value) {
      await updateProduct(editingProduct.value.id, data)
    } else {
      await createProduct(data)
    }
    
    showForm.value = false
    editingProduct.value = null
    await fetchProducts()
  } catch (error) {
    console.error('Failed to save product:', error)
    alert('Failed to save product')
  } finally {
    formLoading.value = false
  }
}

const handleCancelForm = () => {
  showForm.value = false
  editingProduct.value = null
}

const getCategoryName = (categoryId) => {
  const category = categories.value.find(c => c.id === categoryId)
  return category ? category.name : 'N/A'
}

onMounted(async () => {
  await Promise.all([fetchProducts(), fetchCategories()])
})
</script>

<template>
  <AdminLayout>
    <div v-if="showForm" class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
      <div class="flex items-center justify-between mb-6">
        <h2 class="text-lg font-semibold text-gray-900">
          {{ editingProduct ? 'Edit Product' : 'Create Product' }}
        </h2>
        <button
          @click="handleCancelForm"
          class="text-gray-600 hover:text-gray-900"
        >
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
          </svg>
        </button>
      </div>
      <ProductForm
        :product="editingProduct"
        :categories="categories"
        :loading="formLoading"
        @submit="handleFormSubmit"
      >
        <template #cancel-button>
          <button
            @click="handleCancelForm"
            type="button"
            class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors"
          >
            Cancel
          </button>
        </template>
      </ProductForm>
    </div>

    <div v-else class="space-y-6">
      <div class="flex items-center justify-between">
        <h2 class="text-lg font-semibold text-gray-900">Products</h2>
        <button
          @click="handleCreate"
          class="px-4 py-2 bg-gold text-white rounded-lg hover:bg-amber-600 transition-colors flex items-center gap-2"
        >
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
          </svg>
          Create Product
        </button>
      </div>

      <div v-if="loading" class="flex items-center justify-center py-20">
        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-gold"></div>
      </div>

      <div v-else-if="products.length === 0" class="bg-white rounded-xl shadow-sm border border-gray-200 p-12 text-center">
        <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
        </svg>
        <h3 class="text-lg font-medium text-gray-900 mb-2">No products found</h3>
        <p class="text-gray-500 mb-4">Get started by creating your first product</p>
        <button
          @click="handleCreate"
          class="px-4 py-2 bg-gold text-white rounded-lg hover:bg-amber-600 transition-colors"
        >
          Create Product
        </button>
      </div>

      <div v-else class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <table class="w-full">
          <thead class="bg-gray-50">
            <tr>
              <th class="text-left py-3 px-6 text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
              <th class="text-left py-3 px-6 text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
              <th class="text-left py-3 px-6 text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
              <th class="text-left py-3 px-6 text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
              <th class="text-left py-3 px-6 text-xs font-medium text-gray-500 uppercase tracking-wider">Stock</th>
              <th class="text-right py-3 px-6 text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            <tr 
              v-for="product in products" 
              :key="product.id"
              class="hover:bg-gray-50 transition-colors"
            >
              <td class="py-4 px-6 text-sm font-medium text-gray-900">{{ product.id }}</td>
              <td class="py-4 px-6">
                <div class="flex items-center gap-3">
                  <div v-if="product.image" class="w-12 h-12 rounded-lg overflow-hidden bg-gray-100 flex-shrink-0">
                    <img :src="product.image" :alt="product.name" class="w-full h-full object-cover" />
                  </div>
                  <div class="min-w-0">
                    <p class="text-sm font-medium text-gray-900 truncate">{{ product.name }}</p>
                    <p class="text-xs text-gray-500 truncate">{{ product.description || 'No description' }}</p>
                  </div>
                </div>
              </td>
              <td class="py-4 px-6 text-sm text-gray-600">{{ getCategoryName(product.category_id) }}</td>
              <td class="py-4 px-6 text-sm font-medium text-gray-900">{{ formatPrice(product.price) }}</td>
              <td class="py-4 px-6">
                <span 
                  :class="[
                    'px-2 py-1 rounded-full text-xs font-medium',
                    product.stock > 10 ? 'bg-green-100 text-green-800' :
                    product.stock > 0 ? 'bg-yellow-100 text-yellow-800' :
                    'bg-red-100 text-red-800'
                  ]"
                >
                  {{ product.stock }} in stock
                </span>
              </td>
              <td class="py-4 px-6 text-right">
                <div class="flex items-center justify-end gap-2">
                  <button
                    @click="handleEdit(product)"
                    class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"
                    title="Edit"
                  >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                  </button>
                  <button
                    @click="handleDelete(product.id)"
                    class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors"
                    title="Delete"
                  >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </AdminLayout>
</template>
