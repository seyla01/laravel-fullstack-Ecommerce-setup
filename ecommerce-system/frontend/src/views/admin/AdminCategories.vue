<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { getCategories, createCategory, updateCategory, deleteCategory } from '../../api/category'
import AdminLayout from '../../layouts/AdminLayout.vue'
import CategoryForm from '../../components/admin/CategoryForm.vue'

const router = useRouter()

const categories = ref([])
const loading = ref(true)
const showForm = ref(false)
const editingCategory = ref(null)
const formLoading = ref(false)

const fetchCategories = async () => {
  loading.value = true
  try {
    const response = await getCategories()
    categories.value = response.data.data || response.data || []
  } catch (error) {
    console.error('Failed to fetch categories:', error)
  } finally {
    loading.value = false
  }
}

const handleCreate = () => {
  editingCategory.value = null
  showForm.value = true
}

const handleEdit = (category) => {
  editingCategory.value = category
  showForm.value = true
}

const handleDelete = async (id) => {
  if (confirm('Are you sure you want to delete this category?')) {
    try {
      await deleteCategory(id)
      await fetchCategories()
    } catch (error) {
      console.error('Failed to delete category:', error)
      alert('Failed to delete category')
    }
  }
}

const handleFormSubmit = async (formData) => {
  formLoading.value = true
  try {
    const data = new FormData()
    data.append('name', formData.name)
    data.append('description', formData.description)
    if (formData.image) {
      data.append('image', formData.image)
    }

    if (editingCategory.value) {
      await updateCategory(editingCategory.value.id, data)
    } else {
      await createCategory(data)
    }
    
    showForm.value = false
    editingCategory.value = null
    await fetchCategories()
  } catch (error) {
    console.error('Failed to save category:', error)
    alert('Failed to save category')
  } finally {
    formLoading.value = false
  }
}

const handleCancelForm = () => {
  showForm.value = false
  editingCategory.value = null
}

onMounted(fetchCategories)
</script>

<template>
  <AdminLayout>
    <div v-if="showForm" class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
      <div class="flex items-center justify-between mb-6">
        <h2 class="text-lg font-semibold text-gray-900">
          {{ editingCategory ? 'Edit Category' : 'Create Category' }}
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
      <CategoryForm
        :category="editingCategory"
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
      </CategoryForm>
    </div>

    <div v-else class="space-y-6">
      <div class="flex items-center justify-between">
        <h2 class="text-lg font-semibold text-gray-900">Categories</h2>
        <button
          @click="handleCreate"
          class="px-4 py-2 bg-gold text-white rounded-lg hover:bg-amber-600 transition-colors flex items-center gap-2"
        >
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
          </svg>
          Create Category
        </button>
      </div>

      <div v-if="loading" class="flex items-center justify-center py-20">
        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-gold"></div>
      </div>

      <div v-else-if="categories.length === 0" class="bg-white rounded-xl shadow-sm border border-gray-200 p-12 text-center">
        <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
        </svg>
        <h3 class="text-lg font-medium text-gray-900 mb-2">No categories found</h3>
        <p class="text-gray-500 mb-4">Get started by creating your first category</p>
        <button
          @click="handleCreate"
          class="px-4 py-2 bg-gold text-white rounded-lg hover:bg-amber-600 transition-colors"
        >
          Create Category
        </button>
      </div>

      <div v-else class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <table class="w-full">
          <thead class="bg-gray-50">
            <tr>
              <th class="text-left py-3 px-6 text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
              <th class="text-left py-3 px-6 text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
              <th class="text-left py-3 px-6 text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
              <th class="text-left py-3 px-6 text-xs font-medium text-gray-500 uppercase tracking-wider">Products</th>
              <th class="text-right py-3 px-6 text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            <tr 
              v-for="category in categories" 
              :key="category.id"
              class="hover:bg-gray-50 transition-colors"
            >
              <td class="py-4 px-6 text-sm font-medium text-gray-900">{{ category.id }}</td>
              <td class="py-4 px-6">
                <div class="flex items-center gap-3">
                  <div v-if="category.image" class="w-10 h-10 rounded-lg overflow-hidden bg-gray-100">
                    <img :src="category.image" :alt="category.name" class="w-full h-full object-cover" />
                  </div>
                  <div>
                    <p class="text-sm font-medium text-gray-900">{{ category.name }}</p>
                  </div>
                </div>
              </td>
              <td class="py-4 px-6 text-sm text-gray-600 max-w-xs truncate">{{ category.description || '-' }}</td>
              <td class="py-4 px-6 text-sm text-gray-900">{{ category.products_count || 0 }}</td>
              <td class="py-4 px-6 text-right">
                <div class="flex items-center justify-end gap-2">
                  <button
                    @click="handleEdit(category)"
                    class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"
                    title="Edit"
                  >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                  </button>
                  <button
                    @click="handleDelete(category.id)"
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
