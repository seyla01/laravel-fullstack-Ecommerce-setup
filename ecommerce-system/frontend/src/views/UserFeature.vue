<script setup>
import { ref, onMounted } from "vue";
import {
    getUserDashboard,
    getUserProfile,
    updateUserProfile
} from "../api/userFeature";

const dashboard = ref({});
const user = ref({});

const name = ref("");
const email = ref("");

const fetchData = async () => {
    const dashRes = await getUserDashboard();
    dashboard.value = dashRes.data;

    const userRes = await getUserProfile();
    user.value = userRes.data;

    name.value = user.value.name;
    email.value = user.value.email;
};

const updateProfile = async () => {
    await updateUserProfile({
        name: name.value,
        email: email.value
    });

    alert("Profile updated!");
};

onMounted(fetchData);
</script>

<template>
    <div>
        <h1>User Dashboard</h1>

        <p>Total Orders: {{ dashboard.total_orders }}</p>
        <p>Wishlist: {{ dashboard.total_wishlist }}</p>
        <p>Cart Items: {{ dashboard.cart_items }}</p>

        <hr />

        <h2>Profile</h2>

        <input v-model="name" placeholder="Name" />
        <input v-model="email" placeholder="Email" />

        <button @click="updateProfile">
            Update Profile
        </button>
    </div>
</template>