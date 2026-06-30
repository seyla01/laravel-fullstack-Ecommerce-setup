<script setup>
import { ref, onMounted } from "vue";
import { getAllReviews, deleteReview, approveReview } from "../api/reviews";
import AdminLayout from "../layouts/AdminLayout.vue";

const reviews = ref([]);
const loading = ref(true);
const actionLoading = ref(null);

const fetchReviews = async () => {
  loading.value = true;
  try {
    const response = await getAllReviews();
    reviews.value = response.data?.data || response.data || [];
  } catch (error) {
    console.error("Failed to fetch reviews:", error);
  } finally {
    loading.value = false;
  }
};

const handleDelete = async (id) => {
  if (!confirm("Are you sure you want to delete this review?")) return;
  actionLoading.value = id;
  try {
    await deleteReview(id);
    await fetchReviews();
  } catch (error) {
    console.error("Failed to delete review:", error);
    alert("Failed to delete review");
  } finally {
    actionLoading.value = null;
  }
};

const handleApprove = async (id) => {
  actionLoading.value = id;
  try {
    await approveReview(id);
    await fetchReviews();
  } catch (error) {
    console.error("Failed to approve review:", error);
    alert("Failed to approve review");
  } finally {
    actionLoading.value = null;
  }
};

onMounted(fetchReviews);
</script>

<template>
  <AdminLayout>
    <div class="space-y-6">
      <div class="flex items-center justify-between">
        <div>
          <h2 class="text-lg font-semibold text-gray-900">Reviews</h2>
          <p class="text-sm text-gray-500 mt-1">Manage customer product reviews</p>
        </div>
      </div>

      <div v-if="loading" class="flex items-center justify-center py-20">
        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-gold-500"></div>
      </div>

      <div v-else-if="reviews.length === 0" class="bg-white rounded-xl shadow-sm border border-gray-200 p-12 text-center">
        <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
        </svg>
        <h3 class="text-lg font-medium text-gray-900 mb-2">No reviews yet</h3>
        <p class="text-gray-500">Reviews from customers will appear here</p>
      </div>

      <div v-else class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <table class="w-full">
          <thead class="bg-gray-50">
            <tr>
              <th class="text-left py-3 px-6 text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
              <th class="text-left py-3 px-6 text-xs font-medium text-gray-500 uppercase tracking-wider">Product ID</th>
              <th class="text-left py-3 px-6 text-xs font-medium text-gray-500 uppercase tracking-wider">User ID</th>
              <th class="text-left py-3 px-6 text-xs font-medium text-gray-500 uppercase tracking-wider">Rating</th>
              <th class="text-left py-3 px-6 text-xs font-medium text-gray-500 uppercase tracking-wider">Comment</th>
              <th class="text-left py-3 px-6 text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
              <th class="text-right py-3 px-6 text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            <tr
              v-for="review in reviews"
              :key="review.id"
              class="hover:bg-gray-50 transition-colors"
            >
              <td class="py-4 px-6 text-sm font-medium text-gray-900">{{ review.id }}</td>
              <td class="py-4 px-6">
                <div class="flex items-center gap-2">
                  <span class="text-sm text-gray-900">{{ review.product_id }}</span>
                  <span v-if="review.product?.name" class="text-xs text-gray-400">({{ review.product.name }})</span>
                </div>
              </td>
              <td class="py-4 px-6">
                <div class="flex items-center gap-2">
                  <span class="text-sm text-gray-900">{{ review.user_id }}</span>
                  <span v-if="review.user?.name" class="text-xs text-gray-400">({{ review.user.name }})</span>
                </div>
              </td>
              <td class="py-4 px-6">
                <div class="flex items-center gap-1">
                  <svg
                    v-for="star in 5"
                    :key="star"
                    class="w-4 h-4"
                    :class="star <= review.rating ? 'text-amber-400' : 'text-gray-200'"
                    fill="currentColor"
                    viewBox="0 0 20 20"
                  >
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                  </svg>
                  <span class="text-sm text-gray-500 ml-1">({{ review.rating }}/5)</span>
                </div>
              </td>
              <td class="py-4 px-6 text-sm text-gray-600 max-w-xs truncate">{{ review.comment || '-' }}</td>
              <td class="py-4 px-6">
                <span
                  class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                  :class="review.is_approved ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'"
                >
                  {{ review.is_approved ? 'Approved' : 'Pending' }}
                </span>
              </td>
              <td class="py-4 px-6 text-right">
                <div class="flex items-center justify-end gap-2">
                  <button
                    v-if="!review.is_approved"
                    @click="handleApprove(review.id)"
                    :disabled="actionLoading === review.id"
                    class="p-2 text-green-600 hover:bg-green-50 rounded-lg transition-colors disabled:opacity-50"
                    title="Approve"
                  >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                  </button>
                  <button
                    @click="handleDelete(review.id)"
                    :disabled="actionLoading === review.id"
                    class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors disabled:opacity-50"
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