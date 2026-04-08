<template>
  <div class="page-container">
    <h1>👤 Profile Settings</h1>
    <form @submit.prevent="updateProfile" class="form">
      <div class="form-group">
        <label>Name</label>
        <input v-model="form.name" type="text" class="form-control" required>
      </div>
      <div class="form-group">
        <label>Email</label>
        <input v-model="form.email" type="email" class="form-control" required>
      </div>
      <div class="form-group">
        <label>New Password (leave blank to keep current)</label>
        <input v-model="form.password" type="password" class="form-control">
      </div>
      <div class="form-group">
        <label>Confirm Password</label>
        <input v-model="form.password_confirmation" type="password" class="form-control">
      </div>
      <button type="submit" class="btn btn-primary">Update Profile</button>
    </form>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'

const form = ref({ name: '', email: '', password: '', password_confirmation: '' })

const updateProfile = async () => {
  try {
    await axios.put('/api/user/profile', form.value)
    alert('Profile updated successfully!')
  } catch (error) {
    console.error('Failed to update profile:', error)
  }
}

onMounted(async () => {
  try {
    const response = await axios.get('/api/user')
    form.value.name = response.data.name
    form.value.email = response.data.email
  } catch (error) {
    console.error('Failed to fetch user:', error)
  }
})
</script>

<style scoped>
.page-container { padding: 20px; max-width: 600px; margin: 0 auto; }
.form { background: white; padding: 20px; border-radius: 8px; }
.form-group { margin-bottom: 15px; }
.form-group label { display: block; font-weight: 600; margin-bottom: 5px; }
.form-control { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; }
.btn { width: 100%; padding: 12px; background: #667eea; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: 600; }
</style>
