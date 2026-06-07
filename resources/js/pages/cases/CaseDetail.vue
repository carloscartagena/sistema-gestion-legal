<script setup>
import { ref, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useCasesStore } from '../../store/cases'

const route = useRoute()
const router = useRouter()
const casesStore = useCasesStore()
const legalCase = ref(null)
const loading = ref(true)

onMounted(async () => {
  const id = route.params.id
  legalCase.value = await casesStore.fetchCase(id)
  loading.value = false
})

const statusColors = {
  open: 'bg-blue-100 text-blue-800 border-blue-200',
  in_progress: 'bg-yellow-100 text-yellow-800 border-yellow-200',
  pending: 'bg-orange-100 text-orange-800 border-orange-200',
  closed: 'bg-green-100 text-green-800 border-green-200',
  archived: 'bg-gray-100 text-gray-800 border-gray-200',
}

const priorityColors = {
  low: 'bg-gray-100 text-gray-700',
  medium: 'bg-blue-100 text-blue-700',
  high: 'bg-orange-100 text-orange-700',
  urgent: 'bg-red-100 text-red-700',
}

const hearingStatusColors = {
  scheduled: 'bg-blue-100 text-blue-800',
  completed: 'bg-green-100 text-green-800',
  postponed: 'bg-yellow-100 text-yellow-800',
  cancelled: 'bg-red-100 text-red-800',
}

const deleteCase = async () => {
  if (confirm('¿Está seguro que desea eliminar este caso?')) {
    const result = await casesStore.deleteCase(legalCase.value.id)
    if (result.success) {
      router.push('/cases')
    }
  }
}
</script>

<template>
  <div>
    <div v-if="loading" class="flex items-center justify-center h-64">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-600"></div>
    </div>

    <div v-else-if="legalCase">
      <!-- Header -->
      <div class="flex items-center justify-between mb-6">
        <div>
          <button @click="router.push('/cases')" class="text-sm text-gray-500 hover:text-gray-700 mb-2 flex items-center">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Volver a casos
          </button>
          <h2 class="text-2xl font-bold text-gray-800">{{ legalCase.title }}</h2>
          <p class="text-gray-500 font-mono text-sm">{{ legalCase.case_number }}</p>
        </div>
        <div class="flex space-x-3">
          <router-link
            :to="`/cases/${legalCase.id}/edit`"
            class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors"
          >
            Editar
          </router-link>
          <button
            @click="deleteCase"
            class="inline-flex items-center px-4 py-2 bg-red-50 text-red-700 rounded-lg hover:bg-red-100 transition-colors"
          >
            Eliminar
          </button>
        </div>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Info -->
        <div class="lg:col-span-2 space-y-6">
          <!-- Case Details Card -->
          <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Información del Caso</h3>
            <div class="grid grid-cols-2 gap-4">
              <div>
                <p class="text-sm text-gray-500">Tipo</p>
                <p class="text-sm font-medium text-gray-800 capitalize">{{ legalCase.case_type }}</p>
              </div>
              <div>
                <p class="text-sm text-gray-500">Estado</p>
                <span :class="[statusColors[legalCase.status], 'px-2 py-1 text-xs font-medium rounded-full border']">
                  {{ legalCase.status }}
                </span>
              </div>
              <div>
                <p class="text-sm text-gray-500">Prioridad</p>
                <span :class="[priorityColors[legalCase.priority], 'px-2 py-1 text-xs font-medium rounded-full']">
                  {{ legalCase.priority }}
                </span>
              </div>
              <div>
                <p class="text-sm text-gray-500">Fecha de Presentación</p>
                <p class="text-sm font-medium text-gray-800">{{ legalCase.filing_date || 'N/A' }}</p>
              </div>
              <div>
                <p class="text-sm text-gray-500">Juzgado</p>
                <p class="text-sm font-medium text-gray-800">{{ legalCase.court || 'N/A' }}</p>
              </div>
              <div>
                <p class="text-sm text-gray-500">Juez</p>
                <p class="text-sm font-medium text-gray-800">{{ legalCase.judge || 'N/A' }}</p>
              </div>
            </div>
            <div class="mt-4" v-if="legalCase.description">
              <p class="text-sm text-gray-500 mb-1">Descripción</p>
              <p class="text-sm text-gray-700">{{ legalCase.description }}</p>
            </div>
          </div>

          <!-- Hearings List -->
          <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Audiencias</h3>
            <div v-if="legalCase.hearings && legalCase.hearings.length > 0" class="space-y-3">
              <div
                v-for="hearing in legalCase.hearings"
                :key="hearing.id"
                class="p-4 bg-gray-50 rounded-lg border border-gray-100"
              >
                <div class="flex items-center justify-between">
                  <div>
                    <p class="text-sm font-medium text-gray-800">{{ hearing.title }}</p>
                    <p class="text-xs text-gray-500 mt-1">
                      {{ hearing.hearing_date }} - {{ hearing.hearing_time }} | {{ hearing.location }}
                    </p>
                  </div>
                  <span :class="[hearingStatusColors[hearing.status], 'px-2 py-1 text-xs font-medium rounded-full']">
                    {{ hearing.status }}
                  </span>
                </div>
              </div>
            </div>
            <p v-else class="text-sm text-gray-500 text-center py-4">No hay audiencias registradas</p>
          </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
          <!-- Client Card -->
          <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Cliente</h3>
            <div v-if="legalCase.client" class="flex items-center">
              <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700 font-bold text-sm">
                {{ legalCase.client.first_name?.charAt(0) }}{{ legalCase.client.last_name?.charAt(0) }}
              </div>
              <div class="ml-3">
                <p class="text-sm font-medium text-gray-800">
                  {{ legalCase.client.first_name }} {{ legalCase.client.last_name }}
                </p>
                <p class="text-xs text-gray-500">{{ legalCase.client.email }}</p>
              </div>
            </div>
          </div>

          <!-- Lawyer Card -->
          <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Abogado Asignado</h3>
            <div v-if="legalCase.lawyer" class="flex items-center">
              <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center text-green-700 font-bold text-sm">
                {{ legalCase.lawyer.name?.charAt(0) }}
              </div>
              <div class="ml-3">
                <p class="text-sm font-medium text-gray-800">{{ legalCase.lawyer.name }}</p>
                <p class="text-xs text-gray-500">{{ legalCase.lawyer.email }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div v-else class="text-center py-12">
      <p class="text-gray-500">No se pudo cargar el caso</p>
    </div>
  </div>
</template>
