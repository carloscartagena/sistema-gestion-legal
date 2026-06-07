<script setup>
import { ref, onMounted, watch } from 'vue'
import { useRouter } from 'vue-router'
import { useCasesStore } from '../../store/cases'

const router = useRouter()
const casesStore = useCasesStore()
const searchQuery = ref('')
const selectedStatus = ref('')
const selectedType = ref('')
const selectedPriority = ref('')

const statusOptions = [
  { value: '', label: 'Todos los estados' },
  { value: 'open', label: 'Abierto' },
  { value: 'in_progress', label: 'En Progreso' },
  { value: 'pending', label: 'Pendiente' },
  { value: 'closed', label: 'Cerrado' },
  { value: 'archived', label: 'Archivado' },
]

const typeOptions = [
  { value: '', label: 'Todos los tipos' },
  { value: 'civil', label: 'Civil' },
  { value: 'penal', label: 'Penal' },
  { value: 'laboral', label: 'Laboral' },
  { value: 'familiar', label: 'Familiar' },
  { value: 'comercial', label: 'Comercial' },
  { value: 'administrativo', label: 'Administrativo' },
  { value: 'constitucional', label: 'Constitucional' },
]

const priorityOptions = [
  { value: '', label: 'Todas las prioridades' },
  { value: 'low', label: 'Baja' },
  { value: 'medium', label: 'Media' },
  { value: 'high', label: 'Alta' },
  { value: 'urgent', label: 'Urgente' },
]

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

onMounted(() => {
  casesStore.fetchCases()
})

const applyFilters = () => {
  casesStore.setFilter('search', searchQuery.value)
  casesStore.setFilter('status', selectedStatus.value)
  casesStore.setFilter('case_type', selectedType.value)
  casesStore.setFilter('priority', selectedPriority.value)
  casesStore.fetchCases(1)
}

const clearFilters = () => {
  searchQuery.value = ''
  selectedStatus.value = ''
  selectedType.value = ''
  selectedPriority.value = ''
  casesStore.clearFilters()
  casesStore.fetchCases(1)
}

const goToPage = (page) => {
  casesStore.fetchCases(page)
}

watch([searchQuery], () => {
  const timeout = setTimeout(() => {
    applyFilters()
  }, 500)
  return () => clearTimeout(timeout)
})
</script>

<template>
  <div>
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
      <div>
        <h2 class="text-2xl font-bold text-gray-800">Casos Legales</h2>
        <p class="text-gray-500 text-sm mt-1">{{ casesStore.pagination.total }} casos encontrados</p>
      </div>
      <router-link
        to="/cases/new"
        class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white font-medium rounded-lg hover:bg-indigo-700 transition-colors shadow-sm"
      >
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        Nuevo Caso
      </router-link>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6">
      <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <input
          v-model="searchQuery"
          type="text"
          placeholder="Buscar por título o número..."
          class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
        />
        <select v-model="selectedStatus" @change="applyFilters" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
          <option v-for="opt in statusOptions" :key="opt.value" :value="opt.value">{{ opt.label }}</option>
        </select>
        <select v-model="selectedType" @change="applyFilters" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
          <option v-for="opt in typeOptions" :key="opt.value" :value="opt.value">{{ opt.label }}</option>
        </select>
        <select v-model="selectedPriority" @change="applyFilters" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
          <option v-for="opt in priorityOptions" :key="opt.value" :value="opt.value">{{ opt.label }}</option>
        </select>
      </div>
      <div v-if="casesStore.hasFilters" class="mt-3 flex justify-end">
        <button @click="clearFilters" class="text-sm text-indigo-600 hover:text-indigo-800 font-medium">
          Limpiar filtros
        </button>
      </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
      <div v-if="casesStore.loading" class="flex items-center justify-center h-48">
        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-indigo-600"></div>
      </div>

      <table v-else class="w-full">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Caso</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cliente</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipo</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prioridad</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
          <tr v-for="legalCase in casesStore.cases" :key="legalCase.id" class="hover:bg-gray-50 transition-colors">
            <td class="px-6 py-4">
              <div>
                <p class="text-sm font-medium text-gray-900">{{ legalCase.title }}</p>
                <p class="text-xs text-gray-500 font-mono">{{ legalCase.case_number }}</p>
              </div>
            </td>
            <td class="px-6 py-4 text-sm text-gray-600">
              {{ legalCase.client?.first_name }} {{ legalCase.client?.last_name }}
            </td>
            <td class="px-6 py-4">
              <span class="px-2 py-1 text-xs font-medium bg-indigo-50 text-indigo-700 rounded-md capitalize">
                {{ legalCase.case_type }}
              </span>
            </td>
            <td class="px-6 py-4">
              <span :class="[statusColors[legalCase.status], 'px-2 py-1 text-xs font-medium rounded-full']">
                {{ legalCase.status }}
              </span>
            </td>
            <td class="px-6 py-4">
              <span :class="[priorityColors[legalCase.priority], 'px-2 py-1 text-xs font-medium rounded-full']">
                {{ legalCase.priority }}
              </span>
            </td>
            <td class="px-6 py-4">
              <router-link :to="`/cases/${legalCase.id}`" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                Ver detalle
              </router-link>
            </td>
          </tr>
          <tr v-if="casesStore.cases.length === 0">
            <td colspan="6" class="px-6 py-12 text-center text-gray-500">
              No se encontraron casos
            </td>
          </tr>
        </tbody>
      </table>

      <!-- Pagination -->
      <div v-if="casesStore.pagination.lastPage > 1" class="px-6 py-4 border-t border-gray-200 flex items-center justify-between">
        <p class="text-sm text-gray-600">
          Mostrando página {{ casesStore.pagination.currentPage }} de {{ casesStore.pagination.lastPage }}
        </p>
        <div class="flex space-x-2">
          <button
            v-for="page in casesStore.pagination.lastPage"
            :key="page"
            @click="goToPage(page)"
            :class="[
              page === casesStore.pagination.currentPage
                ? 'bg-indigo-600 text-white'
                : 'bg-white text-gray-700 hover:bg-gray-100',
              'px-3 py-1 border border-gray-300 rounded-md text-sm'
            ]"
          >
            {{ page }}
          </button>
        </div>
      </div>
    </div>
  </div>
</template>
