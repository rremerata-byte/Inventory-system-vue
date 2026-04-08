<template>
  <div class="page-container">
    <div class="page-header">
      <h1>💳 Sales Records</h1>
      <router-link :to="isAdmin ? '/admin/sales/create' : '/user/sales/create'" class="btn btn-primary">+ Record Sale</router-link>
    </div>

    <div class="filter-row">
      <label>
        From
        <input type="date" v-model="dateFrom" />
      </label>
      <label>
        To
        <input type="date" v-model="dateTo" />
      </label>
      <button @click="fetchSales" class="btn btn-info">Apply</button>
      <button @click="clearFilter" class="btn btn-secondary">Clear</button>
    </div>

    <table class="data-table">
      <thead>
        <tr>
          <th>Date</th>
          <th>Product</th>
          <th>Quantity</th>
          <th>Revenue</th>
          <th v-if="isAdmin">Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="sale in sales" :key="sale.id">
          <td>{{ formatDate(sale.sold_at) }}</td>
          <td>{{ sale.product_name }}</td>
          <td>{{ sale.quantity_sold }}</td>
          <td>₱{{ parseFloat(sale.revenue).toFixed(2) }}</td>
          <td v-if="isAdmin">
            <router-link :to="`/admin/sales/${sale.id}/edit`" class="btn btn-sm btn-warning">Edit</router-link>
            <button @click.prevent="deleteSale(sale.id)" class="btn btn-sm btn-danger">Delete</button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue'
import { useAuthStore } from '@/stores/authStore'
import axios from 'axios'

const authStore = useAuthStore()
const isAdmin = computed(() => authStore.isAdmin)
const sales = ref([])
const dateFrom = ref('')
const dateTo = ref('')

const formatDate = (date) => new Date(date).toLocaleDateString('en-PH')

const fetchSales = async () => {
  try {
    const params = {}

    if (dateFrom.value) params.date_from = dateFrom.value
    if (dateTo.value) params.date_to = dateTo.value

    const response = await axios.get('/api/sales', { params })
    sales.value = response.data
  } catch (error) {
    console.error('Failed to fetch sales:', error)
  }
}

const clearFilter = () => {
  dateFrom.value = ''
  dateTo.value = ''
  fetchSales()
}

const deleteSale = async (id) => {
  if (!confirm('Delete this sale record?')) return
  try {
    await axios.delete(`/api/sales/${id}`)
    sales.value = sales.value.filter((sale) => sale.id !== id)
  } catch (error) {
    console.error('Failed to delete sale:', error)
    alert('Failed to delete sale')
  }
}

onMounted(fetchSales)
</script>

<style scoped>
.page-container { padding: 20px; }
.page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
.page-header h1 { margin: 0; }
.data-table { width: 100%; border-collapse: collapse; background: white; }
.data-table th { background: #f8f9fa; padding: 12px; text-align: left; font-weight: 600; border-bottom: 2px solid #ddd; }
.data-table td { padding: 12px; border-bottom: 1px solid #e0e0e0; }
.btn { padding: 8px 16px; background: #667eea; color: white; border: none; border-radius: 4px; text-decoration: none; display: inline-block; cursor: pointer; font-size: 0.9rem; }
.btn-sm { padding: 6px 12px; font-size: 0.85rem; }
.btn-primary { background: #667eea; }
.btn-info { background: #17a2b8; }
.btn-secondary { background: #6c757d; }

.filter-row { display: flex; align-items: center; gap: 12px; margin-bottom: 16px; }
.filter-row label { display: flex; flex-direction: column; font-weight: 600; font-size: 0.85rem; }
.filter-row input[type='date'] { padding: 6px 10px; border: 1px solid #ccc; border-radius: 4px; }
</style>
