<script setup>
import { ref } from "vue";
import { makePayment } from "../api/payment";

const order_id = ref("");
const method = ref("COD");

const payNow = async () => {
    try {
        const response = await makePayment({
            order_id: order_id.value,
            method: method.value,
        });

        alert(response.data.message);
    } catch (error) {
        console.log(error);
    }
};
</script>

<template>
    <div>
        <h1>Payment Page</h1>

        <input v-model="order_id" placeholder="Order ID" />

        <select v-model="method">
            <option value="COD">Cash on Delivery</option>
            <option value="CARD">Card</option>
        </select>

        <button @click="payNow">
            Pay Now
        </button>
    </div>
</template>