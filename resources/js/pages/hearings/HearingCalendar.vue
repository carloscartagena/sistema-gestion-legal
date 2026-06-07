<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import axios from 'axios'

const router = useRouter()
const hearings = ref([])
const loading = ref(true)
const currentDate = ref(new Date())

onMounted(async () => {
  try {
    const response = await axios.get('/api/hearings', { params: { per_page: 100 } })
    hearings.value = response.data.data.data || []
  } catch (error) {
    console.error('Error loading hearings:', error)
  } finally {
    loading.value = false
  }
})

const currentMonth = computed(() => currentDate.value.getMonth())
const currentYear = computed(() => currentDate.value.getFullYear())

const monthName = computed(() => {
  return currentDate.value.toLocaleDateString('es', { month: 'long', year: 'numeric' })
})

const daysInMonth = computed(() => {
  return new Date(currentYear.value, currentMonth.value + 1, 0).getDate()
})

const firstDayOfMonth = computed(() => {
  const day = new Date(currentYear.value, currentMonth.value, 1).getDay()
  return day === 0 ? 6 : day - 1 // Monday start
})

const calendarDays = computed(() => {
  const days = []
  // Empty days before month starts
  for (let i = 0; i < firstDayOfMonth.value; i++) {
    days.push({ day: null, hearings: [] })
  }
  // Days of month
  for (let day = 1; day <= daysInMonth.value; day++) {
    const dateStr = `${currentYear.value}-${String(currentMonth.value + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`
    const dayHearings = hearings.value.filter(h => h.hearing_date === dateStr)
    days.push({ day, date: dateStr, hearings: dayHearings })
  }
  return days
})

const isToday = (day) => {
  const today = new Date()
  return day === today.getDate() && currentMonth.value === today.getMonth() && currentYear.value === today.getFullYear()
}

const prevMonth = () => {
  currentDate.value = new Date(currentYear.value, currentMonth.value - 1, 1)
}

const nextMonth = () => {
  currentDate.value = new Date(currentYear.value, currentMonth.value + 1, 1)
}

const statusColors = {
  scheduled: 'bg-blue-500',
  completed: 'bg-green-500',
  postponed: 'bg-yellow-500',
  cancelled: 'bg-red-500',
}

const weekDays = ['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom']
</script>

<template>
  <div>
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
      <div>
        <h2 class="text-2xl font-bold text-gray-800">Calendario de Audiencias</h2>
      </div>
      <router-link
        to="/hearings"
        class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition-colors"
      >
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
        </svg>
        Vista Lista
      </router-link>
    </div>

    <!-- Loading -->
    <div v-if="loading" class="flex items-center justify-center h-48">
      <div class="animate-spin rounded-full h-10 w-10 border-b-2 border-indigo-600"></div>
    </div>

    <!-- Calendar -->
    <div v-else class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
      <!-- Month Navigation -->
      <div class="flex items-center justify-between p-4 border-b border-gray-200">
        <button @click="prevMonth" class="p-2 hover:bg-gray-100 rounded-lg transition-colors">
          <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
          </svg>
        </button>
        <h3 class="text-lg font-semibold text-gray-800 capitalize">{{ monthName }}</h3>
        <button @click="nextMonth" class="p-2 hover:bg-gray-100 rounded-lg transition-colors">
          <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
          </svg>
        </button>
      </div>

      <!-- Week Days Header -->
      <div class="grid grid-cols-7 border-b border-gray-200">
        <div
          v-for="day in weekDays"
          :key="day"
          class="py-3 text-center text-xs font-medium text-gray-500 uppercase"
        >
          {{ day }}
        </div>
      </div>

      <!-- Calendar Grid -->
      <div class="grid grid-cols-7">
        <div
          v-for="(cell, index) in calendarDays"
          :key="index"
          :class="[
            'min-h-[100px] p-2 border-b border-r border-gray-100',
            cell.day ? 'bg-white' : 'bg-gray-50',
            isToday(cell.day) ? 'bg-indigo-50' : ''
          ]"
        >
          <div v-if="cell.day" class="h-full">
            <span
              :class="[
                'inline-flex items-center justify-center w-7 h-7 rounded-full text-sm',
                isToday(cell.day) ? 'bg-indigo-600 text-white font-bold' : 'text-gray-700'
              ]"
            >
              {{ cell.day }}
            </span>
            <!-- Hearings dots -->
            <div class="mt-1 space-y-1">
              <div
                v-for="hearing in cell.hearings.slice(0, 3)"
                :key="hearing.id"
                class="flex items-center"
              >
                <span :class="[statusColors[hearing.status], 'w-2 h-2 rounded-full mr-1 flex-shrink-0']"></span>
                <span class="text-xs text-gray-600 truncate">{{ hearing.hearing_time }} {{ hearing.title }}</span>
              </div>
              <span v-if="cell.hearings.length > 3" class="text-xs text-indigo-600 font-medium">
                +{{ cell.hearings.length - 3 }} más
              </span>
            </div>
          </div>
        </div>
      </div>

      <!-- Legend -->
      <div class="p-4 border-t border-gray-200 flex items-center space-x-6">
        <div class="flex items-center">
          <span class="w-3 h-3 rounded-full bg-blue-500 mr-2"></span>
          <span class="text-xs text-gray-600">Programada</span>
        </div>
        <div class="flex items-center">
          <span class="w-3 h-3 rounded-full bg-green-500 mr-2"></span>
          <span class="text-xs text-gray-600">Completada</span>
        </div>
        <div class="flex items-center">
          <span class="w-3 h-3 rounded-full bg-yellow-500 mr-2"></span>
          <span class="text-xs text-gray-600">Pospuesta</span>
        </div>
        <div class="flex items-center">
          <span class="w-3 h-3 rounded-full bg-red-500 mr-2"></span>
          <span class="text-xs text-gray-600">Cancelada</span>
        </div>
      </div>
    </div>
  </div>
</template>
