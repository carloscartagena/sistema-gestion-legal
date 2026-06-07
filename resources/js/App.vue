<script setup>
import { computed } from 'vue'
import { useRoute } from 'vue-router'
import AppLayout from './layouts/AppLayout.vue'

const route = useRoute()

const isAuthPage = computed(() => {
  return route.meta?.layout === 'auth'
})
</script>

<template>
  <div id="app" class="min-h-screen bg-gray-50">
    <AppLayout v-if="!isAuthPage">
      <router-view />
    </AppLayout>
    <router-view v-else />
  </div>
</template>
