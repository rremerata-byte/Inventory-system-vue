<template>
  <div class="form-container">
    <h1>✏️ Edit Category</h1>
    <form @submit.prevent="saveCategory" class="form">
      <div class="form-group">
        <label>Category Name</label>
        <input v-model="form.name" type="text" class="form-control" required>
      </div>
      <div class="form-group">
        <label>Color Code</label>
        <input v-model="form.color_code" type="color" class="form-control">
      </div>
      <div class="actions">
        <button type="submit" class="btn btn-primary">Save</button>
        <router-link to="/categories" class="btn btn-secondary">Cancel</router-link>
      </div>
    </form>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import axios from 'axios'

const router = useRouter()
const route = useRoute()
const form = ref({})

const saveCategory = async () => {
  try {
    await axios.put(`/api/categories/${route.params.id}`, form.value)
    router.push('/categories')
  } catch (error) {
    console.error('Failed to save category:', error)
  }
}

onMounted(async () => {
  try {
    const response = await axios.get(`/api/categories/${route.params.id}`)
    form.value = response.data
  } catch (error) {
    console.error('Failed to fetch category:', error)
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
.btn { padding: 10px 20px; border: none; cursor: pointer; text-decoration: none; display: inline-block; border-radius: 4px; }
.btn-primary { background: #667eea; color: white; }
.btn-secondary { background: #6c757d; color: white; }
</style>
