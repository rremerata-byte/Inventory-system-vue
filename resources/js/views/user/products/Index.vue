<template>
  <div class="page-container">
    <h1>📦 My Products</h1>
    <table class="data-table">
      <thead>
        <tr>
          <th>Product Name</th>
          <th>Category</th>
          <th>Price</th>
          <th>Stock</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="product in products" :key="product.id">
          <td>{{ product.name }}</td>
          <td>{{ product.category?.name }}</td>
          <td>₱{{ parseFloat(product.price).toFixed(2) }}</td>
          <td>{{ product.stock }}</td>
          <td>
            <span v-if="product.stock === 0" class="badge badge-danger">OUT OF STOCK</span>
            <span v-else-if="product.stock <= product.min_stock" class="badge badge-warning">LOW</span>
            <span v-else class="badge badge-success">IN STOCK</span>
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
    const response = await axios.get('/api/products')
    products.value = response.data.data
  } catch (error) {
    console.error('Failed to fetch products:', error)
  }
})
</script>

<style scoped>
.page-container { padding: 20px; }
.data-table { width: 100%; border-collapse: collapse; background: white; }
.data-table th { background: #f8f9fa; padding: 12px; text-align: left; border-bottom: 2px solid #ddd; font-weight: 600; }
.data-table td { padding: 12px; border-bottom: 1px solid #e0e0e0; }
.badge { display: inline-block; padding: 4px 8px; border-radius: 4px; font-size: 0.85rem; font-weight: 600; }
.badge-danger { background: #f8d7da; color: #721c24; }
.badge-warning { background: #fff3cd; color: #856404; }
.badge-success { background: #d4edda; color: #155724; }
</style>
