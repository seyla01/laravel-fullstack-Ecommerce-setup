<script setup>
import { ref, onMounted } from "vue";
import { getCategories } from "../api/products";

const categories = ref([]);

onMounted(async () => {
    try {
        const response = await getCategories();
        categories.value = response.data;
    } catch (error) {
        console.log(error);
    }
});
</script>

<template>
    <h1>Categories</h1>

    <ul>
        <li
            v-for="category in categories"
            :key="category.id"
        >
            {{ category.name }}
        </li>
    </ul>
</template>