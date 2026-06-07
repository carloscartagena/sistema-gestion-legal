import { defineStore } from 'pinia'
import axios from 'axios'

const API_URL = '/api'

export const useCasesStore = defineStore('cases', {
  state: () => ({
    cases: [],
    currentCase: null,
    statistics: null,
    pagination: {
      currentPage: 1,
      lastPage: 1,
      perPage: 15,
      total: 0,
    },
    filters: {
      search: '',
      status: '',
      case_type: '',
      priority: '',
      lawyer_id: '',
    },
    loading: false,
    error: null,
  }),

  getters: {
    activeCases: (state) => state.cases.filter(c => !['closed', 'archived'].includes(c.status)),
    totalCases: (state) => state.pagination.total,
    hasFilters: (state) => {
      return Object.values(state.filters).some(v => v !== '')
    },
  },

  actions: {
    async fetchCases(page = 1) {
      this.loading = true
      this.error = null
      try {
        const params = {
          page,
          per_page: this.pagination.perPage,
          ...Object.fromEntries(
            Object.entries(this.filters).filter(([_, v]) => v !== '')
          ),
        }

        const response = await axios.get(`${API_URL}/cases`, { params })
        const data = response.data.data

        this.cases = data.data
        this.pagination = {
          currentPage: data.current_page,
          lastPage: data.last_page,
          perPage: data.per_page,
          total: data.total,
        }
      } catch (error) {
        this.error = error.response?.data?.message || 'Error al cargar los casos'
      } finally {
        this.loading = false
      }
    },

    async fetchCase(id) {
      this.loading = true
      this.error = null
      try {
        const response = await axios.get(`${API_URL}/cases/${id}`)
        this.currentCase = response.data.data
        return this.currentCase
      } catch (error) {
        this.error = error.response?.data?.message || 'Error al cargar el caso'
        return null
      } finally {
        this.loading = false
      }
    },

    async createCase(caseData) {
      this.loading = true
      this.error = null
      try {
        const response = await axios.post(`${API_URL}/cases`, caseData)
        return { success: true, data: response.data.data }
      } catch (error) {
        this.error = error.response?.data?.message || 'Error al crear el caso'
        return { success: false, errors: error.response?.data?.errors }
      } finally {
        this.loading = false
      }
    },

    async updateCase(id, caseData) {
      this.loading = true
      this.error = null
      try {
        const response = await axios.put(`${API_URL}/cases/${id}`, caseData)
        return { success: true, data: response.data.data }
      } catch (error) {
        this.error = error.response?.data?.message || 'Error al actualizar el caso'
        return { success: false, errors: error.response?.data?.errors }
      } finally {
        this.loading = false
      }
    },

    async deleteCase(id) {
      this.loading = true
      try {
        await axios.delete(`${API_URL}/cases/${id}`)
        this.cases = this.cases.filter(c => c.id !== id)
        return { success: true }
      } catch (error) {
        return { success: false, error: error.response?.data?.message }
      } finally {
        this.loading = false
      }
    },

    async fetchStatistics() {
      try {
        const response = await axios.get(`${API_URL}/dashboard/statistics`)
        this.statistics = response.data.data
        return this.statistics
      } catch (error) {
        this.error = error.response?.data?.message || 'Error al cargar estadísticas'
        return null
      }
    },

    setFilter(key, value) {
      this.filters[key] = value
    },

    clearFilters() {
      this.filters = {
        search: '',
        status: '',
        case_type: '',
        priority: '',
        lawyer_id: '',
      }
    },
  },
})
