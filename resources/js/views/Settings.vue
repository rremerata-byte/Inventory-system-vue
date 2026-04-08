<template>
  <div class="page-container">
    <h1>⚙️ Settings</h1>

    <div class="settings-card">
      <h3>System Settings</h3>
      <p>Application configuration and preferences.</p>
      <div class="setting-item">
        <label>App Name:</label>
        <p>{{ settings.appName }}</p>
      </div>
      <div class="setting-item">
        <label>Version:</label>
        <p>{{ settings.version }}</p>
      </div>
    </div>

    <div class="settings-card logs-card">
      <div class="settings-card-header">
        <div>
          <h3>{{ logTitle }}</h3>
          <p>Recent {{ userRoleLabel }} activity logs.</p>
        </div>
        <div class="settings-card-actions">
          <button class="refresh-btn" @click="fetchLogs">Refresh</button>
          <a v-if="isAdmin" href="/logs" class="view-all-link">View all</a>
        </div>
      </div>

      <div v-if="loading" class="log-status">Loading activity logs...</div>
      <div v-if="errorMessage" class="log-status log-error">{{ errorMessage }}</div>

      <table v-if="!loading && !errorMessage" class="logs-table">
        <thead>
          <tr>
            <th>Time</th>
            <th>User</th>
            <th>Action</th>
            <th>Details</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="log in logs" :key="log.id">
            <td>{{ formatDate(log.logged_at || log.created_at || log.updated_at) }}</td>
            <td>{{ log.user?.name || 'System' }}</td>
            <td>{{ log.action }}</td>
            <td>{{ log.details || log.description || 'No details' }}</td>
          </tr>
          <tr v-if="logs.length === 0">
            <td colspan="4" class="text-center">No activity logs found for this role.</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import axios from 'axios'
import { useAuthStore } from '@/stores/authStore'

const authStore = useAuthStore()
const isAdmin = computed(() => authStore.user?.role === 'admin')
const settings = ref({
  appName: 'Rainbow Direct Selling - Inventory System',
  version: '1.0.0'
})

const logs = ref([])
const loading = ref(false)
const errorMessage = ref('')

const userRole = computed(() => authStore.user?.role || 'staff')
const userRoleLabel = computed(() => userRole.value === 'admin' ? 'Admin' : 'Staff')
const logTitle = computed(() => `${userRoleLabel.value} Activity Logs`)

const formatDate = dateString => {
  if (!dateString) {
    return 'No date'
  }

  const parsed = new Date(dateString)
  if (Number.isNaN(parsed.getTime())) {
    return 'No date'
  }

  return parsed.toLocaleString('en-PH', {
    weekday: 'short',
    year: 'numeric',
    month: 'short',
    day: '2-digit',
    hour: '2-digit',
    minute: '2-digit'
  })
}

const fetchLogs = async () => {
  loading.value = true
  errorMessage.value = ''

  try {
    const response = await axios.get('/api/logs', {
      params: { user_role: userRole.value }
    })
    logs.value = response.data
  } catch (error) {
    console.error('Failed to load activity logs:', error)
    errorMessage.value = 'Could not fetch activity logs at this time.'
  } finally {
    loading.value = false
  }
}

onMounted(fetchLogs)
</script>

<style scoped>
.page-container { padding: 20px; max-width: 1000px; margin: 0 auto; }
.settings-card { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 12px rgba(0,0,0,0.06); margin-bottom: 24px; }
.settings-card h3 { margin-top: 0; }
.setting-item { margin: 15px 0; padding: 14px; background: #f8f9fa; border-radius: 8px; }
.setting-item label { font-weight: 700; display: block; margin-bottom: 6px; color: #334155; }
.setting-item p { margin: 0; color: #475569; }
.logs-card { padding: 24px; }
.settings-card-header { display: flex; justify-content: space-between; align-items: center; gap: 16px; margin-bottom: 18px; }
.settings-card-actions { display: flex; align-items: center; gap: 12px; }
.refresh-btn { border: none; background: #2563eb; color: white; padding: 10px 16px; border-radius: 10px; cursor: pointer; transition: background .2s; }
.refresh-btn:hover { background: #1d4ed8; }
.view-all-link { color: #1d4ed8; font-weight: 600; text-decoration: none; }
.view-all-link:hover { text-decoration: underline; }
.logs-table { width: 100%; border-collapse: collapse; margin-top: 12px; }
.logs-table th, .logs-table td { padding: 14px 16px; border-bottom: 1px solid #e2e8f0; text-align: left; }
.logs-table th { background: #f1f5f9; font-size: 12px; text-transform: uppercase; letter-spacing: .04em; color: #475569; }
.logs-table td { color: #0f172a; }
.text-center { text-align: center; color: #64748b; padding: 20px 0; }
.log-status { padding: 16px 0; color: #475569; font-size: 14px; }
.log-error { color: #b91c1c; }
</style>
