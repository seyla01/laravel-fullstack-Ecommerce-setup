<script setup>
import { ref, onMounted } from "vue";
import { getShopData } from "../api/shop";

const products = ref([]);
const categories = ref([]);

const search = ref("");
const selectedCategory = ref("");

const fetchShop = async () => {
    try {
        const response = await getShopData({
            search: search.value,
            category_id: selectedCategory.value,
        });

        products.value = response.data.products;
        categories.value = response.data.categories;
    } catch (error) {
        console.log(error);
    }
};

onMounted(fetchShop);
</script>

<template>
    <div>
        <h1>Shop Page</h1>

        <!-- SEARCH -->
        <input
            v-model="search"
            placeholder="Search products..."
            @input="fetchShop"
        />

        <!-- CATEGORY FILTER -->
        <select v-model="selectedCategory" @change="fetchShop">
            <option value="">All Categories</option>

            <option
                v-for="cat in categories"
                :key="cat.id"
                :value="cat.id"
            >
                {{ cat.name }}
            </option>
        </select>

        <!-- PRODUCTS -->
        <div v-for="product in products" :key="product.id">
            <h3>{{ product.name }}</h3>
            <p>${{ product.price }}</p>
        </div>
    </div>
</template>