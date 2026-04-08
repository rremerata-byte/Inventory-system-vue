<template>
  <div class="dashboard-container">
    <div v-if="loading" class="loading">Loading dashboard...</div>
    
    <template v-else>
      <h2 class="page-title">📊 Dashboard</h2>
      <p class="page-subtitle">Detailed view of sales and item movement</p>

      <!-- Stats Row -->
      <div class="stats-row">
        <div class="stat-box">
          <div class="stat-label">Current Inventory Value</div>
          <div class="stat-value">₱{{ formatCurrency(stats.inventoryValue) }}</div>
        </div>
        <div class="stat-box">
          <div class="stat-label">No. of Product Types</div>
          <div class="stat-value">{{ stats.productCount }}</div>
        </div>
        <div class="stat-box">
          <div class="stat-label">Average Item Price</div>
          <div class="stat-value">₱{{ formatCurrency(stats.averagePrice) }}</div>
        </div>
        <div class="stat-box">
          <div class="stat-label">All Time Items Sold</div>
          <div class="stat-value">{{ stats.totalItemsSold }}</div>
        </div>
        <div class="stat-box">
          <div class="stat-label">All Time Sales</div>
          <div class="stat-value">₱{{ formatCurrency(stats.totalSales) }}</div>
        </div>
      </div>

      <!-- Low Stock Alert -->
      <div v-if="isAdmin && lowStockProducts.length > 0" class="alert alert-warning">
        <strong>⚠️ Alert:</strong> {{ lowStockProducts.length }} product(s) are low on stock!
      </div>

      <!-- Low Stock Products Table -->
      <div v-if="isAdmin && lowStockProducts.length > 0" class="card">
        <div class="card-header">
          <h3>🚨 Low Stock Products</h3>
        </div>
        <div class="card-body">
          <table class="data-table">
            <thead>
              <tr>
                <th>Product Name</th>
                <th>Current Stock</th>
                <th>Min Stock</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="product in lowStockProducts" :key="product.id">
                <td>{{ product.name }}</td>
                <td>{{ product.stock }}</td>
                <td>{{ product.min_stock }}</td>
                <td>
                  <span v-if="product.stock === 0" class="badge badge-danger">OUT OF STOCK</span>
                  <span v-else class="badge badge-warning">LOW STOCK</span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Recent Sales -->
      <div class="card">
        <div class="card-header">
          <h3>📈 Recent Sales</h3>
        </div>
        <div class="card-body">
          <table v-if="recentSales.length > 0" class="data-table">
            <thead>
              <tr>
                <th>Date</th>
                <th>Product</th>
                <th>Quantity</th>
                <th>Amount</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="sale in recentSales" :key="sale.id">
                <td>{{ formatDate(sale.sold_at) }}</td>
                <td>{{ sale.product_name }}</td>
                <td>{{ sale.quantity_sold }}</td>
                <td>₱{{ formatCurrency(sale.revenue) }}</td>
              </tr>
            </tbody>
          </table>
          <p v-else class="text-muted">No recent sales</p>
        </div>
      </div>
    </template>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue'
import axios from 'axios'

const loading = ref(true)
const stats = ref({
  inventoryValue: 0,
  productCount: 0,
  averagePrice: 0,
  totalItemsSold: 0,
  totalSales: 0
})
const lowStockProducts = ref([])
const recentSales = ref([])
const user = ref(null)

const isAdmin = computed(() => user.value?.role === 'admin')

const formatCurrency = (value) => {
  return parseFloat(value || 0).toFixed(2)
}

const formatDate = (date) => {
  return new Date(date).toLocaleDateString('en-PH')
}

onMounted(async () => {
  try {
    const [userRes, dashboardRes] = await Promise.all([
      axios.get('/api/user'),
      axios.get('/api/dashboard')
    ])
    
    user.value = userRes.data
    stats.value = dashboardRes.data.stats
    lowStockProducts.value = dashboardRes.data.lowStockProducts || []
    recentSales.value = dashboardRes.data.recentSales || []
  } catch (error) {
    console.error('Failed to load dashboard:', error)
  } finally {
    loading.value = false
  }
})
</script>

<style scoped>
.dashboard-container {
  padding: 20px;
}

.page-title {
  font-size: 2rem;
  font-weight: 700;
  margin-bottom: 10px;
  color: #333;
}

.page-subtitle {
  font-size: 0.95rem;
  color: #666;
  margin-bottom: 30px;
}

.loading {
  text-align: center;
  padding: 40px;
  font-size: 1.1rem;
  color: #666;
}

.stats-row {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 20px;
  margin-bottom: 30px;
}

.stat-box {
  background: white;
  padding: 20px;
  border-radius: 8px;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
  border-left: 5px solid #667eea;
}

.stat-label {
  font-size: 0.85rem;
  color: #666;
  font-weight: 600;
  margin-bottom: 10px;
}

.stat-value {
  font-size: 1.8rem;
  font-weight: 700;
  color: #333;
}

.alert {
  padding: 15px 20px;
  border-radius: 8px;
  margin-bottom: 20px;
}

.alert-warning {
  background: #fff3cd;
  color: #856404;
  border: 1px solid #ffeeba;
}

.card {
  background: white;
  border-radius: 8px;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
  margin-bottom: 20px;
  overflow: hidden;
}

.card-header {
  padding: 20px;
  background: #f8f9fa;
  border-bottom: 1px solid #e0e0e0;
}

.card-header h3 {
  margin: 0;
  font-size: 1.2rem;
  color: #333;
}

.card-body {
  padding: 20px;
}

.data-table {
  width: 100%;
  border-collapse: collapse;
}

.data-table th {
  background: #f8f9fa;
  padding: 12px;
  text-align: left;
  font-weight: 600;
  color: #333;
  border-bottom: 2px solid #e0e0e0;
}

.data-table td {
  padding: 12px;
  border-bottom: 1px solid #e0e0e0;
}

.data-table tr:hover {
  background: #f9f9f9;
}

.badge {
  display: inline-block;
  padding: 6px 12px;
  border-radius: 6px;
  font-weight: 600;
  font-size: 0.85rem;
}

.badge-danger {
  background: #f8d7da;
  color: #721c24;
}

.badge-warning {
  background: #fff3cd;
  color: #856404;
}

.text-muted {
  color: #666;
  text-align: center;
  padding: 20px;
}

@media (max-width: 768px) {
  .stats-row {
    grid-template-columns: 1fr;
  }

  .page-title {
    font-size: 1.5rem;
  }
}
</style>
