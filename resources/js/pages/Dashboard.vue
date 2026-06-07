<script setup>
import { ref, onMounted } from 'vue'
import { useCasesStore } from '../store/cases'

const casesStore = useCasesStore()
const stats = ref(null)
const loading = ref(true)

onMounted(async () => {
  stats.value = await casesStore.fetchStatistics()
  loading.value = false
})

const statusColors = {
  open: 'bg-blue-100 text-blue-800',
  in_progress: 'bg-yellow-100 text-yellow-800',
  pending: 'bg-orange-100 text-orange-800',
  closed: 'bg-green-100 text-green-800',
  archived: 'bg-gray-100 text-gray-800',
}

const priorityColors = {
  low: 'bg-gray-100 text-gray-700',
  medium: 'bg-blue-100 text-blue-700',
  high: 'bg-orange-100 text-orange-700',
  urgent: 'bg-red-100 text-red-700',
}

const typeLabels = {
  civil: 'Civil',
  penal: 'Penal',
  laboral: 'Laboral',
  familiar: 'Familiar',
  comercial: 'Comercial',
  administrativo: 'Administrativo',
  constitucional: 'Constitucional',
}
</script>

<template>
  <div>
    <div v-if="loading" class="flex items-center justify-center h-64">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-600"></div>
    </div>

    <div v-else>
      <!-- Stats Cards -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
          <div class="flex items-center">
            <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center">
              <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
              </svg>
            </div>
            <div class="ml-4">
              <p class="text-sm font-medium text-gray-500">Total Casos</p>
              <p class="text-2xl font-bold text-gray-900">{{ stats?.total_cases || 0 }}</p>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
          <div class="flex items-center">
            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
              <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <div class="ml-4">
              <p class="text-sm font-medium text-gray-500">Casos Activos</p>
              <p class="text-2xl font-bold text-gray-900">{{ stats?.active_cases || 0 }}</p>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
          <div class="flex items-center">
            <div class="w-12 h-12 bg-amber-100 rounded-lg flex items-center justify-center">
              <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <div class="ml-4">
              <p class="text-sm font-medium text-gray-500">Casos Cerrados</p>
              <p class="text-2xl font-bold text-gray-900">{{ stats?.closed_cases || 0 }}</p>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
          <div class="flex items-center">
            <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
              <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
              </svg>
            </div>
            <div class="ml-4">
              <p class="text-sm font-medium text-gray-500">Audiencias Próximas</p>
              <p class="text-2xl font-bold text-gray-900">{{ stats?.by_status?.pending || 0 }}</p>
            </div>
          </div>
        </div>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Recent Cases -->
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100">
          <div class="p-6 border-b border-gray-100">
            <h3 class="text-lg font-semibold text-gray-800">Casos Recientes</h3>
          </div>
          <div class="p-6">
            <div class="space-y-4">
              <div
                v-for="legalCase in stats?.recent_cases"
                :key="legalCase.id"
                class="flex items-center justify-between p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors"
              >
                <div class="flex-1">
                  <div class="flex items-center space-x-3">
                    <span class="text-sm font-mono text-gray-500">{{ legalCase.case_number }}</span>
                    <span :class="[statusColors[legalCase.status], 'px-2 py-0.5 text-xs font-medium rounded-full']">
                      {{ legalCase.status }}
                    </span>
                    <span :class="[priorityColors[legalCase.priority], 'px-2 py-0.5 text-xs font-medium rounded-full']">
                      {{ legalCase.priority }}
                    </span>
                  </div>
                  <p class="mt-1 text-sm font-medium text-gray-800">{{ legalCase.title }}</p>
                  <p class="text-xs text-gray-500">{{ legalCase.client?.first_name }} {{ legalCase.client?.last_name }}</p>
                </div>
                <router-link
                  :to="`/cases/${legalCase.id}`"
                  class="text-indigo-600 hover:text-indigo-800 text-sm font-medium"
                >
                  Ver
                </router-link>
              </div>
              <p v-if="!stats?.recent_cases?.length" class="text-center text-gray-500 py-4">
                No hay casos recientes
              </p>
            </div>
          </div>
        </div>

        <!-- Cases by Type -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100">
          <div class="p-6 border-b border-gray-100">
            <h3 class="text-lg font-semibold text-gray-800">Casos por Tipo</h3>
          </div>
          <div class="p-6">
            <div class="space-y-3">
              <div
                v-for="(count, type) in stats?.by_type"
                :key="type"
                class="flex items-center justify-between"
              >
                <span class="text-sm text-gray-600">{{ typeLabels[type] || type }}</span>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                  {{ count }}
                </span>
              </div>
              <p v-if="!stats?.by_type || Object.keys(stats.by_type).length === 0" class="text-center text-gray-500 py-4">
                Sin datos disponibles
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
