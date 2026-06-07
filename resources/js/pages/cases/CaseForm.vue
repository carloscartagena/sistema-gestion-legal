<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useCasesStore } from '../../store/cases'
import axios from 'axios'

const route = useRoute()
const router = useRouter()
const casesStore = useCasesStore()

const isEditing = computed(() => !!route.params.id)
const loading = ref(false)
const saving = ref(false)
const errors = ref({})
const clients = ref([])
const lawyers = ref([])

const form = ref({
  title: '',
  description: '',
  case_type: 'civil',
  status: 'open',
  priority: 'medium',
  client_id: '',
  lawyer_id: '',
  court: '',
  judge: '',
  filing_date: '',
  notes: '',
})

const caseTypes = [
  { value: 'civil', label: 'Civil' },
  { value: 'penal', label: 'Penal' },
  { value: 'laboral', label: 'Laboral' },
  { value: 'familiar', label: 'Familiar' },
  { value: 'comercial', label: 'Comercial' },
  { value: 'administrativo', label: 'Administrativo' },
  { value: 'constitucional', label: 'Constitucional' },
]

const statuses = [
  { value: 'open', label: 'Abierto' },
  { value: 'in_progress', label: 'En Progreso' },
  { value: 'pending', label: 'Pendiente' },
  { value: 'closed', label: 'Cerrado' },
  { value: 'archived', label: 'Archivado' },
]

const priorities = [
  { value: 'low', label: 'Baja' },
  { value: 'medium', label: 'Media' },
  { value: 'high', label: 'Alta' },
  { value: 'urgent', label: 'Urgente' },
]

onMounted(async () => {
  loading.value = true
  try {
    const [clientsRes, lawyersRes] = await Promise.all([
      axios.get('/api/clients', { params: { per_page: 100 } }),
      axios.get('/api/clients', { params: { per_page: 100 } }), // placeholder for users endpoint
    ])
    clients.value = clientsRes.data.data?.data || []
  } catch (error) {
    console.error('Error loading form data:', error)
  }

  if (isEditing.value) {
    const caseData = await casesStore.fetchCase(route.params.id)
    if (caseData) {
      form.value = {
        title: caseData.title || '',
        description: caseData.description || '',
        case_type: caseData.case_type || 'civil',
        status: caseData.status || 'open',
        priority: caseData.priority || 'medium',
        client_id: caseData.client_id || '',
        lawyer_id: caseData.lawyer_id || '',
        court: caseData.court || '',
        judge: caseData.judge || '',
        filing_date: caseData.filing_date || '',
        notes: caseData.notes || '',
      }
    }
  }
  loading.value = false
})

const handleSubmit = async () => {
  saving.value = true
  errors.value = {}

  let result
  if (isEditing.value) {
    result = await casesStore.updateCase(route.params.id, form.value)
  } else {
    result = await casesStore.createCase(form.value)
  }

  if (result.success) {
    router.push('/cases')
  } else if (result.errors) {
    errors.value = result.errors
  }
  saving.value = false
}
</script>

<template>
  <div class="max-w-3xl mx-auto">
    <div class="mb-6">
      <button @click="router.push('/cases')" class="text-sm text-gray-500 hover:text-gray-700 flex items-center">
        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
        </svg>
        Volver a casos
      </button>
      <h2 class="text-2xl font-bold text-gray-800 mt-2">
        {{ isEditing ? 'Editar Caso' : 'Nuevo Caso' }}
      </h2>
    </div>

    <div v-if="loading" class="flex items-center justify-center h-48">
      <div class="animate-spin rounded-full h-10 w-10 border-b-2 border-indigo-600"></div>
    </div>

    <form v-else @submit.prevent="handleSubmit" class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-6">
      <!-- Title -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Título del Caso *</label>
        <input
          v-model="form.title"
          type="text"
          required
          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
          placeholder="Ingrese el título del caso"
        />
        <p v-if="errors.title" class="text-red-500 text-xs mt-1">{{ errors.title[0] }}</p>
      </div>

      <!-- Type, Status, Priority -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Tipo de Caso *</label>
          <select v-model="form.case_type" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
            <option v-for="type in caseTypes" :key="type.value" :value="type.value">{{ type.label }}</option>
          </select>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Estado</label>
          <select v-model="form.status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
            <option v-for="status in statuses" :key="status.value" :value="status.value">{{ status.label }}</option>
          </select>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Prioridad *</label>
          <select v-model="form.priority" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
            <option v-for="priority in priorities" :key="priority.value" :value="priority.value">{{ priority.label }}</option>
          </select>
        </div>
      </div>

      <!-- Client and Lawyer -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Cliente *</label>
          <select v-model="form.client_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
            <option value="">Seleccionar cliente</option>
            <option v-for="client in clients" :key="client.id" :value="client.id">
              {{ client.first_name }} {{ client.last_name }}
            </option>
          </select>
          <p v-if="errors.client_id" class="text-red-500 text-xs mt-1">{{ errors.client_id[0] }}</p>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Abogado Asignado *</label>
          <input
            v-model="form.lawyer_id"
            type="number"
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500"
            placeholder="ID del abogado"
          />
          <p v-if="errors.lawyer_id" class="text-red-500 text-xs mt-1">{{ errors.lawyer_id[0] }}</p>
        </div>
      </div>

      <!-- Court and Judge -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Juzgado</label>
          <input
            v-model="form.court"
            type="text"
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500"
            placeholder="Nombre del juzgado"
          />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Juez</label>
          <input
            v-model="form.judge"
            type="text"
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500"
            placeholder="Nombre del juez"
          />
        </div>
      </div>

      <!-- Filing Date -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Fecha de Presentación</label>
        <input
          v-model="form.filing_date"
          type="date"
          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500"
        />
      </div>

      <!-- Description -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Descripción</label>
        <textarea
          v-model="form.description"
          rows="4"
          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500"
          placeholder="Descripción detallada del caso"
        ></textarea>
      </div>

      <!-- Notes -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Notas</label>
        <textarea
          v-model="form.notes"
          rows="3"
          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500"
          placeholder="Notas adicionales"
        ></textarea>
      </div>

      <!-- Actions -->
      <div class="flex justify-end space-x-3 pt-4 border-t border-gray-100">
        <button
          type="button"
          @click="router.push('/cases')"
          class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors"
        >
          Cancelar
        </button>
        <button
          type="submit"
          :disabled="saving"
          class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors disabled:opacity-50"
        >
          {{ saving ? 'Guardando...' : (isEditing ? 'Actualizar' : 'Crear Caso') }}
        </button>
      </div>
    </form>
  </div>
</template>
