import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '../store/auth'

const routes = [
  {
    path: '/login',
    name: 'Login',
    component: () => import('../pages/Login.vue'),
    meta: { layout: 'auth', title: 'Iniciar Sesión', requiresGuest: true }
  },
  {
    path: '/',
    redirect: '/dashboard'
  },
  {
    path: '/dashboard',
    name: 'Dashboard',
    component: () => import('../pages/Dashboard.vue'),
    meta: { title: 'Dashboard', requiresAuth: true }
  },
  {
    path: '/cases',
    name: 'CaseList',
    component: () => import('../pages/cases/CaseList.vue'),
    meta: { title: 'Casos Legales', requiresAuth: true }
  },
  {
    path: '/cases/new',
    name: 'CaseCreate',
    component: () => import('../pages/cases/CaseForm.vue'),
    meta: { title: 'Nuevo Caso', requiresAuth: true }
  },
  {
    path: '/cases/:id',
    name: 'CaseDetail',
    component: () => import('../pages/cases/CaseDetail.vue'),
    meta: { title: 'Detalle del Caso', requiresAuth: true }
  },
  {
    path: '/cases/:id/edit',
    name: 'CaseEdit',
    component: () => import('../pages/cases/CaseForm.vue'),
    meta: { title: 'Editar Caso', requiresAuth: true }
  },
  {
    path: '/clients',
    name: 'ClientList',
    component: () => import('../pages/clients/ClientList.vue'),
    meta: { title: 'Clientes', requiresAuth: true }
  },
  {
    path: '/clients/new',
    name: 'ClientCreate',
    component: () => import('../pages/clients/ClientForm.vue'),
    meta: { title: 'Nuevo Cliente', requiresAuth: true }
  },
  {
    path: '/clients/:id',
    name: 'ClientDetail',
    component: () => import('../pages/clients/ClientDetail.vue'),
    meta: { title: 'Detalle del Cliente', requiresAuth: true }
  },
  {
    path: '/clients/:id/edit',
    name: 'ClientEdit',
    component: () => import('../pages/clients/ClientForm.vue'),
    meta: { title: 'Editar Cliente', requiresAuth: true }
  },
  {
    path: '/hearings',
    name: 'HearingList',
    component: () => import('../pages/hearings/HearingList.vue'),
    meta: { title: 'Audiencias', requiresAuth: true }
  },
  {
    path: '/hearings/calendar',
    name: 'HearingCalendar',
    component: () => import('../pages/hearings/HearingCalendar.vue'),
    meta: { title: 'Calendario de Audiencias', requiresAuth: true }
  },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
})

// Navigation guards
router.beforeEach((to, from, next) => {
  const authStore = useAuthStore()
  const isAuthenticated = authStore.isAuthenticated

  if (to.meta.requiresAuth && !isAuthenticated) {
    next('/login')
  } else if (to.meta.requiresGuest && isAuthenticated) {
    next('/dashboard')
  } else {
    next()
  }
})

export default router
