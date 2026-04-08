<template>
  <div class="page-container">
    <div class="page-header">
      <h1>📦 Stock List</h1>
      <router-link to="/admin/stock/add" class="btn btn-primary">+ Add Stock</router-link>
    </div>

    <div class="card">
      <div class="card-body">
        <table class="data-table" v-if="products.length">
          <thead>
            <tr>
              <th>Product</th>
              <th>Category</th>
              <th>Stock</th>
              <th>Min Stock</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="product in products" :key="product.id">
              <td>{{ product.name }}</td>
              <td>{{ product.category?.name || '—' }}</td>
              <td>{{ product.stock }}</td>
              <td>{{ product.min_stock }}</td>
              <td>
                <span v-if="product.stock === 0" class="badge badge-danger">OUT OF STOCK</span>
                <span v-else-if="product.stock <= product.min_stock" class="badge badge-warning">LOW STOCK</span>
                <span v-else class="badge badge-success">IN STOCK</span>
              </td>
            </tr>
          </tbody>
        </table>
        <p v-else class="text-muted">No stock items found.</p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'

const products = ref([])

const fetchProducts = async () => {
  try {
    const response = await axios.get('/api/products', { params: { limit: 999 } })
    products.value = response.data.data || response.data
  } catch (error) {
    console.error('Failed to fetch stock list:', error)
  }
}

onMounted(fetchProducts)
</script>

<style scoped>
.page-container { padding: 20px; max-width: 1200px; margin: 0 auto; }
.page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
.btn { padding: 8px 14px; border-radius: 5px; color: white; text-decoration: none; }
.btn-primary { background: #667eea; }
.card { background: white; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
.card-body { padding: 20px; }
.data-table { width: 100%; border-collapse: collapse; }
.data-table th, .data-table td { padding: 10px 12px; border: 1px solid #e8e8e8; }
.data-table th { background: #f5f5f5; font-weight: 600; }
.badge { padding: 4px 10px; border-radius: 999px; font-size: 0.8rem; }
.badge-danger { background: #fde2e5; color: #b9172b; }
.badge-warning { background: #fff5d6; color: #a77900; }
.badge-success { background: #dff5e3; color: #157a3b; }
.text-muted { color: #666; margin: 0; }
</style>