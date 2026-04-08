<template>
  <div class="form-container">
    <h1>✏️ Edit Sale</h1>
    <form @submit.prevent="saveSale" class="form">
      <div class="form-group">
        <label>Product</label>
        <select v-model="form.product_id" class="form-control" required>
          <option value="">Select Product</option>
          <option v-for="product in products" :key="product.id" :value="product.id">{{ product.name }}</option>
        </select>
      </div>
      <div class="form-group">
        <label>Quantity Sold</label>
        <input v-model="form.quantity_sold" type="number" min="1" class="form-control" required>
      </div>
      <div class="form-group">
        <label>Sale Price (₱)</label>
        <input v-model="form.sale_price" type="number" min="0" step="0.01" class="form-control" readonly>
        <small class="text-muted">Total = product price × quantity (₱{{ selectedProduct ? selectedProduct.price : 0 }} × {{ form.quantity_sold }})</small>
      </div>
      <div class="actions">
        <button type="submit" class="btn btn-primary">Save</button>
        <router-link to="/sales" class="btn btn-secondary">Cancel</router-link>
      </div>
    </form>
  </div>
</template>

<script setup>
import { ref, onMounted, computed, watch } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import axios from 'axios'

const router = useRouter()
const route = useRoute()
const products = ref([])
const form = ref({ product_id: '', quantity_sold: 1, sale_price: 0 })

const selectedProduct = computed(() => {
  return products.value.find((p) => p.id === form.value.product_id) || null
})

watch([
  () => form.value.product_id,
  () => form.value.quantity_sold
], () => {
  const qty = Number(form.value.quantity_sold || 0)
  if (!selectedProduct.value || qty <= 0) {
    form.value.sale_price = 0
  } else {
    form.value.sale_price = Number((Number(selectedProduct.value.price) * qty).toFixed(2))
  }
})

const saveSale = async () => {
  try {
    await axios.put(`/api/sales/${route.params.id}`, form.value)
    router.push('/admin/sales')
  } catch (error) {
    console.error('Failed to save sale:', error)
    alert('Failed to save sale. Please check console for details.')
  }
}

onMounted(async () => {
  try {
    const [salRes, prodRes] = await Promise.all([
      axios.get(`/api/sales/${route.params.id}`),
      axios.get('/api/products')
    ])
    form.value = {
      product_id: salRes.data.product_id,
      quantity_sold: salRes.data.quantity_sold || salRes.data.quantity,
      sale_price: salRes.data.sale_price || salRes.data.revenue,
      ...salRes.data
    }
    products.value = prodRes.data.data
  } catch (error) {
    console.error('Failed to fetch data:', error)
    alert('Failed to load sale data')
  }
})
</script>

<style scoped>
.form-container { padding: 20px; max-width: 600px; margin: 0 auto; }
.form { background: white; padding: 20px; border-radius: 8px; }
.form-group { margin-bottom: 15px; }
.form-group label { display: block; font-weight: 600; margin-bottom: 5px; }
.form-control { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; }
.actions { display: flex; gap: 10px; margin-top: 20px; }
.btn { padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; display: inline-block; }
.btn-primary { background: #667eea; color: white; }
.btn-secondary { background: #6c757d; color: white; }
</style>
