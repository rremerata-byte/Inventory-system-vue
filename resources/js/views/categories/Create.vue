<template>
  <div class="form-container">
    <h1>{{ isEdit ? '✏️ Edit Category' : '➕ Add Category' }}</h1>
    
    <div v-if="error" class="alert alert-error">
      {{ error }}
    </div>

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
        <button type="submit" class="btn btn-primary" :disabled="loading">
          {{ loading ? 'Saving...' : 'Save' }}
        </button>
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
const isEdit = ref(false)
const loading = ref(false)
const error = ref('')
const form = ref({ name: '', color_code: '#95a5a6' })

const saveCategory = async () => {
  error.value = ''
  loading.value = true
  
  try {
    if (isEdit.value) {
      await axios.put(`/api/categories/${route.params.id}`, form.value)
    } else {
      await axios.post('/api/categories', form.value)
    }
    router.push('/categories')
  } catch (error_obj) {
    error.value = error_obj.response?.data?.message || 'Failed to save category'
    console.error('Failed to save category:', error_obj)
  } finally {
    loading.value = false
  }
}

onMounted(async () => {
  if (route.params.id) {
    isEdit.value = true
    try {
      const response = await axios.get(`/api/categories/${route.params.id}`)
      form.value = response.data
    } catch (error_obj) {
      error.value = 'Failed to fetch category'
      console.error('Failed to fetch category:', error_obj)
    }
  }
})
</script>

<style scoped>
.form-container { padding: 20px; max-width: 600px; margin: 0 auto; }
.form { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
.form-group { margin-bottom: 15px; }
.form-group label { display: block; font-weight: 600; margin-bottom: 5px; }
.form-control { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; }
.actions { display: flex; gap: 10px; margin-top: 20px; }
.btn { padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; display: inline-block; }
.btn-primary { background: #667eea; color: white; }
.btn-primary:disabled { opacity: 0.6; cursor: not-allowed; }
.btn-secondary { background: #6c757d; color: white; }
.alert { padding: 12px; border-radius: 4px; margin-bottom: 15px; }
.alert-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
</style>
