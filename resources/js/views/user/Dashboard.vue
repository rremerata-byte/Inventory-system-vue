<template>
  <div class="page">
    <div class="main">
      <div class="greeting">
        <div class="greeting-left">
          <h1>Good morning, {{ user.name || 'Staff' }}! 👋</h1>
          <p>Here's your activity summary for today. Keep up the great work!</p>
        </div>
        <div class="greeting-right">
          <span class="greeting-date">{{ displayDate }}</span>
          <button class="quick-sale-btn" @click="goToCreateSale">＋ Add Sale</button>
        </div>
      </div>

      <div class="metrics metrics-top-products">
        <div class="card green">
          <div class="card-top">
            <div class="card-icon">🛒</div>
            <span class="card-trend trend-up">↑ {{ stats.monthlySalesCount }}</span>
          </div>
          <div class="card-value">{{ stats.monthlySalesCount }}</div>
          <div class="card-label">My Sales This Month</div>
          <div class="card-sub">Sales recorded this month</div>
        </div>

        <div class="card blue">
          <div class="card-top">
            <div class="card-icon">📦</div>
            <span class="card-trend trend-down">{{ lowStockProducts.length }} low</span>
          </div>
          <div class="card-value">{{ stats.totalProducts }}</div>
          <div class="card-label">Total Products</div>
          <div class="card-sub">Items currently in inventory</div>
        </div>

        <div class="panel top-selling-panel">
          <div class="panel-head">
            <h2>Top Selling Products</h2>
            <span class="see-all">This month</span>
          </div>
          <div class="top-prod-list">
            <div v-for="(product, index) in topProducts" :key="product.name" class="top-prod-item">
              <div :class="['prod-rank', rankClass(index)]">{{ index + 1 }}</div>
              <div class="prod-name">{{ product.name }}</div>
              <div class="prod-sold">{{ product.totalQuantity }} sold</div>
              <div class="prod-bar-wrap">
                <div class="prod-bar-track">
                  <div class="prod-bar-fill" :style="{ width: product.barWidth + '%' }"></div>
                </div>
              </div>
            </div>
            <div v-if="topProducts.length === 0" class="empty-state">No top products yet.</div>
          </div>
        </div>
      </div>

      <div class="bottom-grid">
        <div class="panel wide">
          <div class="panel-head">
            <h2>My Recent Sales</h2>
            <span class="see-all" @click.prevent="goToSales">See all →</span>
          </div>
          <div class="panel-body scrollable-panel">
            <table v-if="recentSales.length > 0">
              <thead>
                <tr>
                  <th>Product</th>
                  <th>Category</th>
                  <th>Qty</th>
                  <th>Amount</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="sale in recentSales" :key="sale.id">
                  <td>{{ sale.product_name }}</td>
                  <td>{{ sale.product?.category?.name || '—' }}</td>
                  <td>{{ sale.quantity_sold }}</td>
                  <td>₱{{ formatCurrency(sale.revenue) }}</td>
                  <td><span class="status done">Completed</span></td>
                </tr>
              </tbody>
            </table>
            <div v-else class="empty-state">No recent sales yet.</div>
          </div>
        </div>

        <div class="panel">
          <div class="panel-head">
            <h2>Today's Summary</h2>
          </div>
          <div class="summary-grid">
            <div class="summary-item">
              <div class="s-label">Sales Made</div>
              <div class="s-value">{{ stats.todaySalesCount }}</div>
              <div class="s-sub">transactions today</div>
            </div>
            <div class="summary-item">
              <div class="s-label">Revenue</div>
              <div class="s-value">₱{{ formatCurrency(stats.todayRevenue) }}</div>
              <div class="s-sub">collected today</div>
            </div>
            <div class="summary-item">
              <div class="s-label">Items Sold</div>
              <div class="s-value">{{ stats.todayItemsSold }}</div>
              <div class="s-sub">units out today</div>
            </div>
            <div class="summary-item">
              <div class="s-label">Avg. Sale</div>
              <div class="s-value">₱{{ formatCurrency(stats.averageSale) }}</div>
              <div class="s-sub">per transaction</div>
            </div>
          </div>
        </div>

        <div class="panel full">
          <div class="panel-head">
            <h2>⚠️ Low Stock Alerts</h2>
            <span class="see-all" @click.prevent="goToProducts">View products →</span>
          </div>
          <table>
            <thead>
              <tr>
                <th>Product</th>
                <th>Category</th>
                <th>Remaining Stock</th>
                <th>Min Stock</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="product in lowStockProducts" :key="product.id">
                <td>{{ product.name }}</td>
                <td>{{ product.category?.name || '—' }}</td>
                <td><span class="stock-value">{{ product.stock }} units</span></td>
                <td>{{ product.min_stock }}</td>
                <td><span :class="['status', product.stock === 0 ? 'out' : 'low']">{{ product.stock === 0 ? 'Out of Stock' : 'Low Stock' }}</span></td>
              </tr>
              <tr v-if="lowStockProducts.length === 0">
                <td colspan="5" class="empty-state">No low stock products.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import axios from 'axios'

