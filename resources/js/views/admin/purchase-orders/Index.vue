<template>
  <div class="page-container">
    <div class="page-header">
      <h1>📦 Purchase Orders</h1>
      <router-link to="/admin/purchase-orders/create" v-if="isAdmin" class="btn btn-primary">+ New Purchase Order</router-link>
    </div>

    <div v-if="loading" class="text-muted">Loading...</div>
    <div v-else>
      <table class="data-table" v-if="orders.length">
        <thead>
          <tr>
            <th>#</th>
            <th>Product</th>
            <th>Supplier</th>
            <th>Quantity</th>
            <th>Status</th>
            <th>Ordered By</th>
            <th>Ordered At</th>
            <th>Received At</th>
            <th v-if="isAdmin">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="(order, index) in orders" :key="order.id">
            <td>{{ index + 1 }}</td>
            <td>{{ order.product?.name || '—' }}</td>
            <td>{{ order.supplier_name }}</td>
            <td>{{ order.quantity }}</td>
            <td><span :class="statusBadge(order.status)">{{ order.status.toUpperCase() }}</span></td>
            <td>{{ order.ordered_by?.name || '—' }}</td>
            <td>{{ formatDate(order.ordered_at) }}</td>
            <td>{{ formatDate(order.received_at) }}</td>
            <td v-if="isAdmin">
              <button v-if="order.status === 'pending'" @click="updateStatus(order.id, 'approved')" class="btn btn-sm btn-info">Approve</button>
              <button v-if="order.status !== 'received'" @click="markReceived(order.id)" class="btn btn-sm btn-success">Mark as Received</button>
              <button v-if="order.status === 'pending'" @click="deleteOrder(order.id)" class="btn btn-sm btn-danger">Delete</button>
            </td>
          </tr>
        </tbody>
      </table>
      <p v-else class="text-muted">No purchase orders found.</p>
    </div>

    <p v-if="message" :class="messageClass" class="message">{{ message }}</p>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue'
import { useAuthStore } from '@/stores/authStore'
import axios from 'axios'

const authStore = useAuthStore()
const isAdmin = computed(() => authStore.isAdmin)
const orders = ref([])
const loading = ref(false)
const message = ref('')
const messageClass = ref('')

const fetchOrders = async () => {
  loading.value = true
  try {
    const response = await axios.get('/api/purchase-orders')
    orders.value = response.data
  } catch (error) {
    message.value = 'Failed to load purchase orders.'
    messageClass.value = 'message-error'
  } finally {
    loading.value = false
  }
}

const statusBadge = (status) => {
  switch (status) {
    case 'pending':
      return 'badge badge-warning'
    case 'approved':
      return 'badge badge-info'
    case 'received':
      return 'badge badge-success'
    default:
      return 'badge'
  }
}

const formatDate = (date) => date ? new Date(date).toLocaleString('en-PH') : '-'

const updateStatus = async (id, status) => {
  try {
    await axios.put(`/api/purchase-orders/${id}`, { status })
    message.value = 'Order status updated.'
    messageClass.value = 'message-success'
    await fetchOrders()
  } catch (error) {
    message.value = error.response?.data?.message || 'Failed to update order status.'
    messageClass.value = 'message-error'
  }
}

const markReceived = async (id) => {
  try {
    await axios.post(`/api/purchase-orders/${id}/receive`)
    message.value = 'Order marked as received.'
    messageClass.value = 'message-success'
    await fetchOrders()
  } catch (error) {
    message.value = error.response?.data?.message || 'Failed to mark received.'
    messageClass.value = 'message-error'
  }
}

const deleteOrder = async (id) => {
  if (!confirm('Delete this pending order?')) return
  try {
    await axios.delete(`/api/purchase-orders/${id}`)
    message.value = 'Order deleted.'
    messageClass.value = 'message-success'
    await fetchOrders()
  } catch (error) {
    message.value = error.response?.data?.message || 'Failed to delete order.'
    messageClass.value = 'message-error'
  }
}

onMounted(fetchOrders)
</script>

<style scoped>
.page-container { padding: 20px; }
.page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
.data-table { width: 100%; border-collapse: collapse; background: white; }
.data-table th, .data-table td { padding: 10px; border: 1px solid #ddd; }
.data-table th { background: #f8f9fa; }
.btn { padding: 5px 10px; border: none; border-radius: 4px; color: white; cursor: pointer; margin-right: 4px; }
.btn-sm { font-size: 0.82rem; }
.btn-primary { background: #667eea; }
.btn-info { background: #17a2b8; }
.btn-success { background: #28a745; }
.btn-danger { background: #dc3545; }
.badge { padding: 4px 10px; border-radius: 999px; color: white; text-transform: uppercase; font-size: 0.75rem; }
.badge-warning { background: #ffc107; color: #212529; }
.badge-info { background: #0dcaf0; color: #000; }
.badge-success { background: #198754; }
.message { margin-top: 15px; padding: 10px; border-radius: 4px; }
.message-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
.message-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
.text-muted { color: #6c757d; }
</style>