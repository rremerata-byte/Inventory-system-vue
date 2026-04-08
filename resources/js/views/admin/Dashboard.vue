<template>
  <div class="page">
    <div class="main">
      <div class="hero-banner">
        <div class="hero-copy">
          <h1>Welcome back, Admin!</h1>
          <p>Here is the latest overview of inventory, orders, and sales performance.</p>
        </div>
        <div class="hero-actions">
          <div class="hero-chip">{{ displayDate }}</div>
          <button class="btn-primary" @click="goToPurchaseOrders">Review Orders</button>
        </div>
      </div>

      <div class="metrics">
        <div class="card green">
          <div class="card-top">
            <div class="card-icon">📦</div>
            <span class="card-trend trend-up">+{{ totals.newProducts }} added</span>
          </div>
          <div class="card-value">{{ totals.totalProducts }}</div>
          <div class="card-label">Total Products</div>
          <div class="card-sub">New products this month</div>
        </div>

        <div class="card blue">
          <div class="card-top">
            <div class="card-icon">🛒</div>
            <span class="card-trend trend-up">+{{ totals.salesGrowth }}%</span>
          </div>
          <div class="card-value">₱{{ formatCurrency(totals.totalRevenue) }}</div>
          <div class="card-label">Total Revenue</div>
          <div class="card-sub">Last 30 days</div>
        </div>

        <div class="card red">
          <div class="card-top">
            <div class="card-icon">⚠️</div>
            <span class="card-trend trend-down">{{ totals.lowStockCount }} items</span>
          </div>
          <div class="card-value">Low Stock</div>
          <div class="card-label">Critical Inventory</div>
          <div class="card-sub">Needs restocking soon</div>
        </div>

        <div class="card amber">
          <div class="card-top">
            <div class="card-icon">📋</div>
            <span class="card-trend trend-up">{{ totals.purchaseOrders }} pending</span>
          </div>
          <div class="card-value">Orders</div>
          <div class="card-label">Purchase Requests</div>
          <div class="card-sub">Awaiting approval</div>
        </div>
      </div>

      <div class="bottom-grid">
        <div class="panel wide">
          <div class="panel-head">
            <h2>Recent Sales</h2>
            <span class="see-all" @click.prevent="goToSales">See all →</span>
          </div>
          <div class="scrollable-table">
            <table>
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
                  <td>{{ sale.product.name }}</td>
                  <td>{{ sale.product.category?.name || '—' }}</td>
                  <td>{{ sale.quantity }}</td>
                  <td>₱{{ formatCurrency(sale.revenue) }}</td>
                  <td>
                    <span :class="['status', stockStatus(sale.product)]">
                      {{ stockText(sale.product) }}
                    </span>
                  </td>
                </tr>
                <tr v-if="recentSales.length === 0">
                  <td colspan="5" class="empty-state">No sales recorded yet.</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <div class="panel">
          <div class="panel-head">
            <h2>Activity Log</h2>
            <span class="see-all" @click.prevent="goToActivity">View all</span>
          </div>
          <div class="activity-list">
            <div class="act-item" v-for="activity in recentActivity" :key="activity.id">
              <div :class="['act-dot', activityDot(activity.color_class)]"></div>
              <div class="act-text">
                {{ activity.action }}<br>
                <span>by {{ activity.user?.name || 'System' }}</span>
              </div>
              <div class="act-time">{{ timeAgo(activity.created_at) }}</div>
            </div>
            <div v-if="recentActivity.length === 0" class="act-item">No activity yet.</div>
          </div>
        </div>

        <div class="panel full">
          <div class="panel-head">
            <h2>Stock by Category</h2>
          </div>
          <div class="cat-grid">
            <div class="cat-item" v-for="category in stockByCategory" :key="category.category">
              <div class="cat-top">
                <span>{{ category.category }}</span>
                <span>{{ category.total_stock }} units</span>
              </div>
              <div class="bar-track"><div class="bar-fill" :style="{ width: categoryWidth(category.total_stock) + '%', background: categoryGradient(category.category) }"></div></div>
            </div>
            <div v-if="stockByCategory.length === 0" class="empty-state">No category stock available.</div>
          </div>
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
const displayDate = computed(() => new Date().toLocaleDateString('en-US', { weekday: 'short', month: 'long', day: '2-digit', year: 'numeric' }))

