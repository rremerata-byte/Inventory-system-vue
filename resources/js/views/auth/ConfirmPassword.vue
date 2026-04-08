<template>
  <div class="space-y-4">
    <div v-if="message" class="alert" :class="messageType">
      {{ message }}
    </div>

    <form @submit.prevent="confirm">
      <div class="form-group">
        <label for="password" class="form-label">Confirm Password</label>
        <input
          id="password"
          v-model="form.password"
          type="password"
          class="form-control"
          autocomplete="current-password"
          required
        />
      </div>

      <button type="submit" class="btn btn-primary" :disabled="loading">
        Confirm
      </button>
    </form>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import axios from 'axios'

const loading = ref(false)
const message = ref('')
const messageType = ref('alert-info')
const form = ref({ password: '' })

const confirm = async () => {
  loading.value = true
  try {
    await axios.post('/confirm-password', form.value)
    message.value = 'Password confirmed!'
    messageType.value = 'alert-success'
  } catch (error) {
    message.value = 'Password confirmation failed.'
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
