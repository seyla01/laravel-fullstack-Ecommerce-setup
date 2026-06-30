import axios from "axios";

// NOTE: Prefer using modules under ./src/api/* (e.g. ./api/axios.js, ./api/product.js)
export default axios.create({
  baseURL: import.meta?.env?.VITE_API_BASE_URL ?? "http://127.0.0.1:8000/api",
});

