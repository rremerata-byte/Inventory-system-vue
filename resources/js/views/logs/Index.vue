<template>
  <div class="page-container">
    <h1>📋 Activity Logs</h1>
    <table class="data-table">
      <thead>
        <tr>
          <th>Date</th>
          <th>User</th>
          <th>Action</th>
          <th>Description</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="log in logs" :key="log.id">
          <td>{{ formatDate(log.created_at) }}</td>
          <td>{{ log.user?.name || 'System' }}</td>
          <td><span class="badge" :class="`badge-${log.action}`">{{ log.action }}</span></td>
          <td>{{ log.details || log.description || 'No details' }}</td>
        </tr>
        <tr v-if="logs.length === 0">
          <td colspan="4" class="text-center">No activity logs found</td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'

const logs = ref([])

const formatDate = (date) => new Date(date).toLocaleString('en-PH')

onMounted(async () => {
  try {
    const response = await axios.get('/api/logs')
    logs.value = response.data
  } catch (error) {
    console.error('Failed to fetch logs:', error)
  }
})
</script>

<style scoped>
.page-container { padding: 20px; }
.data-table { width: 100%; border-collapse: collapse; background: white; }
.data-table th { background: #f8f9fa; padding: 12px; text-align: left; border-bottom: 2px solid #ddd; font-weight: 600; }
.data-table td { padding: 12px; border-bottom: 1px solid #e0e0e0; }
.badge { display: inline-block; padding: 4px 8px; border-radius: 4px; font-size: 0.85rem; font-weight: 600; background: #e0e0e0; color: #333; }
.text-center { text-align: center; }
</style>