const totals = ref({
  totalProducts: 0,
  totalRevenue: 0,
  lowStockCount: 0,
  purchaseOrders: 0,
  newProducts: 12,
  salesGrowth: 8.4,
  lowStockDelta: 5
})

const recentSales = ref([])
const recentActivity = ref([])
const stockByCategory = ref([])

const stockStatus = product => {
  if (!product || typeof product.stock !== 'number') return 'out'
  if (product.stock === 0) return 'out'
  if (product.stock <= (product.min_stock ?? 10)) return 'low'
  return 'in'
}

const stockText = product => {
  if (!product || typeof product.stock !== 'number') return 'Out of Stock'
  if (product.stock === 0) return 'Out of Stock'
  if (product.stock <= (product.min_stock ?? 10)) return 'Low Stock'
  return 'In Stock'
}

const activityDot = status => {
  if (!status) return 'blue'
  if (status.includes('success') || status.includes('green')) return 'green'
  if (status.includes('warning') || status.includes('amber')) return 'amber'
  if (status.includes('danger') || status.includes('red')) return 'red'
  return 'blue'
}

const categoryGradient = category => {
  const map = {
    Electronics: 'linear-gradient(90deg,#2c72e8,#5ba4f5)',
    Furniture: 'linear-gradient(90deg,#7c3aed,#a78bfa)',
    Supplies: 'linear-gradient(90deg,#0ea870,#34d399)',
    Appliances: 'linear-gradient(90deg,#e8900a,#ffb347)',
    Tools: 'linear-gradient(90deg,#e84646,#ff7b7b)',
    Accessories: 'linear-gradient(90deg,#0891b2,#38bdf8)'
  }
  return map[category] || 'linear-gradient(90deg,#6b7280,#9ca3af)'
}

const categoryWidth = value => {
  const total = stockByCategory.value.reduce((sum, item) => sum + (item.total_stock || 0), 0) || 1
  return Math.min(100, Math.floor((value / total) * 100))
}

const formatCurrency = value => Number(value || 0).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 })

const timeAgo = datetime => {
  const diff = Math.floor((Date.now() - new Date(datetime).getTime()) / 1000)
  if (diff < 60) return `${diff}s ago`
  if (diff < 3600) return `${Math.floor(diff / 60)}m ago`
  if (diff < 86400) return `${Math.floor(diff / 3600)}h ago`
  return `${Math.floor(diff / 86400)}d ago`
}

const fetchDashboardData = async () => {
  try {
    const res = await axios.get('/api/admin/dashboard', {
      params: {
        start_date: new Date(new Date().setDate(new Date().getDate() - 30)).toISOString().split('T')[0],
        end_date: new Date().toISOString().split('T')[0]
      }
    })

    const data = res.data

    totals.value.totalProducts = data.totalProducts ?? 0
    totals.value.totalRevenue = data.totalRevenue ?? 0
    totals.value.lowStockCount = data.lowStockCount ?? 0
    totals.value.purchaseOrders = data.purchaseOrders ?? 0

    totals.value.newProducts = Number(data.newProducts ?? 12)
    totals.value.salesGrowth = Number(data.salesGrowth ?? 8.4)
    totals.value.lowStockDelta = Number(data.lowStockDelta ?? 5)

    recentSales.value = (data.recentSales || []).map(item => ({
      ...item,
      quantity: Number(item.quantity ?? item.quantity_sold ?? 0),
      revenue: Number(item.revenue ?? 0)
    }))

    recentActivity.value = data.recentActivity || []

    stockByCategory.value = (data.stockByCategory || []).map(item => ({
      category: item.category || 'Unknown',
      total_stock: Number(item.total_stock ?? 0)
    }))
  } catch (error) {
    console.error('Failed to load dashboard data:', error)
  }
}

const goToSales = () => router.push('/admin/sales')
const goToActivity = () => router.push('/logs')
const goToPurchaseOrders = () => router.push('/admin/purchase-orders')

