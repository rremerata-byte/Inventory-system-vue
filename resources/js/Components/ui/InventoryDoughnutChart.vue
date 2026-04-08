<template>
  <div class="rounded-lg bg-white p-3">
    <Doughnut :data="chartData" :options="chartOptions" />
  </div>
</template>

<script setup>
import { computed } from 'vue'
import { Doughnut } from 'vue-chartjs'
import {
  Chart as ChartJS,
  Title,
  Tooltip,
  Legend,
  ArcElement
} from 'chart.js'

ChartJS.register(Title, Tooltip, Legend, ArcElement)

const props = defineProps({
  inStock: { type: Number, default: 0 },
  outOfStock: { type: Number, default: 0 }
})

const chartData = computed(() => ({
  labels: ['In Stock', 'Out of Stock'],
  datasets: [
    {
      data: [props.inStock, props.outOfStock],
      backgroundColor: ['#10b981', '#ef4444'],
      borderColor: ['#10b981', '#ef4444'],
      borderWidth: 1
    }
  ]
}))

const chartOptions = {
  responsive: true,
  maintainAspectRatio: false,
  plugins: {
    legend: { position: 'bottom', labels: { color: '#475569' } }
  }
}
</script>
