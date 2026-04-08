<template>
  <div class="space-y-4">
    <div id="form-status" v-if="message" class="alert" :class="messageType">
      {{ message }}
    </div>

    <form @submit.prevent="register">
      <div class="form-group">
        <label for="name" class="form-label">Full Name</label>
        <input
          id="name"
          v-model="form.name"
          type="text"
          class="form-control"
          autocomplete="name"
          required
        />
        <div v-if="errors.name" class="error-message">{{ errors.name[0] }}</div>
      </div>

      <div class="form-group">
        <label for="email" class="form-label">Email Address</label>
        <input
          id="email"
          v-model="form.email"
          type="email"
          class="form-control"
          autocomplete="email"
          required
        />
        <div v-if="errors.email" class="error-message">{{ errors.email[0] }}</div>
      </div>

      <div class="form-group">
        <label for="password" class="form-label">Password</label>
        <input
          id="password"
          v-model="form.password"
          type="password"
          class="form-control"
          autocomplete="new-password"
          required
        />
        <div v-if="errors.password" class="error-message">{{ errors.password[0] }}</div>
      </div>

      <div class="form-group">
        <label for="password_confirmation" class="form-label">Confirm Password</label>
        <input
          id="password_confirmation"
          v-model="form.password_confirmation"
          type="password"
          class="form-control"
          autocomplete="new-password"
          required
        />
        <div v-if="errors.password_confirmation" class="error-message">{{ errors.password_confirmation[0] }}</div>
      </div>

      <button type="submit" class="btn btn-primary btn-block" :disabled="loading">
        <span v-if="!loading">Create Account</span>
        <span v-else>Creating Account...</span>
      </button>
    </form>

    <div class="auth-links">
      <router-link to="/login" class="link">Already have an account? Sign In</router-link>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/authStore'
import axios from 'axios'

const router = useRouter()
const authStore = useAuthStore()
const loading = ref(false)
const message = ref('')
const messageType = ref('alert-info')
const form = ref({
  name: '',
  email: '',
  password: '',
  password_confirmation: ''
})
const errors = ref({})

const getRedirectPath = () => {
  const role = authStore.user?.role?.toLowerCase() || ''
  if (role === 'admin') {
    return '/admin/dashboard'
  }
  return '/dashboard'
}

const register = async () => {
  loading.value = true
  errors.value = {}
  message.value = ''

  try {
    const response = await axios.post('/register', form.value)
    // Store user data if returned
    if (response.data && response.data.user) {
      authStore.setUser(response.data.user)
    }
    message.value = 'Registration successful! Redirecting...'
    messageType.value = 'alert-success'
    setTimeout(() => {
      router.push(getRedirectPath())
    }, 1500)
  } catch (error) {
    if (error.response?.status === 422) {
      errors.value = error.response.data.errors || {}
      message.value = 'Please fix the errors below.'
      messageType.value = 'alert-danger'
    } else {
      message.value = 'Registration failed. Please try again.'
      messageType.value = 'alert-danger'
    }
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
  font-size: 0.95rem;
}

.form-control {
  width: 100%;
  padding: 12px;
  border: 1px solid #ddd;
  border-radius: 6px;
  font-size: 1rem;
  transition: border-color 0.3s, box-shadow 0.3s;
}

.form-control:focus {
  outline: none;
  border-color: #667eea;
  box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.error-message {
  color: #dc3545;
  font-size: 0.85rem;
  margin-top: 4px;
}

.alert {
  padding: 12px 16px;
  border-radius: 6px;
  margin-bottom: 20px;
}

.alert-danger {
  background: #f8d7da;
  color: #721c24;
  border: 1px solid #f5c6cb;
}

.alert-success {
  background: #d4edda;
  color: #155724;
  border: 1px solid #c3e6cb;
}

.btn {
  padding: 12px 24px;
  border: none;
  border-radius: 6px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s;
  font-size: 1rem;
}

.btn-primary {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
}

.btn-primary:hover:not(:disabled) {
  transform: translateY(-2px);
  box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
}

.btn-primary:disabled {
  opacity: 0.7;
  cursor: not-allowed;
}

.btn-block {
  width: 100%;
}

.auth-links {
  text-align: center;
  margin-top: 20px;
}

.link {
  color: #667eea;
  text-decoration: none;
  font-size: 0.9rem;
  transition: color 0.3s;
}

.link:hover {
  color: #764ba2;
  text-decoration: underline;
}

.space-y-4 {
  display: flex;
  flex-direction: column;
  gap: 16px;
}
</style>
