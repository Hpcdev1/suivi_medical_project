import { createRouter, createWebHistory } from 'vue-router'
import { auth } from './auth'

const routes = [
  { path: '/', name: 'home', component: () => import('./views/Home.vue') },
  { path: '/connexion', name: 'login', component: () => import('./views/Login.vue'), meta: { guest: true } },
  { path: '/inscription', name: 'register', component: () => import('./views/Register.vue'), meta: { guest: true } },

  {
    path: '/patient',
    component: () => import('./layouts/DashboardLayout.vue'),
    meta: { role: 'patient' },
    children: [
      { path: '', name: 'patient.dashboard', component: () => import('./views/patient/Dashboard.vue') },
      { path: 'carnet', name: 'patient.carnet', component: () => import('./views/patient/Carnet.vue') },
      { path: 'rendez-vous', name: 'patient.rdv', component: () => import('./views/patient/RendezVous.vue') },
      { path: 'consultations', name: 'patient.consultations', component: () => import('./views/patient/Consultations.vue') },
      { path: 'profil', name: 'patient.profil', component: () => import('./views/Profil.vue') },
    ],
  },

  {
    path: '/medecin',
    component: () => import('./layouts/DashboardLayout.vue'),
    meta: { role: 'medecin' },
    children: [
      { path: '', name: 'medecin.dashboard', component: () => import('./views/medecin/Dashboard.vue') },
      { path: 'patients', name: 'medecin.patients', component: () => import('./views/medecin/Patients.vue') },
      { path: 'patients/:id', name: 'medecin.patient', component: () => import('./views/medecin/PatientDetail.vue'), props: true },
      { path: 'rendez-vous', name: 'medecin.rdv', component: () => import('./views/medecin/RendezVous.vue') },
      { path: 'consultations', name: 'medecin.consultations', component: () => import('./views/medecin/Consultations.vue') },
      { path: 'profil', name: 'medecin.profil', component: () => import('./views/Profil.vue') },
    ],
  },

  { path: '/:pathMatch(.*)*', name: 'notfound', component: () => import('./views/NotFound.vue') },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
  scrollBehavior: () => ({ top: 0, behavior: 'smooth' }),
})

router.beforeEach((to) => {
  const required = to.matched.find((r) => r.meta.role)?.meta.role

  if (required) {
    if (!auth.isLoggedIn.value) return { name: 'login', query: { role: required, redirect: to.fullPath } }
    if (auth.role.value !== required) return auth.homeRoute()
  }

  if (to.meta.guest && auth.isLoggedIn.value) return auth.homeRoute()
})

export default router
