import axios from 'axios'

let authStore = null
let router = null

export function setAxiosInterceptorDependencies(auth, rt) {
    authStore = auth
    router = rt
}

export function setupAxiosInterceptor() {
    // Response interceptor to handle 401 errors
    axios.interceptors.response.use(
        response => response,
        error => {
            if (error.response?.status === 401 && authStore && router) {
                // Clear auth state
                authStore.logout()
                // Redirect to login
                router.push('/login')
            }
            return Promise.reject(error)
        }
    )
}
