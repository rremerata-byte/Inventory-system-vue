<template>
  <div class="space-y-4">
    <div v-if="message" class="alert" :class="messageType">
      {{ message }}
    </div>

    <form @submit.prevent="submit">
      <div class="form-group">
        <label for="email" class="form-label">Email</label>
        <input
          id="email"
          v-model="form.email"
          type="email"
          class="form-control"
          required
        />
      </div>

      <div class="form-group">
        <label for="password" class="form-label">New Password</label>
        <input
          id="password"
          v-model="form.password"
          type="password"
          class="form-control"
          required
        />
      </div>

      <div class="form-group">
        <label for="password_confirmation" class="form-label">Confirm Password</label>
        <input
          id="password_confirmation"
          v-model="form.password_confirmation"
          type="password"
          class="form-control"
          required
        />
      </div>

      <button type="submit" class="btn btn-primary" :disabled="loading">
        Reset Password
      </button>
    </form>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import axios from 'axios'

const router = useRouter()
const route = useRoute()
const loading = ref(false)
const message = ref('')
const messageType = ref('alert-info')
const form = ref({
  email: '',
  token: route.params.token,
  password: '',
  password_confirmation: ''
})

const submit = async () => {
  loading.value = true
  try {
    await axios.post('/reset-password', form.value)
    message.value = 'Password reset successful! Redirecting to login...'
    messageType.value = 'alert-success'
    setTimeout(() => router.push('/login'), 1500)
  } catch (error) {
    message.value = error.response?.data?.message || 'An error occurred.'
    messageType.value = 'alert-danger'
  } finally {
    loading.value = false
  }
}
</script>

<style scoped>
.form-group {
  margin-bottom: 20px;
}

.form-label {
  font-weight: 600;
  display: block;
  margin-bottom: 8px;
  color: #333;
}

.form-control {
  width: 100%;
  padding: 12px;
  border: 1px solid #ddd;
  border-radius: 6px;
  font-size: 1rem;
}

.form-control:focus {
  outline: none;
  border-color: #667eea;
  box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.alert {
  padding: 12px 16px;
  border-radius: 6px;
  margin-bottom: 20px;
}

.alert-danger {
  background: #f8d7da;
  color: #721c24;
}

.alert-success {
  background: #d4edda;
  color: #155724;
}

.btn {
  width: 100%;
  padding: 12px 24px;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  border: none;
  border-radius: 6px;
  font-weight: 600;
  cursor: pointer;
  font-size: 1rem;
}

.btn:disabled {
  opacity: 0.7;
  cursor: not-allowed;
}

.space-y-4 {
  display: flex;
  flex-direction: column;
  gap: 16px;
}
</style>
