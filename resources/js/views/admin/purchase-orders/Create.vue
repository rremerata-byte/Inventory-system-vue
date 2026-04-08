<template>
  <div class="page-container">
    <div class="page-header">
      <h1>➕ Create Purchase Order</h1>
      <router-link to="/admin/purchase-orders" class="btn btn-secondary">← Back to Orders</router-link>
    </div>

    <div class="card">
      <div class="card-body">
        <form @submit.prevent="createOrder" class="form">
          <div class="form-row">
            <label>Product</label>
            <select v-model="form.product_id" class="form-control" required>
              <option value="">Select Product</option>
              <option v-for="product in products" :key="product.id" :value="product.id">
                {{ product.name }} (Stock: {{ product.stock }})
              </option>
            </select>
          </div>

          <div class="form-row">
            <label>Supplier Name</label>
            <input v-model="form.supplier_name" type="text" required class="form-control" />
          </div>

          <div class="form-row">
            <label>Quantity</label>
            <input v-model.number="form.quantity" type="number" min="1" required class="form-control" />
          </div>

          <div class="form-row">
            <label>Notes</label>
            <textarea v-model="form.notes" class="form-control" rows="3"></textarea>
          </div>

          <button type="submit" class="btn btn-primary" :disabled="submitting">{{ submitting ? 'Saving...' : 'Create Purchase Order' }}</button>
        </form>

        <p v-if="message" :class="messageClass" class="message">{{ message }}</p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'
import { useRouter } from 'vue-router'

const router = useRouter()
const products = ref([])
const form = ref({ product_id: '', supplier_name: '', quantity: 1, notes: '' })
const submitting = ref(false)
const message = ref('')
const messageClass = ref('')

const fetchProducts = async () => {
  try {
    const response = await axios.get('/api/products', { params: { limit: 999 } })
    products.value = response.data.data || response.data
  } catch (error) {
    message.value = 'Failed to load products.'
    messageClass.value = 'message-error'
  }
}

const createOrder = async () => {
  submitting.value = true
  message.value = ''
  try {
    await axios.post('/api/purchase-orders', form.value)
    message.value = 'Purchase order created successfully.'
    messageClass.value = 'message-success'
    router.push('/admin/purchase-orders')
  } catch (error) {
    message.value = error.response?.data?.message || 'Failed to create purchase order.'
    messageClass.value = 'message-error'
  } finally {
    submitting.value = false
  }
}

onMounted(fetchProducts)
</script>

<style scoped>
.page-container { padding: 20px; }
.page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
.card { background: white; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
.card-body { padding: 20px; }
.form { display: grid; gap: 14px; }
.form-row { display: flex; flex-direction: column; gap: 5px; }
.form-control { padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
.btn { padding: 10px 16px; border: none; border-radius: 6px; color: white; cursor: pointer; }
.btn-primary { background: #667eea; }
.btn-secondary { background: #6c757d; color: #fff; }
.message { margin-top: 12px; padding: 10px; border-radius: 4px; }
.message-success { border: 1px solid #c3e6cb; background: #d4edda; color: #155724; }
.message-error { border: 1px solid #f5c6cb; background: #f8d7da; color: #721c24; }
</style>