const router = useRouter()
const loading = ref(true)
const user = ref({})
const stats = ref({
  monthlySalesCount: 0,
  todaySalesCount: 0,
  totalSales: 0,
  totalProducts: 0,
  todayRevenue: 0,
  todayItemsSold: 0,
  averageSale: 0,
  salesGrowth: 0
})
const lowStockProducts = ref([])
const recentSales = ref([])

const isAdmin = computed(() => user.value?.role === 'admin')
const displayDate = computed(() => new Date().toLocaleDateString('en-US', { weekday: 'short', month: 'long', day: '2-digit', year: 'numeric' }))

const formatCurrency = value => Number(value || 0).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 })
const formatDate = value => value ? new Date(value).toLocaleDateString('en-PH', { month: 'short', day: '2-digit', year: 'numeric' }) : '-'
const categoryWidth = value => Math.min(100, Math.max(8, (value / 20) * 100))

const topProducts = computed(() => {
  const map = {}
  recentSales.value.forEach(sale => {
    const name = sale.product_name || sale.product?.name || 'Unknown'
    const quantity = Number(sale.quantity_sold || sale.quantity || 0)
    const revenue = Number(sale.revenue || 0)
    if (!map[name]) {
      map[name] = { name, totalQuantity: 0, totalRevenue: 0 }
    }
    map[name].totalQuantity += quantity
    map[name].totalRevenue += revenue
  })
  const list = Object.values(map).sort((a, b) => b.totalRevenue - a.totalRevenue)
  const maxRevenue = list[0]?.totalRevenue || 1
  return list.slice(0, 5).map(item => ({
    ...item,
    barWidth: Math.max(16, Math.min(100, (item.totalRevenue / maxRevenue) * 100))
  }))
})

const goToCreateSale = () => router.push('/user/sales/create')
const goToSales = () => router.push('/sales')
const goToProducts = () => router.push('/products')
const rankClass = index => index === 0 ? 'rank-1' : index === 1 ? 'rank-2' : index === 2 ? 'rank-3' : 'rank-n'

onMounted(async () => {
  try {
    const [userRes, dashboardRes] = await Promise.all([
      axios.get('/api/user'),
      axios.get('/api/dashboard')
    ])
    user.value = userRes.data
      const data = dashboardRes.data
    stats.value = {
      monthlySalesCount: data.monthlySalesCount ?? 0,
      todaySalesCount: data.todaySalesCount ?? 0,
      totalSales: data.totalRevenue ?? 0,
      totalProducts: data.totalProducts ?? data.totalProducts ?? 0,
      todayRevenue: data.todayRevenue ?? 0,
      todayItemsSold: data.todayItemsSold ?? 0,
      averageSale: data.averageSale ?? 0,
      salesGrowth: data.salesGrowth ?? 0
    }
    lowStockProducts.value = data.lowStockProducts || []
    recentSales.value = data.recentSales || []
  } catch (error) {
    console.error('Failed to load staff dashboard:', error)
  } finally {
    loading.value = false
  }
})
</script>

