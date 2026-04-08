<template>
  <div class="page-container">
    <h1>📊 Sold Items Report</h1>
    <table class="data-table">
      <thead>
        <tr>
          <th>Date</th>
          <th>Product</th>
          <th>Qty Sold</th>
          <th>Revenue</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="sale in soldItems" :key="sale.id">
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
import { ref, onMounted } from 'vue'
import axios from 'axios'

const soldItems = ref([])

const formatDate = (date) => new Date(date).toLocaleDateString('en-PH')

onMounted(async () => {
  try {
    const response = await axios.get('/api/sales')
    soldItems.value = response.data
  } catch (error) {
    console.error('Failed to fetch sold items:', error)
  }
})
</script>

<style scoped>
.page-container { padding: 20px; }
.data-table { width: 100%; border-collapse: collapse; background: white; }
.data-table th { background: #f8f9fa; padding: 12px; text-align: left; font-weight: 600; border-bottom: 2px solid #ddd; }
.data-table td { padding: 12px; border-bottom: 1px solid #e0e0e0; }
</style>
