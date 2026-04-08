<template>
  <div class="page-container">
    <h1>📋 Sale Details</h1>
    <div class="sale-details">
      <p><strong>Date:</strong> {{ formatDate(sale.sold_at) }}</p>
      <p><strong>Product:</strong> {{ sale.product_name }}</p>
      <p><strong>Quantity:</strong> {{ sale.quantity_sold }}</p>
      <p><strong>Revenue:</strong> ₱{{ parseFloat(sale.revenue).toFixed(2) }}</p>
    </div>
    <div class="actions">
      <router-link :to="`/sales/${$route.params.id}/edit`" class="btn btn-info">Edit</router-link>
      <router-link to="/sales" class="btn btn-secondary">Back</router-link>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import axios from 'axios'

const route = useRoute()
const sale = ref({})

const formatDate = (date) => new Date(date).toLocaleDateString('en-PH')

onMounted(async () => {
  try {
    const response = await axios.get(`/api/sales/${route.params.id}`)
    sale.value = response.data
  } catch (error) {
    console.error('Failed to fetch sale:', error)
  }
})
</script>

<style scoped>
.page-container { padding: 20px; max-width: 600px; margin: 0 auto; }
.sale-details { background: white; padding: 20px; border-radius: 8px; margin: 20px 0; }
.sale-details p { margin: 10px 0; }
.actions { margin-top: 20px; }
.btn { padding: 10px 20px; margin-right: 10px; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; display: inline-block; }
.btn-info { background: #17a2b8; color: white; }
.btn-secondary { background: #6c757d; color: white; }
</style>