<style scoped>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{--bg:#f0f2f7;--surface:#ffffff;--surface2:#f7f8fc;--border:#e4e7ef;--text:#1a1d2e;--muted:#8b90a7;--green:#0ea870;--red:#e84646;--amber:#e8900a;--blue:#2c72e8;}
body{font-family:'Outfit',sans-serif;background:var(--bg);color:var(--text);min-height:100vh;}
.page{display:flex;min-height:100vh;}
.main{flex:1;padding:28px 32px;max-width:1400px;margin:0 auto;}
.greeting{background:linear-gradient(135deg,#1e3a8a 0%,#2c72e8 50%,#0ea870 100%);border-radius:18px;padding:28px 32px;margin-bottom:24px;display:flex;align-items:center;justify-content:space-between;box-shadow:0 4px 20px rgba(44,114,232,0.25);position:relative;overflow:hidden;}
.greeting::before{content:'';position:absolute;top:-40px;right:-40px;width:180px;height:180px;border-radius:50%;background:rgba(255,255,255,0.07);}
.greeting::after{content:'';position:absolute;bottom:-60px;right:80px;width:140px;height:140px;border-radius:50%;background:rgba(255,255,255,0.05);}
.greeting-left h1{font-size:26px;font-weight:700;color:#fff;letter-spacing:-0.3px;}
.greeting-left p{font-size:14px;color:rgba(255,255,255,0.8);margin-top:8px;max-width:560px;}
.greeting-right{display:flex;flex-direction:column;align-items:flex-end;gap:10px;z-index:1;}
.greeting-date{font-size:12px;color:rgba(255,255,255,0.8);font-family:'DM Mono',monospace;}
.quick-sale-btn{background:#fff;color:#2c72e8;border:none;border-radius:10px;padding:12px 22px;font-size:13px;font-weight:700;cursor:pointer;font-family:'Outfit',sans-serif;box-shadow:0 2px 10px rgba(0,0,0,0.15);transition:transform .15s,box-shadow .15s;display:flex;align-items:center;gap:8px;}
.quick-sale-btn:hover{transform:translateY(-2px);box-shadow:0 6px 18px rgba(0,0,0,0.2);}
.metrics{display:grid;grid-template-columns:repeat(3,1fr);gap:20px;row-gap:18px;margin-bottom:22px;}
.card{background:var(--surface);border:1px solid var(--border);border-radius:16px;padding:18px;position:relative;overflow:hidden;transition:transform .2s,box-shadow .2s;box-shadow:0 1px 4px rgba(0,0,0,0.05);}
.card:hover{transform:translateY(-3px);box-shadow:0 10px 30px rgba(0,0,0,0.09);}
.card-top{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:14px;}
.card-icon{width:42px;height:42px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:18px;}
.card.green .card-icon{background:#dcfdf0;}
.card.amber .card-icon{background:#fef3dc;}
.card.blue .card-icon{background:#dceeff;}
.card-trend{font-size:11px;font-weight:600;padding:4px 10px;border-radius:20px;}
.trend-up{background:#dcfdf0;color:#0ea870;}
.trend-down{background:#fdeaea;color:#e84646;}
.card-value{font-size:28px;font-weight:700;font-family:'DM Mono',monospace;letter-spacing:-1px;color:var(--text);margin-top:6px;}
.card-label{font-size:11px;color:var(--muted);margin-top:8px;font-weight:500;letter-spacing:0.2px;text-transform:uppercase;}
.card-sub{margin-top:12px;padding-top:12px;border-top:1px solid var(--border);font-size:12px;color:var(--muted);}
.bottom-grid{display:grid;grid-template-columns:1.5fr 1fr 1fr;gap:16px;}
.panel{background:var(--surface);border:1px solid var(--border);border-radius:20px;overflow:hidden;box-shadow:0 14px 40px rgba(15,23,42,0.06);transition:transform .2s,box-shadow .2s;}
.panel:hover{transform:translateY(-2px);box-shadow:0 24px 60px rgba(15,23,42,0.08);}
.panel.wide{grid-column:span 2;}
.panel.full{grid-column:span 3;}
.panel-head{padding:18px 24px;border-bottom:1px solid rgba(148,163,184,0.15);display:flex;align-items:center;justify-content:space-between;background:rgba(255,255,255,0.92);backdrop-filter:blur(8px);}
.top-selling-panel{padding:16px;}
.top-selling-panel .panel-head{padding:14px 18px;margin-bottom:10px;}
.top-selling-panel .top-prod-list{padding:0;}
.top-selling-panel .top-prod-item{padding:10px 16px;gap:12px;}
.top-selling-panel .prod-bar-wrap{width:70px;}
.panel-head h2{font-size:14px;font-weight:700;color:var(--text);}
.see-all{font-size:12px;color:var(--blue);cursor:pointer;font-weight:700;padding:6px 12px;border-radius:999px;background:#dceeff;}
.panel-body{padding:22px;}
.scrollable-panel{max-height:340px;overflow-y:auto;}
table{width:100%;border-collapse:collapse;min-width:640px;}
th{font-size:12px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:0.08em;padding:14px 20px;text-align:left;background:rgba(248,250,252,0.96);border-bottom:1px solid rgba(148,163,184,0.16);}
td{padding:14px 20px;font-size:13px;color:var(--text);border-bottom:1px solid rgba(226,232,240,0.8);}
tr:last-child td{border-bottom:none;}
tr:hover td{background:#eff6ff;}
.empty-state{padding:34px 0;text-align:center;color:#6b7280;}
.summary-grid{display:grid;grid-template-columns:1fr 1fr;gap:0;}
.summary-item{padding:18px 22px;border-bottom:1px solid var(--border);border-right:1px solid var(--border);}
.summary-item:nth-child(even){border-right:none;}
.summary-item:nth-last-child(-n+2){border-bottom:none;}
.s-label{font-size:11px;color:var(--muted);text-transform:uppercase;letter-spacing:0.3px;font-weight:600;margin-bottom:6px;}
.s-value{font-size:22px;font-weight:700;font-family:'DM Mono',monospace;color:var(--text);}
.s-sub{font-size:12px;color:var(--muted);margin-top:4px;}
.top-prod-list{padding:4px 0;}
.top-prod-item{display:flex;align-items:center;gap:14px;padding:12px 22px;border-bottom:1px solid #f0f2f7;transition:background .15s;}
.top-prod-item:hover{background:#f7f9ff;}
.top-prod-item:last-child{border-bottom:none;}
.prod-rank{width:24px;height:24px;border-radius:6px;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;flex-shrink:0;}
.rank-1{background:#fff3cd;color:#b8860b;}
.rank-2{background:#f0f0f0;color:#666;}
.rank-3{background:#fde8dc;color:#b05a2a;}
.rank-n{background:#f0f2f7;color:var(--muted);}
.prod-name{flex:1;font-size:13px;font-weight:500;}
.prod-sold{font-size:12px;color:#64748b;font-family:'DM Mono',monospace;}
.prod-bar-wrap{width:80px;}
.prod-bar-track{height:5px;background:#eef0f6;border-radius:4px;overflow:hidden;}
.prod-bar-fill{height:100%;border-radius:4px;background:linear-gradient(90deg,#2c72e8,#5ba4f5);}
.stock-value{font-family:'DM Mono',monospace;font-weight:600;color:#e84646;}
@media (max-width:1220px){.bottom-grid{grid-template-columns:1fr;}.panel.wide,.panel.full{grid-column:span 1;}.metrics{grid-template-columns:1fr;}} 
@media (max-width:860px){.main{padding:20px;}.greeting{flex-direction:column;align-items:flex-start;}.panel-head{flex-direction:column;align-items:flex-start;gap:10px;}.bottom-grid{gap:20px;}}
</style>
