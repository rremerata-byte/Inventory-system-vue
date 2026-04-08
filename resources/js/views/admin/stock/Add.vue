<template>
  <div class="page-container">
    <div class="page-header">
      <h1>Add Stock</h1>
      <router-link to="/admin/stock" class="btn btn-secondary">Back to Stock List</router-link>
    </div>

    <div class="card">
      <div class="card-body">
        <form @submit.prevent="addStock" class="form">
          <div class="form-row">
            <label>Product</label>
            <select v-model="form.product_id" class="form-control" required>
              <option value="">Select Product</option>
              <option v-for="product in products" :key="product.id" :value="product.id">{{ product.name }}</option>
            </select>
          </div>

          <div class="form-row">
            <label>Quantity</label>
            <input v-model.number="form.quantity" type="number" min="1" class="form-control" required />
          </div>

          <button type="submit" class="btn btn-primary">Save Stock</button>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import axios from 'axios'

const router = useRouter()
const products = ref([])
const form = ref({ product_id: '', quantity: 1 })

const fetchProducts = async () => {
  try {
    const response = await axios.get('/api/products', { params: { limit: 999 } })
    products.value = response.data.data || response.data
  } catch (error) {
    console.error('Failed to load products:', error)
    alert('Failed to load products')
  }
}

const addStock = async () => {
  if (!form.value.product_id || form.value.quantity < 1) {
    alert('Please select product and quantity >= 1')
    return
  }

  try {
    await axios.post('/api/stock/add', form.value)
    router.push('/admin/stock')
  } catch (error) {
    console.error('Failed to add stock:', error)
    alert('Failed to add stock')
  }
}

onMounted(fetchProducts)
</script>

<style scoped>
.page-container { padding: 20px; max-width: 600px; margin: 0 auto; }
.page-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; }
.btn { padding: 8px 14px; border: none; border-radius: 6px; cursor: pointer; text-decoration: none; }
.btn-primary { background: #667eea; color: #fff; }
.btn-secondary { background: #6c757d; color: #fff; }
.card { background: #fff; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
.card-body { padding: 20px; }
.form { display: grid; gap: 14px; }
.form-row { display: flex; flex-direction: column; gap: 5px; }
.form-control { padding: 10px; border: 1px solid #ccc; border-radius: 6px; }
</style>