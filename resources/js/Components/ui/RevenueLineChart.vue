<template>
  <div class="rounded-lg bg-white p-3">
    <Line :data="chartData" :options="chartOptions" />
  </div>
</template>

<script setup>
import { computed } from 'vue'
import { Line } from 'vue-chartjs'
import {
  Chart as ChartJS,
  Title,
  Tooltip,
  Legend,
  LineElement,
  PointElement,
  LinearScale,
  CategoryScale,
  Filler
} from 'chart.js'

ChartJS.register(Title, Tooltip, Legend, LineElement, PointElement, LinearScale, CategoryScale, Filler)

const props = defineProps({
  labels: { type: Array, default: () => [] },
  values: { type: Array, default: () => [] }
})

const chartData = computed(() => ({
  labels: props.labels,
  datasets: [
    {
      label: 'Revenue (₱)',
      data: props.values,
      fill: true,
      borderColor: '#3b82f6',
      backgroundColor: 'rgba(59, 130, 246, 0.15)',
      tension: 0.3,
      pointBackgroundColor: '#3b82f6',
      pointBorderColor: '#fff'
    }
  ]
}))

const chartOptions = {
  responsive: true,
  maintainAspectRatio: false,
  plugins: {
    legend: { display: false },
    tooltip: { mode: 'index', intersect: false }
  },
  scales: {
    x: { ticks: { color: '#64748b' }, grid: { color: 'rgba(226,232,240,0.8)' } },
    y: {
      ticks: { color: '#64748b' },
      grid: { color: 'rgba(226,232,240,0.8)' },
      beginAtZero: true
    }
  }
}
</script>
