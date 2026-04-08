<template>
  <div class="layout-container">
    <!-- Header -->
    <header v-if="showHeader">
      <div class="header-left">
        <img :src="logoSrc" alt="MG Logo" class="logo" />
        <h1>Inventory System</h1>
      </div>

      <div class="header-center">
        <ul class="nav-menu">
          <li v-for="link in navLinks" :key="link.path">
            <router-link
              :to="link.path"
              @click="closeMobileMenu"
              class="nav-link"
              active-class="nav-link-active"
              exact
            >
              {{ link.label }}
            </router-link>
          </li>
        </ul>
      </div>
      <div class="header-right">
        <button @click="toggleMobileMenu" class="mobile-menu-btn">
          <span v-if="!mobileMenuOpen">☰</span>
          <span v-else>✕</span>
        </button>
        <button @click="confirmLogout" class="btn-logout">Logout</button>
        <div v-if="user" class="user-info-right">
          <span class="user-name">{{ user.name }}</span>
          <span class="user-role">{{ user.role ? user.role.replace(/^./, c => c.toUpperCase()) : '' }}</span>
        </div>
      </div>
    </header>

    <nav v-if="showHeader" class="top-nav" :class="{ 'mobile-visible': mobileMenuOpen }" aria-label="Mobile navigation">
      <ul class="nav-menu">
        <li v-for="link in navLinks" :key="link.path">
          <router-link
            :to="link.path"
            @click="closeMobileMenu"
            class="nav-link"
            active-class="nav-link-active"
            exact
          >
            {{ link.label }}
          </router-link>
        </li>
      </ul>
    </nav>

    <div v-if="logoutConfirmOpen" class="confirm-modal-overlay" @click.self="cancelLogout">
      <div class="confirm-modal">
        <h3>Confirm Logout</h3>
        <p>Are you sure you want to logout?</p>
        <div class="confirm-buttons">
          <button class="btn-cancel" type="button" @click="cancelLogout">Cancel</button>
          <button class="btn-confirm" type="button" @click="performLogout">Logout</button>
        </div>
      </div>
    </div>

    <div class="main-layout">
      <!-- Main Content -->
      <main class="main-content">
        <div class="content-wrapper">
          <slot></slot>
        </div>
      </main>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { useAuthStore } from '@/stores/authStore'
import axios from 'axios'

const router = useRouter()
const route = useRoute()
const authStore = useAuthStore()
const mobileMenuOpen = ref(false)
const logoSrc = ref('/assets/img/logo.png')

const loadLogo = async () => {
  try {
    const response = await fetch('/assets/img/logo.png', { method: 'HEAD' })
    if (response.ok) {
      logoSrc.value = '/assets/img/logo.png'
    }
  } catch (error) {
    // fallback to default logo if custom logo is not available
  }
}

onMounted(loadLogo)

const showHeader = computed(() => {
  return route.path !== '/' && route.path !== '/welcome'
})

const user = computed(() => authStore.user)
const isAdmin = computed(() => authStore.isAdmin)

const navLinks = computed(() => {
  if (isAdmin.value) {
    return [
      { path: '/admin/dashboard', label: 'Dashboard' },
      { path: '/admin/products', label: 'Products' },
      { path: '/admin/purchase-orders', label: 'Purchase Orders' },
      { path: '/admin/sales', label: 'Sales' },
      { path: '/categories', label: 'Categories' },
      { path: '/settings', label: 'Settings' },
    ]
  }

  return [
    { path: '/dashboard', label: 'Dashboard' },
    { path: '/user/products', label: 'My Products' },
    { path: '/sales', label: 'Sales' },
    { path: '/settings', label: 'Settings' },
  ]
})

const logoutConfirmOpen = ref(false)

const toggleMobileMenu = () => {
  mobileMenuOpen.value = !mobileMenuOpen.value
}

const closeMobileMenu = () => {
  mobileMenuOpen.value = false
}

const confirmLogout = () => {
  logoutConfirmOpen.value = true
}

const cancelLogout = () => {
  logoutConfirmOpen.value = false
}

const performLogout = async () => {
  logoutConfirmOpen.value = false

  try {
    await axios.post('/logout')
    authStore.logout()
    router.push('/login')
  } catch (error) {
    console.error('Logout failed:', error)
    authStore.logout()
    router.push('/login')
  }
}
</script>

<style scoped>
.layout-container {
  display: flex;
  flex-direction: column;
  min-height: 100vh;
}

header {
  background: linear-gradient(to right, red, orange, yellow, green, blue, indigo, violet);
  color: white;
  padding: 15px 20px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
  display: flex;
  justify-content: space-between;
  align-items: center;
  position: sticky;
  top: 0;
  z-index: 1000;
  flex-wrap: wrap;
}

.header-left {
  display: flex;
  align-items: center;
  gap: 15px;
  flex: 1;
  min-width: 0;
}

.logo {
  width: 40px;
  height: 40px;
  object-fit: contain;
}

header h1 {
  font-size: 1.25rem;
  font-weight: 700;
  margin: 0;
}

header .nav-menu {
  display: flex;
  gap: 10px;
  list-style: none;
  margin: 0;
  padding: 0;
  align-items: center;
}

header .nav-menu li {
}

header .nav-link {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  padding: 8px 14px;
  border-radius: 8px;
  font-weight: 600;
  color: #fff;
  text-decoration: none;
  background: rgba(255,255,255,0.15);
  border: 1px solid rgba(255,255,255,0.25);
  transition: background 0.2s, transform 0.2s;
}

header .nav-link:hover,
header .nav-link.router-link-active,
header .nav-link.nav-link-active {
  background: rgba(255,255,255,0.35);
  color: #fff;
  transform: translateY(-1px);
}

