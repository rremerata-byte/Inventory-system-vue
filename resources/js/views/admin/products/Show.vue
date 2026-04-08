<template>
  <div class="page-container">
    <h1>{{ product.name }}</h1>
    <div class="product-details">
      <p><strong>Category:</strong> {{ product.category?.name }}</p>
      <p><strong>Price:</strong> ₱{{ product.price }}</p>
      <p><strong>Stock:</strong> {{ product.stock }}</p>
      <p><strong>Min Stock:</strong> {{ product.min_stock }}</p>
      <p v-if="product.description"><strong>Description:</strong> {{ product.description }}</p>
    </div>
    <div class="actions">
      <router-link :to="`/admin/products/${product.id}/edit`" class="btn btn-info">Edit</router-link>
      <router-link to="/admin/products" class="btn btn-secondary">Back</router-link>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import axios from 'axios'

const route = useRoute()
const product = ref({})

onMounted(async () => {
  try {
    const response = await axios.get(`/api/products/${route.params.id}`)
    product.value = response.data
  } catch (error) {
    console.error('Failed to fetch product:', error)
  }
})
</script>

<style scoped>
.page-container { padding: 20px; max-width: 800px; margin: 0 auto; }
.product-details { background: white; padding: 20px; border-radius: 8px; margin: 20px 0; }
.product-details p { margin: 10px 0; }
.actions { margin-top: 20px; }
.btn { padding: 10px 20px; margin-right: 10px; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; display: inline-block; }
.btn-info { background: #17a2b8; color: white; }
.btn-secondary { background: #6c757d; color: white; }
</style>
