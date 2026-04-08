<template>
  <div class="page-container">
    <div class="page-header">
      <h1>🏷️ Product Categories</h1>
      <router-link to="/categories/create" class="btn btn-primary">+ Add Category</router-link>
    </div>

    <div class="categories-grid">
      <div v-for="category in categories" :key="category.id" class="category-card">
        <div class="category-color" :style="{ backgroundColor: category.color_code }"></div>
        <div class="category-content">
          <h3>{{ category.name }}</h3>
          <p>{{ category.products_count }} products</p>
        </div>
        <div class="category-actions">
          <router-link :to="`/categories/${category.id}/edit`" class="btn btn-sm btn-warning">Edit</router-link>
          <button @click="deleteCategory(category.id)" class="btn btn-sm btn-danger">Delete</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'

const categories = ref([])

const fetchCategories = async () => {
  try {
    const response = await axios.get('/api/categories')
    categories.value = response.data
  } catch (error) {
    console.error('Failed to fetch categories:', error)
  }
}

const deleteCategory = async (id) => {
  if (confirm('Delete this category?')) {
    try {
      await axios.delete(`/api/categories/${id}`)
      fetchCategories()
    } catch (error) {
      console.error('Failed to delete category:', error)
    }
  }
}

onMounted(fetchCategories)
</script>

<style scoped>
.page-container { padding: 20px; }
.page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
.page-header h1 { margin: 0; font-size: 2rem; }
.categories-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px; }
.category-card { background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
.category-color { height: 40px; width: 100%; }
.category-content { padding: 15px; }
.category-content h3 { margin: 0 0 10px 0; }
.category-content p { margin: 0; color: #666; font-size: 0.9rem; }
.category-actions { padding: 10px 15px; border-top: 1px solid #eee; display: flex; gap: 10px; }
.btn { padding: 6px 12px; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; display: inline-block; font-size: 0.9rem; }
.btn-primary { background: #667eea; color: white; }
.btn-warning { background: #ffc107; color: #333; }
.btn-danger { background: #dc3545; color: white; }
.btn-sm { padding: 4px 8px; font-size: 0.8rem; }
</style>