onMounted(fetchDashboardData)
</script>

<style scoped>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{--bg:#f0f2f7;--surface:#ffffff;--surface2:#f7f8fc;--border:#e4e7ef;--text:#1a1d2e;--muted:#8b90a7;--accent:#0ea870;--red:#e84646;--amber:#e8900a;--blue:#2c72e8;--purple:#7c3aed;}
body{font-family:'Outfit',sans-serif;background:var(--bg);color:var(--text);min-height:100vh;}
.page{display:flex;min-height:100vh;}
.main{flex:1;padding:28px 32px;}
.hero-banner{display:flex;justify-content:space-between;align-items:flex-end;gap:24px;padding:28px 32px;margin-bottom:24px;border-radius:24px;background:linear-gradient(135deg,#2563eb,#0ea5e9 45%,#22c55e);color:#fff;box-shadow:0 20px 60px rgba(13,71,161,0.14);}
.hero-copy h1{font-size:32px;font-weight:800;line-height:1.05;margin-bottom:10px;}
.hero-copy p{font-size:15px;color:rgba(255,255,255,0.85);max-width:620px;}
.hero-actions{display:flex;align-items:center;gap:16px;flex-wrap:wrap;}
.hero-chip{padding:10px 16px;background:rgba(255,255,255,0.15);border:1px solid rgba(255,255,255,0.2);border-radius:16px;font-size:13px;font-weight:700;}
.btn-primary{background:#fff;color:#0f172a;border:none;border-radius:14px;padding:14px 24px;font-size:13px;font-weight:700;cursor:pointer;box-shadow:0 16px 40px rgba(15,23,42,0.12);transition:transform .2s,box-shadow .2s;}
.btn-primary:hover{transform:translateY(-2px);box-shadow:0 22px 50px rgba(15,23,42,0.16);}
.metrics{display:grid;grid-template-columns:repeat(4,1fr);gap:18px;margin-bottom:24px;}
.card{background:var(--surface);border:1px solid var(--border);border-radius:20px;padding:24px;position:relative;overflow:hidden;transition:transform .2s,box-shadow .2s;box-shadow:0 8px 24px rgba(15,23,42,0.08);}
.card:hover{transform:translateY(-2px);box-shadow:0 18px 38px rgba(15,23,42,0.12);}
.card::after{content:'';position:absolute;top:-18px;right:-18px;width:88px;height:88px;border-radius:50%;opacity:0.08;}
.card.green::after{background:#0ea870;}
.card.red::after{background:#e84646;}
.card.amber::after{background:#e8900a;}
.card.blue::after{background:#2c72e8;}
.card-top{display:flex;align-items:center;justify-content:space-between;margin-bottom:18px;}
.card-icon{width:42px;height:42px;border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:20px;}
.card.green .card-icon{background:#e6fffa;}
.card.red .card-icon{background:#ffe8e8;}
.card.amber .card-icon{background:#fff7ed;}
.card.blue .card-icon{background:#dbeafe;}
.card-trend{font-size:11px;font-weight:700;padding:5px 11px;border-radius:999px;}
.trend-up{background:#dcfdf0;color:#0f766e;}
.trend-down{background:#fee2e2;color:#b91c1c;}
.card-value{font-size:32px;font-weight:800;letter-spacing:-0.03em;color:var(--text);margin-top:6px;}
.card-label{font-size:12px;color:var(--muted);margin-top:9px;font-weight:700;text-transform:uppercase;letter-spacing:0.15em;}
.card-sub{margin-top:18px;padding-top:16px;border-top:1px solid var(--border);font-size:12px;color:var(--muted);}
.bottom-grid{display:grid;grid-template-columns:1.5fr 1fr 1fr;gap:18px;}
.panel{background:var(--surface);border:1px solid var(--border);border-radius:22px;overflow:hidden;box-shadow:0 20px 50px rgba(15,23,42,0.07);transition:transform .2s,box-shadow .2s;}
.panel:hover{transform:translateY(-2px);box-shadow:0 26px 66px rgba(15,23,42,0.1);}
.panel.wide{grid-column:span 2;}
.panel.full{grid-column:span 3;}
.panel-head{padding:20px 24px;border-bottom:1px solid rgba(148,163,184,0.16);display:flex;align-items:center;justify-content:space-between;background:rgba(255,255,255,0.92);backdrop-filter:blur(10px);}
.panel-head h2{font-size:15px;font-weight:800;color:var(--text);margin:0;}
.see-all{font-size:12px;color:var(--blue);cursor:pointer;font-weight:700;padding:7px 14px;border-radius:999px;background:rgba(59,130,246,0.12);transition:background .2s,transform .2s;}
.see-all:hover{background:rgba(59,130,246,0.18);transform:translateY(-1px);}
.scrollable-table{max-height:360px;overflow-y:auto;}
table{width:100%;border-collapse:collapse;min-width:700px;}
th{font-size:12px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:0.1em;padding:16px 22px;text-align:left;background:rgba(248,250,252,0.96);border-bottom:1px solid rgba(148,163,184,0.16);}
td{padding:16px 22px;font-size:13px;color:var(--text);border-bottom:1px solid rgba(226,232,240,0.85);}
tr:last-child td{border-bottom:none;}
tr:hover td{background:#eff6ff;}
.status{display:inline-flex;align-items:center;gap:6px;padding:6px 12px;border-radius:999px;font-size:11px;font-weight:700;letter-spacing:0.01em;}
.status.in{background:#ecfdf5;color:#166534;}
.status.low{background:#ffedd5;color:#92400e;}
.status.out{background:#fef2f2;color:#991b1b;}
.activity-list{padding:12px 0;max-height:380px;overflow-y:auto;}
.act-item{padding:18px 22px;display:flex;align-items:flex-start;gap:14px;border-bottom:1px solid rgba(226,232,240,0.92);transition:background .15s;}
.act-item:hover{background:#f8fbff;}
.act-item:last-child{border-bottom:none;}
.act-dot{width:10px;height:10px;border-radius:50%;flex-shrink:0;margin-top:6px;}
.act-text{font-size:13px;line-height:1.75;flex:1;color:var(--text);}
.act-text span{color:#64748b;}
.act-time{font-size:11px;color:#94a3b8;font-family:'DM Mono',monospace;flex-shrink:0;margin-top:2px;}
.cat-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:20px;padding:24px;}
.cat-item{background:rgba(248,250,252,0.95);border:1px solid rgba(226,232,240,0.9);border-radius:18px;padding:20px;}
.cat-top{display:flex;justify-content:space-between;font-size:13px;margin-bottom:12px;}
.cat-top span:first-child{color:var(--text);font-weight:700;}
.cat-top span:last-child{color:#64748b;font-family:'DM Mono',monospace;font-size:12px;}
.bar-track{height:10px;background:#e2e8f0;border-radius:999px;overflow:hidden;}
.bar-fill{height:100%;border-radius:999px;}
.empty-state{padding:28px 0;text-align:center;color:#6b7280;}
@media (max-width: 1220px){.bottom-grid{grid-template-columns:1fr;}.panel.wide,.panel.full{grid-column:span 1;}}
@media (max-width: 860px){.hero-banner{flex-direction:column;align-items:flex-start;}.metrics{grid-template-columns:1fr;}.panel-head{flex-direction:column;align-items:flex-start;gap:10px;}.cat-grid{grid-template-columns:1fr;}.hero-actions{width:100%;justify-content:flex-start;}}
@keyframes fadeUp{from{opacity:0;transform:translateY(18px)}to{opacity:1;transform:translateY(0)}}
.metrics .card{animation:fadeUp .4s ease both;}
.metrics .card:nth-child(1){animation-delay:.05s}
.metrics .card:nth-child(2){animation-delay:.1s}
.metrics .card:nth-child(3){animation-delay:.15s}
.metrics .card:nth-child(4){animation-delay:.2s}
.bottom-grid > *{animation:fadeUp .4s ease both;}
.bottom-grid > *:nth-child(1){animation-delay:.25s}
.bottom-grid > *:nth-child(2){animation-delay:.3s}
.bottom-grid > *:nth-child(3){animation-delay:.35s}
.bottom-grid > *:nth-child(4){animation-delay:.4s}
</style>