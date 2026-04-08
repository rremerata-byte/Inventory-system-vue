<template>
  <div class="form-container">
    <h1>{{ isEdit ? '✏️ Edit Product' : '📦 Product Details' }}</h1>

    <div v-if="error" class="alert alert-error">
      {{ error }}
    </div>

    <div v-if="isEdit">
      <form @submit.prevent="saveProduct" class="form">
        <div class="form-group">
          <label>Product Name</label>
          <input v-model="form.name" type="text" class="form-control" required />
        </div>

        <div class="form-group">
          <label>Category</label>
          <select v-model="form.category_id" class="form-control" required>
            <option value="">Select category</option>
            <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
          </select>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label>Price</label>
            <input v-model.number="form.price" type="number" min="0" step="0.01" class="form-control" required />
          </div>
          <div class="form-group">
            <label>Unit Cost</label>
            <input v-model.number="form.unit_cost" type="number" min="0" step="0.01" class="form-control" required />
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label>Stock</label>
            <input v-model.number="form.stock" type="number" min="0" step="1" class="form-control" required />
          </div>
          <div class="form-group">
            <label>Min Stock</label>
            <input v-model.number="form.min_stock" type="number" min="0" step="1" class="form-control" required />
          </div>
        </div>

        <div class="form-group">
          <label>Description</label>
          <textarea v-model="form.description" class="form-control" rows="3"></textarea>
        </div>

        <div class="actions">
          <button type="submit" class="btn btn-primary" :disabled="loading">{{ loading ? 'Saving...' : 'Save Product' }}</button>
          <router-link to="/admin/products" class="btn btn-secondary">Cancel</router-link>
        </div>
      </form>
    </div>

    <div v-else>
      <h2>{{ product.name }}</h2>
      <p><strong>Category:</strong> {{ product.category?.name }}</p>
      <p><strong>Price:</strong> ₱{{ product.price }}</p>
      <p><strong>Unit Cost:</strong> ₱{{ product.unit_cost }}</p>
      <p><strong>Stock:</strong> {{ product.stock }}</p>
      <p><strong>Min Stock:</strong> {{ product.min_stock }}</p>
      <p v-if="product.description"><strong>Description:</strong> {{ product.description }}</p>
      <div class="actions">
        <router-link :to="`/admin/products/${product.id}/edit`" class="btn btn-info">Edit</router-link>
        <router-link to="/admin/products" class="btn btn-secondary">Back</router-link>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import axios from 'axios'

const route = useRoute()
const router = useRouter()
const product = ref({})
const categories = ref([])
const form = ref({
  name: '',
  category_id: '',
  price: 0,
  unit_cost: 0,
  stock: 0,
  min_stock: 0,
  description: ''
})
const isEdit = ref(true)
const loading = ref(false)
const error = ref('')

const fetchCategories = async () => {
  try {
    const response = await axios.get('/api/categories')
    categories.value = response.data
  } catch (err) {
    console.error('Failed to fetch categories:', err)
  }
}

onMounted(async () => {
  await fetchCategories()
  try {
    const response = await axios.get(`/api/products/${route.params.id}`)
    product.value = response.data
    form.value = { ...product.value }
  } catch (err) {
    console.error('Failed to fetch product:', err)
    error.value = 'Failed to load product details'
  }
})

const saveProduct = async () => {
  error.value = ''
  loading.value = true

  try {
    await axios.put(`/api/products/${route.params.id}`, form.value)
    router.push('/admin/products')
  } catch (err) {
    error.value = err.response?.data?.message || 'Failed to save product'
    console.error('Failed to save product:', err)
  } finally {
    loading.value = false
  }
}
</script>

<style scoped>
.page-container { padding: 20px; max-width: 800px; margin: 0 auto; }
.form { background: white; padding: 20px; border-radius: 8px; }
.form-group { margin-bottom: 15px; }
.form-group label { display: block; font-weight: 600; margin-bottom: 5px; }
.form-control { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; }
.btn { padding: 10px 20px; margin-right: 10px; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; display: inline-block; }
.btn-primary { background: #667eea; color: white; }
.btn-secondary { background: #6c757d; color: white; }
.btn-info { background: #17a2b8; color: white; }
</style>
