<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import axios from 'axios'

const router = useRouter()
const clients = ref([])
const loading = ref(true)
const searchQuery = ref('')
const pagination = ref({ currentPage: 1, lastPage: 1, total: 0 })

const fetchClients = async (page = 1) => {
  loading.value = true
  try {
    const params = { page, per_page: 12 }
    if (searchQuery.value) params.search = searchQuery.value

    const response = await axios.get('/api/clients', { params })
    clients.value = response.data.data.data || []
    pagination.value = {
      currentPage: response.data.data.current_page,
      lastPage: response.data.data.last_page,
      total: response.data.data.total,
    }
  } catch (error) {
    console.error('Error loading clients:', error)
  } finally {
    loading.value = false
  }
}

onMounted(() => {
  fetchClients()
})

const handleSearch = () => {
  fetchClients(1)
}

const getInitials = (client) => {
  if (client.client_type === 'juridica' && client.company_name) {
    const words = client.company_name.split(' ')
    return words.slice(0, 2).map(w => w.charAt(0).toUpperCase()).join('')
  }
  return `${client.first_name?.charAt(0) || ''}${client.last_name?.charAt(0) || ''}`.toUpperCase()
}

const getDisplayName = (client) => {
  if (client.client_type === 'juridica' && client.company_name) {
    return client.company_name
  }
  return `${client.first_name} ${client.last_name}`
}

const avatarColors = [
  'bg-indigo-100 text-indigo-700',
  'bg-green-100 text-green-700',
  'bg-purple-100 text-purple-700',
  'bg-amber-100 text-amber-700',
  'bg-rose-100 text-rose-700',
  'bg-cyan-100 text-cyan-700',
]

const getAvatarColor = (index) => {
  return avatarColors[index % avatarColors.length]
}
</script>

<template>
  <div>
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
      <div>
        <h2 class="text-2xl font-bold text-gray-800">Clientes</h2>
        <p class="text-gray-500 text-sm mt-1">{{ pagination.total }} clientes registrados</p>
      </div>
      <router-link
        to="/clients/new"
        class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white font-medium rounded-lg hover:bg-indigo-700 transition-colors shadow-sm"
      >
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        Nuevo Cliente
      </router-link>
    </div>

    <!-- Search -->
    <div class="mb-6">
      <div class="relative max-w-md">
        <input
          v-model="searchQuery"
          @input="handleSearch"
          type="text"
          placeholder="Buscar clientes..."
          class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
        />
        <svg class="absolute left-3 top-2.5 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
        </svg>
      </div>
    </div>

    <!-- Loading -->
    <div v-if="loading" class="flex items-center justify-center h-48">
      <div class="animate-spin rounded-full h-10 w-10 border-b-2 border-indigo-600"></div>
    </div>

    <!-- Client Grid -->
    <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
      <div
        v-for="(client, index) in clients"
        :key="client.id"
        @click="router.push(`/clients/${client.id}`)"
        class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:shadow-md hover:border-indigo-200 transition-all cursor-pointer"
      >
        <div class="flex items-center">
          <div :class="[getAvatarColor(index), 'w-12 h-12 rounded-full flex items-center justify-center font-bold text-sm']">
            {{ getInitials(client) }}
          </div>
          <div class="ml-4 flex-1 min-w-0">
            <p class="text-sm font-semibold text-gray-800 truncate">{{ getDisplayName(client) }}</p>
            <p class="text-xs text-gray-500 truncate">{{ client.email || 'Sin correo' }}</p>
            <div class="flex items-center mt-1 space-x-2">
              <span class="inline-flex items-center px-2 py-0.5 text-xs font-medium rounded-md bg-gray-100 text-gray-600 capitalize">
                {{ client.client_type }}
              </span>
              <span class="text-xs text-gray-400">{{ client.document_type }}: {{ client.document_number }}</span>
            </div>
          </div>
        </div>
        <div class="mt-3 pt-3 border-t border-gray-50 flex items-center justify-between">
          <span class="text-xs text-gray-500">{{ client.city || 'Sin ciudad' }}</span>
          <span :class="[client.is_active ? 'text-green-600' : 'text-red-600', 'text-xs font-medium']">
            {{ client.is_active ? 'Activo' : 'Inactivo' }}
          </span>
        </div>
      </div>
    </div>

    <div v-if="!loading && clients.length === 0" class="text-center py-12">
      <svg class="w-12 h-12 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
      </svg>
      <p class="text-gray-500">No se encontraron clientes</p>
    </div>

    <!-- Pagination -->
    <div v-if="pagination.lastPage > 1" class="mt-6 flex justify-center space-x-2">
      <button
        v-for="page in pagination.lastPage"
        :key="page"
        @click="fetchClients(page)"
        :class="[
          page === pagination.currentPage ? 'bg-indigo-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-100',
          'px-3 py-1 border border-gray-300 rounded-md text-sm'
        ]"
      >
        {{ page }}
      </button>
    </div>
  </div>
</template>
