import { createApp } from 'vue'
import { createRouter, createWebHistory } from 'vue-router'
import { createPinia } from 'pinia'
import App from '@/App.vue'
import routes from '@/router/routes'
import axios from 'axios'
import { useAuthStore } from '@/stores/authStore'
import { setupAxiosInterceptor, setAxiosInterceptorDependencies } from '@/composables/useAxiosInterceptor'

import { library } from '@fortawesome/fontawesome-svg-core'
import { faDownload, faSync, faChartLine } from '@fortawesome/free-solid-svg-icons'
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'

library.add(faDownload, faSync, faChartLine)

// Enable sending cookies with requests (for session-based auth)
axios.defaults.withCredentials = true

// Set default content type to JSON
axios.defaults.headers.common['Content-Type'] = 'application/json'
axios.defaults.headers.post['Content-Type'] = 'application/json'

// Initialize CSRF protection
const initializeCsrfToken = async () => {
    try {
        // Get meta CSRF token
        let token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
        
        // If no token in meta, fetch from server
        if (!token) {
            const response = await axios.get('/csrf-token')
            token = response.data.csrf_token
        }
        
        if (token) {
            axios.defaults.headers.common['X-CSRF-TOKEN'] = token
            console.log('CSRF token initialized')
        }
    } catch (error) {
        console.error('Failed to initialize CSRF token:', error)
    }
}

// Make axios global
window.axios = axios

// Create router
const router = createRouter({
    history: createWebHistory(),
    routes,
})

// Create pinia store
const pinia = createPinia()

// Create and mount app
const app = createApp(App)
app.use(pinia)
app.use(router)
app.component('font-awesome-icon', FontAwesomeIcon)

// Setup axios interceptor with dependencies
const authStore = useAuthStore()
setAxiosInterceptorDependencies(authStore, router)
setupAxiosInterceptor()

// Refresh CSRF token on failed requests
axios.interceptors.response.use(
    response => response,
    async error => {
        if (error.response?.status === 419) {
            // CSRF token expired, refresh it
            try {
                const response = await axios.get('/csrf-token')
                const token = response.data.csrf_token
                axios.defaults.headers.common['X-CSRF-TOKEN'] = token
                // Retry the original request
                error.config.headers['X-CSRF-TOKEN'] = token
                return axios.request(error.config)
            } catch (refreshError) {
                console.error('Failed to refresh CSRF token:', refreshError)
            }
        }
        return Promise.reject(error)
    }
)

// Check authentication status on app startup
const initializeAuth = async () => {
    try {
        // If user is already in localStorage, trust it (session will be validated)
        if (authStore.user) {
            authStore.setAuthChecked(true)
            return
        }
        
        // Otherwise, fetch from server
        const response = await axios.get('/api/user')
        authStore.setUser(response.data)
        authStore.setAuthChecked(true)
    } catch (error) {
        // User not authenticated - this is expected for non-logged-in users
        authStore.setAuthChecked(true)
        console.log('No authenticated user on startup')
    }
}

// Add router guard to check authentication
router.beforeEach(async (to, from, next) => {
    const requiresAuth = to.matched.some(record => record.meta.requiresAuth)
    const requiresRole = to.meta.requiresRole

    // If auth not checked yet, wait for it
    if (!authStore.authChecked && to.path !== '/login' && to.path !== '/register') {
        await new Promise(resolve => {
            const checkInterval = setInterval(() => {
                if (authStore.authChecked) {
                    clearInterval(checkInterval)
                    resolve()
                }
            }, 50)
            // Timeout after 2 seconds
            setTimeout(() => {
                clearInterval(checkInterval)
                resolve()
            }, 2000)
        })
    }

    // If route requires auth but user isn't authenticated
    if (requiresAuth && !authStore.isAuthenticated) {
        // Try to verify session exists on server
        try {
            const response = await axios.get('/api/user')
            authStore.setUser(response.data)
        } catch (error) {
            // Session invalid, redirect to login
            next('/login')
            return
        }
    }

    // Check role requirement
    if (requiresRole && authStore.user?.role !== requiresRole) {
        // User doesn't have required role
        next('/')
        return
    }

    next()
})

// Initialize auth and mount app - but fetch CSRF first
const startApp = async () => {
    // First, ensure CSRF token is initialized
    await initializeCsrfToken()
    
    // Then check auth status
    await initializeAuth()
    
    // Finally mount the app
    app.mount('#app')
}

startApp()
