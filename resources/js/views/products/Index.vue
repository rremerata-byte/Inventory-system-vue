<template>
  <div class="page-container">
    <h1>📦 Admin Products</h1>
    <div class="actions" style="margin-bottom: 20px;">
      <router-link to="/admin/products/create" class="btn btn-primary">+ Add Product</router-link>
    </div>
    <table class="data-table">
      <thead>
        <tr>
          <th>Name</th>
          <th>Price</th>
          <th>Stock</th>
          <th>Min Stock</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="product in products" :key="product.id">
          <td>{{ product.name }}</td>
          <td>₱{{ parseFloat(product.price).toFixed(2) }}</td>
          <td>{{ product.stock }}</td>
          <td>{{ product.min_stock }}</td>
          <td>
            <router-link :to="`/admin/products/${product.id}/edit`" class="btn btn-sm btn-info">Edit</router-link>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'

const products = ref([])

onMounted(async () => {
  try {
    const response = await axios.get('/api/products?limit=999')
    products.value = response.data.data
  } catch (error) {
    console.error('Failed to fetch products:', error)
  }
})
</script>

<style scoped>
.page-container { padding: 20px; }
.data-table { width: 100%; border-collapse: collapse; background: white; }
.data-table th { background: #f8f9fa; padding: 12px; text-align: left; font-weight: 600; border-bottom: 2px solid #ddd; }
.data-table td { padding: 12px; border-bottom: 1px solid #e0e0e0; }
.btn { padding: 8px 16px; background: #667eea; color: white; border: none; border-radius: 4px; text-decoration: none; display: inline-block; cursor: pointer; font-size: 0.9rem; }
.btn-sm { padding: 6px 12px; font-size: 0.85rem; }
.btn-primary { background: #667eea; }
.btn-info { background: #17a2b8; }
</style>
