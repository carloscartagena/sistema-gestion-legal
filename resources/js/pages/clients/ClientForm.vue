<script setup>
import { ref, computed, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import axios from 'axios'

const route = useRoute()
const router = useRouter()
const isEditing = computed(() => !!route.params.id)
const saving = ref(false)
const errors = ref({})

const form = ref({
  first_name: '',
  last_name: '',
  client_type: 'natural',
  document_type: 'CI',
  document_number: '',
  email: '',
  phone: '',
  address: '',
  city: '',
  company_name: '',
  company_nit: '',
  notes: '',
})

const isJuridica = computed(() => form.value.client_type === 'juridica')

const handleSubmit = async () => {
  saving.value = true
  errors.value = {}

  try {
    if (isEditing.value) {
      await axios.put(`/api/clients/${route.params.id}`, form.value)
    } else {
      await axios.post('/api/clients', form.value)
    }
    router.push('/clients')
  } catch (error) {
    if (error.response?.status === 422) {
      errors.value = error.response.data.errors || {}
    }
  } finally {
    saving.value = false
  }
}

// Load client data if editing
if (isEditing.value) {
  axios.get(`/api/clients/${route.params.id}`).then(response => {
    const client = response.data.data
    form.value = {
      first_name: client.first_name || '',
      last_name: client.last_name || '',
      client_type: client.client_type || 'natural',
      document_type: client.document_type || 'CI',
      document_number: client.document_number || '',
      email: client.email || '',
      phone: client.phone || '',
      address: client.address || '',
      city: client.city || '',
      company_name: client.company_name || '',
      company_nit: client.company_nit || '',
      notes: client.notes || '',
    }
  })
}
</script>

<template>
  <div class="max-w-2xl mx-auto">
    <div class="mb-6">
      <button @click="router.push('/clients')" class="text-sm text-gray-500 hover:text-gray-700 flex items-center">
        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
        </svg>
        Volver a clientes
      </button>
      <h2 class="text-2xl font-bold text-gray-800 mt-2">
        {{ isEditing ? 'Editar Cliente' : 'Nuevo Cliente' }}
      </h2>
    </div>

    <form @submit.prevent="handleSubmit" class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-6">
      <!-- Client Type -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Tipo de Cliente *</label>
        <div class="flex space-x-4">
          <label class="flex items-center">
            <input v-model="form.client_type" type="radio" value="natural" class="text-indigo-600 focus:ring-indigo-500" />
            <span class="ml-2 text-sm text-gray-700">Persona Natural</span>
          </label>
          <label class="flex items-center">
            <input v-model="form.client_type" type="radio" value="juridica" class="text-indigo-600 focus:ring-indigo-500" />
            <span class="ml-2 text-sm text-gray-700">Persona Jurídica</span>
          </label>
        </div>
      </div>

      <!-- Company Fields (conditional) -->
      <div v-if="isJuridica" class="grid grid-cols-1 md:grid-cols-2 gap-4 p-4 bg-blue-50 rounded-lg border border-blue-100">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Razón Social *</label>
          <input
            v-model="form.company_name"
            type="text"
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500"
            placeholder="Nombre de la empresa"
          />
          <p v-if="errors.company_name" class="text-red-500 text-xs mt-1">{{ errors.company_name[0] }}</p>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">NIT Empresa</label>
          <input
            v-model="form.company_nit"
            type="text"
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500"
            placeholder="NIT de la empresa"
          />
        </div>
      </div>

      <!-- Name -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">{{ isJuridica ? 'Representante Legal - Nombre' : 'Nombre' }} *</label>
          <input
            v-model="form.first_name"
            type="text"
            required
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500"
            placeholder="Nombre"
          />
          <p v-if="errors.first_name" class="text-red-500 text-xs mt-1">{{ errors.first_name[0] }}</p>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">{{ isJuridica ? 'Representante Legal - Apellido' : 'Apellido' }} *</label>
          <input
            v-model="form.last_name"
            type="text"
            required
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500"
            placeholder="Apellido"
          />
          <p v-if="errors.last_name" class="text-red-500 text-xs mt-1">{{ errors.last_name[0] }}</p>
        </div>
      </div>

      <!-- Document -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Tipo de Documento *</label>
          <select v-model="form.document_type" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
            <option value="CI">Cédula de Identidad</option>
            <option value="NIT">NIT</option>
            <option value="pasaporte">Pasaporte</option>
            <option value="otro">Otro</option>
          </select>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Número de Documento *</label>
          <input
            v-model="form.document_number"
            type="text"
            required
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500"
            placeholder="Ej: 1234567-LP"
          />
          <p v-if="errors.document_number" class="text-red-500 text-xs mt-1">{{ errors.document_number[0] }}</p>
        </div>
      </div>

      <!-- Contact -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Correo Electrónico</label>
          <input
            v-model="form.email"
            type="email"
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500"
            placeholder="correo@ejemplo.com"
          />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Teléfono</label>
          <input
            v-model="form.phone"
            type="text"
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500"
            placeholder="+591 7XXXXXXX"
          />
        </div>
      </div>

      <!-- Address -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Dirección</label>
          <input
            v-model="form.address"
            type="text"
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500"
            placeholder="Dirección completa"
          />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Ciudad</label>
          <input
            v-model="form.city"
            type="text"
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500"
            placeholder="Ciudad"
          />
        </div>
      </div>

      <!-- Notes -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Notas</label>
        <textarea
          v-model="form.notes"
          rows="3"
          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500"
          placeholder="Notas adicionales sobre el cliente"
        ></textarea>
      </div>

      <!-- Actions -->
      <div class="flex justify-end space-x-3 pt-4 border-t border-gray-100">
        <button
          type="button"
          @click="router.push('/clients')"
          class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors"
        >
          Cancelar
        </button>
        <button
          type="submit"
          :disabled="saving"
          class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors disabled:opacity-50"
        >
          {{ saving ? 'Guardando...' : (isEditing ? 'Actualizar' : 'Crear Cliente') }}
        </button>
      </div>
    </form>
  </div>
</template>
