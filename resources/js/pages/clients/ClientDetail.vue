<script setup>
import { ref, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import axios from 'axios'

const route = useRoute()
const router = useRouter()
const client = ref(null)
const loading = ref(true)

onMounted(async () => {
  try {
    const response = await axios.get(`/api/clients/${route.params.id}`)
    client.value = response.data.data
  } catch (error) {
    console.error('Error loading client:', error)
  } finally {
    loading.value = false
  }
})

const getInitials = () => {
  if (!client.value) return ''
  if (client.value.client_type === 'juridica' && client.value.company_name) {
    return client.value.company_name.split(' ').slice(0, 2).map(w => w.charAt(0).toUpperCase()).join('')
  }
  return `${client.value.first_name?.charAt(0) || ''}${client.value.last_name?.charAt(0) || ''}`.toUpperCase()
}

const deleteClient = async () => {
  if (confirm('¿Está seguro que desea eliminar este cliente?')) {
    try {
      await axios.delete(`/api/clients/${client.value.id}`)
      router.push('/clients')
    } catch (error) {
      alert(error.response?.data?.message || 'Error al eliminar el cliente')
    }
  }
}
</script>

<template>
  <div>
    <div v-if="loading" class="flex items-center justify-center h-64">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-600"></div>
    </div>

    <div v-else-if="client" class="max-w-4xl mx-auto">
      <!-- Header -->
      <div class="flex items-center justify-between mb-6">
        <button @click="router.push('/clients')" class="text-sm text-gray-500 hover:text-gray-700 flex items-center">
          <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
          </svg>
          Volver a clientes
        </button>
        <div class="flex space-x-3">
          <router-link
            :to="`/clients/${client.id}/edit`"
            class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors"
          >
            Editar
          </router-link>
          <button
            @click="deleteClient"
            class="inline-flex items-center px-4 py-2 bg-red-50 text-red-700 rounded-lg hover:bg-red-100 transition-colors"
          >
            Eliminar
          </button>
        </div>
      </div>

      <!-- Client Card -->
      <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
        <div class="flex items-center mb-6">
          <div class="w-16 h-16 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700 font-bold text-xl">
            {{ getInitials() }}
          </div>
          <div class="ml-5">
            <h2 class="text-2xl font-bold text-gray-800">
              {{ client.client_type === 'juridica' && client.company_name ? client.company_name : `${client.first_name} ${client.last_name}` }}
            </h2>
            <div class="flex items-center space-x-3 mt-1">
              <span class="inline-flex items-center px-2 py-0.5 text-xs font-medium rounded-full bg-indigo-100 text-indigo-700 capitalize">
                {{ client.client_type }}
              </span>
              <span :class="[client.is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700', 'px-2 py-0.5 text-xs font-medium rounded-full']">
                {{ client.is_active ? 'Activo' : 'Inactivo' }}
              </span>
            </div>
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div class="space-y-4">
            <div>
              <p class="text-sm text-gray-500">Documento</p>
              <p class="text-sm font-medium text-gray-800">{{ client.document_type }}: {{ client.document_number }}</p>
            </div>
            <div>
              <p class="text-sm text-gray-500">Correo Electrónico</p>
              <p class="text-sm font-medium text-gray-800">{{ client.email || 'No registrado' }}</p>
            </div>
            <div>
              <p class="text-sm text-gray-500">Teléfono</p>
              <p class="text-sm font-medium text-gray-800">{{ client.phone || 'No registrado' }}</p>
            </div>
          </div>
          <div class="space-y-4">
            <div>
              <p class="text-sm text-gray-500">Dirección</p>
              <p class="text-sm font-medium text-gray-800">{{ client.address || 'No registrada' }}</p>
            </div>
            <div>
              <p class="text-sm text-gray-500">Ciudad</p>
              <p class="text-sm font-medium text-gray-800">{{ client.city || 'No registrada' }}</p>
            </div>
            <div v-if="client.notes">
              <p class="text-sm text-gray-500">Notas</p>
              <p class="text-sm text-gray-700">{{ client.notes }}</p>
            </div>
          </div>
        </div>

        <!-- Client Cases -->
        <div v-if="client.cases && client.cases.length > 0" class="mt-8 pt-6 border-t border-gray-200">
          <h3 class="text-lg font-semibold text-gray-800 mb-4">Casos Asociados</h3>
          <div class="space-y-3">
            <router-link
              v-for="legalCase in client.cases"
              :key="legalCase.id"
              :to="`/cases/${legalCase.id}`"
              class="block p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors"
            >
              <div class="flex items-center justify-between">
                <div>
                  <p class="text-sm font-medium text-gray-800">{{ legalCase.title }}</p>
                  <p class="text-xs text-gray-500 font-mono">{{ legalCase.case_number }}</p>
                </div>
                <span class="px-2 py-1 text-xs font-medium rounded-full bg-indigo-100 text-indigo-700 capitalize">
                  {{ legalCase.case_type }}
                </span>
              </div>
            </router-link>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
