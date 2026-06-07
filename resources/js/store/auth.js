import { defineStore } from 'pinia'
import axios from 'axios'

const API_URL = '/api'

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: JSON.parse(localStorage.getItem('user') || 'null'),
    token: localStorage.getItem('token') || null,
    loading: false,
    error: null,
  }),

  getters: {
    isAuthenticated: (state) => !!state.token,
    isAdmin: (state) => state.user?.role === 'admin',
    isLawyer: (state) => state.user?.role === 'lawyer',
    userInitials: (state) => {
      if (!state.user?.name) return 'U'
      const words = state.user.name.split(' ')
      return words.slice(0, 2).map(w => w.charAt(0).toUpperCase()).join('')
    },
  },

  actions: {
    setAuthHeader() {
      if (this.token) {
        axios.defaults.headers.common['Authorization'] = `Bearer ${this.token}`
      }
    },

    async login(email, password) {
      this.loading = true
      this.error = null
      try {
        const response = await axios.post(`${API_URL}/auth/login`, { email, password })
        const { user, token } = response.data.data

        this.user = user
        this.token = token

        localStorage.setItem('user', JSON.stringify(user))
        localStorage.setItem('token', token)

        this.setAuthHeader()
        return { success: true }
      } catch (error) {
        this.error = error.response?.data?.message || 'Error al iniciar sesión'
        return { success: false, error: this.error }
      } finally {
        this.loading = false
      }
    },

    async logout() {
      try {
        this.setAuthHeader()
        await axios.post(`${API_URL}/auth/logout`)
      } catch (error) {
        // Ignore logout errors
      } finally {
        this.user = null
        this.token = null
        localStorage.removeItem('user')
        localStorage.removeItem('token')
        delete axios.defaults.headers.common['Authorization']
      }
    },

    async fetchUser() {
      if (!this.token) return

      this.setAuthHeader()
      try {
        const response = await axios.get(`${API_URL}/auth/me`)
        this.user = response.data.data.user
        localStorage.setItem('user', JSON.stringify(this.user))
      } catch (error) {
        if (error.response?.status === 401) {
          await this.logout()
        }
      }
    },

    initialize() {
      if (this.token) {
        this.setAuthHeader()
      }
    },
  },
})
