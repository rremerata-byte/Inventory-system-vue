<template>
  <div class="products-container">
    <div class="page-header">
      <h1>📦 Product Inventory</h1>
      <router-link to="/admin/products/create" class="btn btn-primary">+ Add New Product</router-link>
    </div>

    <div class="search-filter">
      <input v-model="searchQuery" type="text" placeholder="Search products..." class="form-control">
      <select v-model="selectedCategory" class="form-control">
        <option value="">All Categories</option>
        <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
      </select>
      <button @click="fetchProducts" class="btn btn-secondary">Filter</button>
    </div>

    <div class="card">
      <div class="card-header">
        <h3>Product List ({{ total }} items)</h3>
      </div>
      <div class="card-body">
        <div v-if="loading" class="text-muted">Loading...</div>
        <table v-else-if="products.length > 0" class="data-table">
          <thead>
            <tr>
              <th>Product Name</th>
              <th>Category</th>
              <th>Price</th>
              <th>Stock</th>
              <th>Min Stock</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="product in products" :key="product.id">
              <td>{{ product.name }}</td>
              <td><span class="badge">{{ product.category?.name }}</span></td>
              <td>₱{{ parseFloat(product.price).toFixed(2) }}</td>
              <td>{{ product.stock }}</td>
              <td>{{ product.min_stock }}</td>
              <td>
                <span v-if="product.stock === 0" class="badge badge-danger">OUT OF STOCK</span>
                <span v-else-if="product.stock <= product.min_stock" class="badge badge-warning">LOW STOCK</span>
                <span v-else class="badge badge-success">IN STOCK</span>
              </td>
              <td>
                <router-link :to="`/admin/products/${product.id}/edit`" class="btn btn-sm btn-info">Edit</router-link>
                <button @click="deleteProduct(product.id)" class="btn btn-sm btn-danger">Delete</button>
              </td>
            </tr>
          </tbody>
        </table>
        <p v-else class="text-muted">No products found.</p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'

const products = ref([])
const categories = ref([])
const loading = ref(false)
const total = ref(0)
const searchQuery = ref('')
const selectedCategory = ref('')

const fetchProducts = async () => {
  loading.value = true
  try {
    const response = await axios.get('/api/products', {
      params: {
        search: searchQuery.value,
        category: selectedCategory.value
      }
    })
    products.value = response.data.data
    total.value = response.data.total
  } catch (error) {
    console.error('Failed to fetch products:', error)
  } finally {
    loading.value = false
  }
}

const fetchCategories = async () => {
  try {
    const response = await axios.get('/api/categories')
    categories.value = response.data
  } catch (error) {
    console.error('Failed to fetch categories:', error)
  }
}

const deleteProduct = async (id) => {
  if (confirm('Are you sure?')) {
    try {
      await axios.delete(`/api/products/${id}`)
      fetchProducts()
    } catch (error) {
      console.error('Failed to delete product:', error)
    }
  }
}

onMounted(() => {
  fetchProducts()
  fetchCategories()
})
</script>

<style scoped>
.products-container {
  padding: 20px;
}

.page-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 30px;
}

.page-header h1 {
  font-size: 2rem;
  margin: 0;
}

.search-filter {
  display: flex;
  gap: 10px;
  margin-bottom: 20px;
  flex-wrap: wrap;
}

.form-control {
  flex: 1;
  min-width: 150px;
  padding: 10px;
  border: 1px solid #ddd;
  border-radius: 4px;
}

.card {
  background: white;
  border-radius: 8px;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
  overflow: hidden;
}

.card-header {
  padding: 20px;
  background: #f8f9fa;
  border-bottom: 1px solid #e0e0e0;
}

.card-body {
  padding: 20px;
}

.data-table {
  width: 100%;
  border-collapse: collapse;
}

.data-table th {
  background: #f8f9fa;
  padding: 12px;
  text-align: left;
  font-weight: 600;
  border-bottom: 2px solid #e0e0e0;
}

.data-table td {
  padding: 12px;
  border-bottom: 1px solid #e0e0e0;
}

.badge {
  display: inline-block;
  padding: 6px 12px;
  border-radius: 6px;
  font-weight: 600;
  font-size: 0.85rem;
  background: #e0e0e0;
  color: #333;
}

.badge-danger {
  background: #f8d7da;
  color: #721c24;
}

.badge-warning {
  background: #fff3cd;
  color: #856404;
}

.badge-success {
  background: #d4edda;
  color: #155724;
}

.btn {
  padding: 8px 16px;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  text-decoration: none;
  display: inline-block;
  font-size: 0.9rem;
  font-weight: 600;
}

.btn-primary {
  background: #667eea;
  color: white;
}

.btn-secondary {
  background: #6c757d;
  color: white;
}

.btn-info {
  background: #17a2b8;
  color: white;
}

.btn-danger {
  background: #dc3545;
  color: white;
}

.btn-sm {
  padding: 6px 12px;
  font-size: 0.85rem;
}

.text-muted {
  color: #666;
  text-align: center;
  padding: 20px;
}
</style>
