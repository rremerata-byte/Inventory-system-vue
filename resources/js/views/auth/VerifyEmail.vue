<template>
  <div class="space-y-4">
    <p class="text-muted">Check your email for a verification link.</p>
    
    <form @submit.prevent="resendEmail">
      <button type="submit" class="btn btn-primary" :disabled="loading">
        Resend Verification Email
      </button>
    </form>

    <div v-if="message" class="alert" :class="messageType">
      {{ message }}
    </div>

    <router-link to="/logout" class="link">Logout</router-link>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import axios from 'axios'

const loading = ref(false)
const message = ref('')
const messageType = ref('alert-info')

const resendEmail = async () => {
  loading.value = true
  try {
    await axios.post('/email/verification-notification')
    message.value = 'Verification link sent!'
    messageType.value = 'alert-success'
  } catch (error) {
    message.value = 'Failed to resend. Please try again.'
    messageType.value = 'alert-danger'
  } finally {
    loading.value = false
  }
}
</script>

<style scoped>
.text-muted {
  color: #666;
  margin-bottom: 20px;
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

.alert {
  padding: 12px 16px;
  border-radius: 6px;
  margin: 20px 0;
}

.alert-danger {
  background: #f8d7da;
  color: #721c24;
}

.alert-success {
  background: #d4edda;
  color: #155724;
}

.link {
  display: block;
  color: #667eea;
  text-decoration: none;
  text-align: center;
  margin-top: 20px;
  font-size: 0.9rem;
}

.link:hover {
  text-decoration: underline;
}

.space-y-4 {
  display: flex;
  flex-direction: column;
  gap: 16px;
}
</style>