.header-right {
  display: flex;
  align-items: center;
  gap: 15px;
}

.user-name {
  font-weight: 600;
  font-size: 0.95rem;
}

.top-nav {
  display: none;
  background: rgba(255, 255, 255, 0.95);
  border-top: 1px solid rgba(255, 255, 255, 0.15);
  padding: 10px 20px;
}

.top-nav.mobile-visible {
  display: flex;
}

.top-nav .nav-menu {
  flex-direction: column;
  gap: 10px;
}

.user-info-right {
  text-align: right;
  display: flex;
  flex-direction: column;
  align-items: flex-end;
  line-height: 1.05;
  margin-left: 12px;
}

.user-role {
  font-size: 0.75rem;
  opacity: 0.85;
  text-transform: capitalize;
  letter-spacing: 0.5px;
  color: #ffffff;
}

.user-name {
  font-weight: 700;
  font-size: 0.88rem;
  color: #ffffff;
}
header button {
  background: rgba(255, 255, 255, 0.2);
  color: white;
  border: none;
  padding: 8px 15px;
  border-radius: 6px;
  font-weight: 500;
  cursor: pointer;
  transition: background 0.3s;
}

header button:hover {
  background: rgba(255, 255, 255, 0.3);
}

.mobile-menu-btn {
  display: none;
  font-size: 1.5rem;
  padding: 5px 10px;
}

@media (max-width: 768px) {
  .mobile-menu-btn {
    display: block;
  }

  .header-center {
    display: none;
  }

  header h1 {
    font-size: 1rem;
  }

  .top-nav {
    padding: 10px 15px;
  }
}

.main-layout {
  display: flex;
  flex-direction: column;
  flex: 1;
  min-height: calc(100vh - 60px);
}

.top-nav {
  display: none;
  background: white;
  border-bottom: 1px solid #e0e0e0;
  padding: 0 20px;
  justify-content: space-between;
  align-items: center;
  position: sticky;
  top: 60px;
  z-index: 999;
}

.top-nav .nav-menu {
  display: flex;
  gap: 8px;
  flex-wrap: wrap;
}

.top-nav .nav-link {
  padding: 10px 12px;
  font-weight: 500;
}

.top-nav.mobile-visible {
  display: flex;
}

.top-nav.mobile-visible .nav-menu {
  flex-direction: column;
  max-height: min(60vh, 400px);
  overflow-y: auto;
}

@media (max-width: 768px) {
  .top-nav {
    padding: 0 10px;
  }

  .top-nav .nav-menu {
    display: none;
  }

  .top-nav.mobile-visible .nav-menu {
    display: flex;
  }
}
.nav-menu {
  list-style: none;
  padding: 0;
  margin: 0;
}

.nav-menu li {
  margin: 0;
}

.nav-link {
  display: block;
  padding: 12px 20px;
  color: #333;
  text-decoration: none;
  font-weight: 500;
  border-left: 4px solid transparent;
  transition: all 0.3s;
}

.nav-link:hover,
.nav-link.router-link-active {
  background: #f0f0f0;
  border-left-color: #ff7f00;
  color: #ff7f00;
}

.nav-divider {
  padding: 15px 20px 10px;
  font-size: 0.75rem;
  font-weight: 700;
  color: #999;
  text-transform: uppercase;
  letter-spacing: 1px;
}

.main-content {
  position: relative;
  flex: 1;
  padding: 30px 40px;
  overflow-y: auto;
  background: linear-gradient(135deg, #f5f5f5 0%, #fafafa 100%);
  z-index: 1;
}

.main-content::before {
  content: '';
  position: fixed;
  inset: 0;
  background-image: url('/assets/img/logo.png');
  background-repeat: no-repeat;
  background-position: center -120px;
  background-size: 90%;
  background-attachment: fixed;
  opacity: 0.22;
  pointer-events: none;
  z-index: -1;
}

.content-wrapper {
  position: relative;
  z-index: 1;
  max-width: 1200px;
  margin: 0 auto;
  display: flex;
  flex-direction: column;
  gap: 20px;
}

.btn-logout {
  border: 1px solid white;
  background: transparent;
  color: white;
  font-weight: 600;
  padding: 10px 16px;
  border-radius: 8px;
  cursor: pointer;
}

.btn-logout:hover {
  background: rgba(255, 255, 255, 0.2);
}

.confirm-modal-overlay {
  position: fixed;
  inset: 0;
  background: rgba(0, 0, 0, 0.35);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 2000;
}

.confirm-modal {
  background: white;
  border-radius: 12px;
  padding: 24px;
  max-width: 360px;
  width: 90%;
  box-shadow: 0 12px 30px rgba(0, 0, 0, 0.3);
  text-align: center;
}

.confirm-modal h3 {
  margin: 0;
  margin-bottom: 12px;
  color: #333;
}

.confirm-modal p {
  margin-bottom: 18px;
  color: #555;
}

.confirm-buttons {
  display: flex;
  justify-content: flex-end;
  gap: 10px;
}

.btn-cancel,
.btn-confirm {
  padding: 8px 16px;
  border-radius: 8px;
  border: none;
  cursor: pointer;
  font-weight: 600;
}

.btn-cancel {
  background: #e2e8f0;
  color: #333;
}

.btn-confirm {
  background: #ef4444;
  color: white;
}

.btn-confirm:hover {
  background: #dc2626;
}

@media (max-width: 768px) {
  .main-content {
    padding: 20px;
  }

  header {
    padding: 10px 15px;
  }

  header h1 {
    font-size: 1.2rem;
  }

  .header-right {
    gap: 10px;
  }


  .btn-logout {
    display: none;
  }
}
</style>
