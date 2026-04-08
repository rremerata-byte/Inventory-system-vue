<template>
  <div class="page-container">
    <h1>➕ Record a Sale</h1>
    <p class="text-muted">Staff users can record sales directly from this page.</p>

    <form @submit.prevent="recordSale" class="form-card">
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
        <input v-model.number="form.quantity_sold" type="number" min="1" class="form-control" required />
      </div>

      <div class="form-group">
        <label>Sale Price (₱)</label>
        <input v-model.number="form.sale_price" type="number" min="0" step="0.01" class="form-control" required />
      </div>

      <div class="form-note">
        <small>
          Current product price: ₱{{ selectedProduct?.price ?? '0.00' }} •
          Available stock: {{ selectedProduct?.stock ?? 0 }}
        </small>
      </div>

      <div class="actions">
        <button type="submit" class="btn btn-primary" :disabled="loading">
          {{ loading ? 'Recording...' : 'Record Sale' }}
        </button>
        <router-link to="/sales" class="btn btn-secondary">Cancel</router-link>
      </div>

      <p v-if="message" :class="['message', messageClass]">{{ message }}</p>
    </form>

    <div class="recent-sales">
      <h2>Recent Sales</h2>
      <table v-if="sales.length > 0" class="data-table">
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
      <div v-else class="empty-state">No sales recorded yet.</div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, watch } from 'vue'
import axios from 'axios'

const products = ref([])
const sales = ref([])
const form = ref({ product_id: '', quantity_sold: 1, sale_price: 0 })
const loading = ref(false)
const message = ref('')
const messageClass = ref('')

const selectedProduct = computed(() => products.value.find(p => p.id === form.value.product_id) || null)

watch([
  () => form.value.product_id,
  () => form.value.quantity_sold,
], () => {
  if (selectedProduct.value) {
    const qty = Number(form.value.quantity_sold || 0)
    form.value.sale_price = Number((selectedProduct.value.price || 0) * qty).toFixed(2)
  }
})

const formatDate = (date) => new Date(date).toLocaleDateString('en-PH')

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
    message.value = error.response?.data?.message || 'Failed to record sale.'
    messageClass.value = 'message-error'
    console.error('Failed to record sale:', error)
  } finally {
    loading.value = false
  }
}

onMounted(async () => {
  await Promise.all([fetchProducts(), fetchSales()])
})
</script>

<style scoped>
.page-container { padding: 20px; max-width: 940px; margin: 0 auto; }
.text-muted { color: #6b7280; margin-bottom: 20px; display: block; }
.form-card { background: white; padding: 24px; border-radius: 12px; box-shadow: 0 12px 30px rgba(15,23,42,0.08); margin-bottom: 30px; }
.form-group { margin-bottom: 18px; }
.form-group label { display: block; font-weight: 700; margin-bottom: 8px; color: #334155; }
.form-control { width: 100%; padding: 12px 14px; border: 1px solid #cbd5e1; border-radius: 10px; font-size: 1rem; }
.form-note { margin-top: -10px; margin-bottom: 20px; color: #475569; font-size: 0.92rem; }
.actions { display: flex; flex-wrap: wrap; gap: 12px; align-items: center; margin-top: 10px; }
.btn { padding: 12px 20px; border-radius: 10px; font-weight: 700; border: none; cursor: pointer; }
.btn-primary { background: #2563eb; color: white; }
.btn-secondary { background: #64748b; color: white; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; }
.message { margin-top: 18px; padding: 12px 16px; border-radius: 10px; }
.message-success { background: #d1fae5; color: #0f766e; }
.message-error { background: #fee2e2; color: #991b1b; }
.data-table { width: 100%; border-collapse: collapse; margin-top: 20px; background: white; border-radius: 12px; overflow: hidden; }
.data-table th, .data-table td { padding: 14px 16px; text-align: left; border-bottom: 1px solid #e2e8f0; }
.data-table th { background: #f8fafc; font-weight: 700; color: #334155; }
.data-table tr:hover td { background: #f8fafc; }
.empty-state { padding: 26px 0; text-align: center; color: #64748b; }
</style>