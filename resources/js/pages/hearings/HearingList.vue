<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import axios from 'axios'

const router = useRouter()
const hearings = ref([])
const loading = ref(true)
const selectedStatus = ref('')
const pagination = ref({ currentPage: 1, lastPage: 1, total: 0 })

const statusOptions = [
  { value: '', label: 'Todos' },
  { value: 'scheduled', label: 'Programadas' },
  { value: 'completed', label: 'Completadas' },
  { value: 'postponed', label: 'Pospuestas' },
  { value: 'cancelled', label: 'Canceladas' },
]

const statusColors = {
  scheduled: 'bg-blue-100 text-blue-800',
  completed: 'bg-green-100 text-green-800',
  postponed: 'bg-yellow-100 text-yellow-800',
  cancelled: 'bg-red-100 text-red-800',
}

const statusLabels = {
  scheduled: 'Programada',
  completed: 'Completada',
  postponed: 'Pospuesta',
  cancelled: 'Cancelada',
}

const fetchHearings = async (page = 1) => {
  loading.value = true
  try {
    const params = { page, per_page: 15 }
    if (selectedStatus.value) params.status = selectedStatus.value

    const response = await axios.get('/api/hearings', { params })
    hearings.value = response.data.data.data || []
    pagination.value = {
      currentPage: response.data.data.current_page,
      lastPage: response.data.data.last_page,
      total: response.data.data.total,
    }
  } catch (error) {
    console.error('Error loading hearings:', error)
  } finally {
    loading.value = false
  }
}

onMounted(() => {
  fetchHearings()
})

const formatDate = (date) => {
  if (!date) return ''
  const d = new Date(date)
  return d.toLocaleDateString('es-BO', { weekday: 'short', day: 'numeric', month: 'short', year: 'numeric' })
}

const isToday = (date) => {
  const today = new Date().toDateString()
  return new Date(date).toDateString() === today
}

const isPast = (date) => {
  return new Date(date) < new Date(new Date().toDateString())
}
</script>

<template>
  <div>
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
      <div>
        <h2 class="text-2xl font-bold text-gray-800">Audiencias</h2>
        <p class="text-gray-500 text-sm mt-1">{{ pagination.total }} audiencias registradas</p>
      </div>
      <div class="flex space-x-3">
        <router-link
          to="/hearings/calendar"
          class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition-colors"
        >
          <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
          </svg>
          Calendario
        </router-link>
      </div>
    </div>

    <!-- Filter -->
    <div class="mb-6">
      <select
        v-model="selectedStatus"
        @change="fetchHearings(1)"
        class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500"
      >
        <option v-for="opt in statusOptions" :key="opt.value" :value="opt.value">{{ opt.label }}</option>
      </select>
    </div>

    <!-- Loading -->
    <div v-if="loading" class="flex items-center justify-center h-48">
      <div class="animate-spin rounded-full h-10 w-10 border-b-2 border-indigo-600"></div>
    </div>

    <!-- Hearings Table -->
    <div v-else class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
      <table class="w-full">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Audiencia</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Caso</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ubicación</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
          <tr v-for="hearing in hearings" :key="hearing.id" class="hover:bg-gray-50 transition-colors">
            <td class="px-6 py-4">
              <div class="flex items-center">
                <div
                  :class="[
                    isToday(hearing.hearing_date) ? 'bg-indigo-600 text-white' : isPast(hearing.hearing_date) ? 'bg-gray-200 text-gray-600' : 'bg-blue-50 text-blue-700 border border-blue-200',
                    'w-14 h-14 rounded-lg flex flex-col items-center justify-center text-center'
                  ]"
                >
                  <span class="text-xs font-medium uppercase">{{ new Date(hearing.hearing_date).toLocaleDateString('es', { month: 'short' }) }}</span>
                  <span class="text-lg font-bold">{{ new Date(hearing.hearing_date).getDate() }}</span>
                </div>
                <div class="ml-3">
                  <p class="text-sm font-medium text-gray-800">{{ hearing.hearing_time }}</p>
                  <p v-if="isToday(hearing.hearing_date)" class="text-xs text-indigo-600 font-medium">HOY</p>
                </div>
              </div>
            </td>
            <td class="px-6 py-4">
              <p class="text-sm font-medium text-gray-800">{{ hearing.title }}</p>
              <p class="text-xs text-gray-500 mt-0.5">{{ hearing.description?.substring(0, 60) }}...</p>
            </td>
            <td class="px-6 py-4">
              <p class="text-sm text-gray-700">{{ hearing.legal_case?.title || 'N/A' }}</p>
              <p class="text-xs text-gray-500 font-mono">{{ hearing.legal_case?.case_number }}</p>
            </td>
            <td class="px-6 py-4">
              <p class="text-sm text-gray-700">{{ hearing.location }}</p>
              <p v-if="hearing.court_room" class="text-xs text-gray-500">{{ hearing.court_room }}</p>
            </td>
            <td class="px-6 py-4">
              <span :class="[statusColors[hearing.status], 'px-2 py-1 text-xs font-medium rounded-full']">
                {{ statusLabels[hearing.status] }}
              </span>
            </td>
          </tr>
          <tr v-if="hearings.length === 0">
            <td colspan="5" class="px-6 py-12 text-center text-gray-500">
              No se encontraron audiencias
            </td>
          </tr>
        </tbody>
      </table>

      <!-- Pagination -->
      <div v-if="pagination.lastPage > 1" class="px-6 py-4 border-t border-gray-200 flex justify-center space-x-2">
        <button
          v-for="page in pagination.lastPage"
          :key="page"
          @click="fetchHearings(page)"
          :class="[
            page === pagination.currentPage ? 'bg-indigo-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-100',
            'px-3 py-1 border border-gray-300 rounded-md text-sm'
          ]"
        >
          {{ page }}
        </button>
      </div>
    </div>
  </div>
</template>
