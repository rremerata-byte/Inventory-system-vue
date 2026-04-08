import { defineStore } from 'pinia'
import { ref, computed } from 'vue'

export const useAuthStore = defineStore('auth', () => {
  // Restore user from localStorage if available
  const storedUser = localStorage.getItem('auth_user')
  const user = ref(storedUser ? JSON.parse(storedUser) : null)
  const loading = ref(false)
  const authChecked = ref(false)
  
  const isAuthenticated = computed(() => !!user.value)
  const isAdmin = computed(() => user.value?.role === 'admin')

  const setUser = (userData) => {
    user.value = userData
    if (userData) {
      localStorage.setItem('auth_user', JSON.stringify(userData))
    } else {
      localStorage.removeItem('auth_user')
    }
  }

  const logout = () => {
    user.value = null
    localStorage.removeItem('auth_user')
  }

  const setAuthChecked = (checked) => {
    authChecked.value = checked
  }

  return {
    user,
    loading,
    isAuthenticated,
    isAdmin,
    authChecked,
    setUser,
    logout,
    setAuthChecked
  }
})
