<template>
  <div class="form-container">
    <h1>➕ Add Product</h1>

    <div v-if="error" class="alert alert-error">
      {{ error }}
    </div>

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
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import axios from 'axios'

const router = useRouter()
const categories = ref([])
const loading = ref(false)
const error = ref('')
const form = ref({
  name: '',
  category_id: '',
  price: 0,
  unit_cost: 0,
  stock: 0,
  min_stock: 0,
  description: ''
})

const fetchCategories = async () => {
  try {
    const response = await axios.get('/api/categories')
    categories.value = response.data
  } catch (err) {
    console.error('Failed to fetch categories:', err)
  }
}

const saveProduct = async () => {
  error.value = ''
  loading.value = true

  try {
    const payload = {
      ...form.value,
      unit_cost: Number(form.value.unit_cost),
      price: Number(form.value.price),
      stock: Number(form.value.stock),
      min_stock: Number(form.value.min_stock)
    }

    await axios.post('/api/products', payload)
    router.push('/admin/products')
  } catch (err) {
    error.value = err.response?.data?.message || 'Failed to create product'
    console.error('Failed to create product:', err)
  } finally {
    loading.value = false
  }
}

onMounted(fetchCategories)
</script>

<style scoped>
.form-container { padding: 20px; max-width: 700px; margin: 0 auto; }
.form { background: white; padding: 20px; border-radius: 8px; }
.form-group { margin-bottom: 15px; }
.form-group label { display: block; font-weight: 600; margin-bottom: 5px; }
.form-control { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; }
.form-row { display: flex; gap: 10px; flex-wrap: wrap; }
.form-row .form-group { flex: 1; min-width: 160px; }
.actions { margin-top: 20px; display: flex; gap: 10px; }
.btn { padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; display: inline-block; }
.btn-primary { background: #667eea; color: white; }
.btn-secondary { background: #6c757d; color: white; }
.alert { padding: 12px; border-radius: 4px; margin-bottom: 15px; }
.alert-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
</style>
