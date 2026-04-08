<template>
  <div class="form-container">
    <h1>➕ Admin: Record Sale</h1>

    <form @submit.prevent="recordSale" class="form">
      <div class="form-group">
        <label>Product</label>
        <select v-model="form.product_id" class="form-control" required>
          <option value="">Select Product</option>
          <option v-for="product in products" :key="product.id" :value="product.id">
            {{ product.name }} (Stock: {{ product.stock }})
          </option>
        </select>
      </div>

      <div class="form-group">
        <label>Quantity Sold</label>
        <input v-model="form.quantity_sold" type="number" min="1" class="form-control" required />
      </div>

      <div class="form-group">
        <label>Sale Price (₱)</label>
        <input v-model="form.sale_price" type="number" min="0" step="0.01" class="form-control" readonly />
        <small class="text-muted">Total = product price × quantity (₱{{ selectedProduct ? selectedProduct.price : 0 }} × {{ form.quantity_sold }})</small>
      </div>

      <div class="actions">
        <button type="submit" class="btn btn-primary" :disabled="loading">
          <span v-if="!loading">Record Sale</span>
          <span v-else>Saving...</span>
        </button>
        <router-link to="/admin/sales" class="btn btn-secondary">Cancel</router-link>
      </div>

      <p v-if="message" :class="messageClass" class="message">{{ message }}</p>
    </form>

    <hr />

    <h2>Recent Sales</h2>
    <table class="data-table">
      <thead>
        <tr>
          <th>Date</th>
          <th>Product</th>
          <th>Quantity</th>
          <th>Revenue</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="sale in sales" :key="sale.id">
          <td>{{ formatDate(sale.sold_at) }}</td>
          <td>{{ sale.product_name }}</td>
          <td>{{ sale.quantity_sold }}</td>
          <td>₱{{ parseFloat(sale.revenue).toFixed(2) }}</td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script setup>
import { ref, onMounted, computed, watch } from 'vue'
import { useRouter } from 'vue-router'
import axios from 'axios'

const router = useRouter()
const products = ref([])
const sales = ref([])
const form = ref({ product_id: '', quantity_sold: 1, sale_price: 0 })
const loading = ref(false)
const message = ref('')
const messageClass = ref('')

const formatDate = (date) => new Date(date).toLocaleDateString('en-PH')

const selectedProduct = computed(() => {
  return products.value.find((p) => p.id === form.value.product_id) || null
})

const calculatedSalePrice = computed(() => {
  const qty = Number(form.value.quantity_sold || 0)
  if (!selectedProduct.value || qty <= 0) return 0
  return Number(selectedProduct.value.price || 0) * qty
})

watch([
  () => form.value.product_id,
  () => form.value.quantity_sold,
], () => {
  form.value.sale_price = Number(calculatedSalePrice.value.toFixed(2))
})

const fetchProducts = async () => {
  try {
    const response = await axios.get('/api/products')
    products.value = response.data.data || response.data
  } catch (error) {
    console.error('Failed to fetch products:', error)
  }
}

const fetchSales = async () => {
  try {
    const response = await axios.get('/api/sales')
    sales.value = response.data
  } catch (error) {
    console.error('Failed to fetch sales:', error)
  }
}

const recordSale = async () => {
  loading.value = true
  message.value = ''

  try {
    await axios.post('/api/sales', form.value)
    message.value = 'Sale recorded successfully.'
    messageClass.value = 'message-success'
    form.value = { product_id: '', quantity_sold: 1, sale_price: 0 }
    await fetchSales()
  } catch (error) {
    console.error('Failed to record sale:', error)
    message.value = error.response?.data?.message || 'Failed to record sale.'
    messageClass.value = 'message-error'
  } finally {
    loading.value = false
  }
}

onMounted(async () => {
  await Promise.all([fetchProducts(), fetchSales()])
})
</script>

<style scoped>
.form-container { max-width: 900px; margin: 0 auto; padding: 20px; }
.form { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 8px 16px rgba(0,0,0,0.05); }
.form-group { margin-bottom: 15px; }
.form-group label { font-weight: 700; display: block; margin-bottom: 5px; }
.form-control { width: 100%; padding: 10px; border: 1px solid #dcdcdc; border-radius: 4px; }
.actions { display: flex; gap: 10px; align-items: center; margin-top: 20px; }
.btn { padding: 10px 16px; border-radius: 4px; font-weight: 600; }
.btn-primary { color: #fff; background: #667eea; border: 1px solid #5a6fde; }
.btn-secondary { color: #fff; background: #6c757d; border: 1px solid #606a73; }
.message { margin-top: 15px; padding: 10px; border-radius: 4px; }
.message-success { color: #155724; background: #d4edda; border: 1px solid #c3e6cb; }
.message-error { color: #721c24; background: #f8d7da; border: 1px solid #f5c6cb; }
.data-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
.data-table th, .data-table td { padding: 12px; border: 1px solid #e5e5e5; }
.data-table th { background: #f8f9fa; font-weight: 700; }
</style>

<style scoped>
.page-container { padding: 20px; }
.data-table { width: 100%; border-collapse: collapse; background: white; }
.data-table th { background: #f8f9fa; padding: 12px; text-align: left; font-weight: 600; border-bottom: 2px solid #ddd; }
.data-table td { padding: 12px; border-bottom: 1px solid #e0e0e0; }
</style>
