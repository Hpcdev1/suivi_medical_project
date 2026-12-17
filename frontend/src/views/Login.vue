<script setup>
import { reactive, ref, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { auth } from '../auth'
import { parseError } from '../api'
import { notify } from '../toast'
import Logo from '../components/Logo.vue'
import Icon from '../components/Icon.vue'

const route = useRoute()
const router = useRouter()

const role = ref(route.query.role === 'medecin' ? 'medecin' : 'patient')
const form = reactive({ email: '', password: '' })
const loading = ref(false)
const errors = ref({})
const message = ref('')

watch(role, () => { errors.value = {}; message.value = '' })

// Remplissage rapide pour la démonstration (comptes du seeder)
const demo = () => {
  form.email = role.value === 'medecin' ? 'medecin@hopital.test' : 'patient@hopital.test'
  form.password = 'password'
}

async function submit() {
  loading.value = true
  errors.value = {}
  message.value = ''
  try {
    const user = await auth.login({ ...form, role: role.value })
    notify(`Bienvenue ${user.name} !`)
    router.push(route.query.redirect || auth.homeRoute())
  } catch (e) {
    const err = parseError(e)
    errors.value = err.errors
    message.value = err.message
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div class="grid min-h-screen lg:grid-cols-2">
    <!-- Panneau visuel -->
    <div class="relative hidden overflow-hidden bg-ink-900 p-12 text-white lg:flex lg:flex-col lg:justify-between">
      <div class="absolute -left-20 top-20 h-80 w-80 animate-blob rounded-full bg-brand-500/30 blur-3xl" />
      <div class="absolute -bottom-20 right-0 h-96 w-96 animate-blob rounded-full bg-sky-500/20 blur-3xl" style="animation-delay:-5s" />
      <Logo light class="relative" />
      <div class="relative">
        <div class="mb-6 flex h-16 w-16 animate-float items-center justify-center rounded-2xl bg-white/10 ring-1 ring-white/20">
          <Icon :name="role === 'medecin' ? 'stethoscope' : 'book'" class="h-8 w-8 text-brand-300" />
        </div>
        <h2 class="text-4xl font-extrabold leading-tight">
          {{ role === 'medecin' ? 'Suivez vos patients,' : 'Retrouvez votre carnet,' }}<br />
          <span class="text-gradient">où que vous soyez.</span>
        </h2>
        <p class="mt-4 max-w-md text-slate-300">
          {{ role === 'medecin'
            ? 'Consultez les carnets, prescrivez les soins et planifiez les prochains rendez-vous.'
            : 'Vos traitements, vos rendez-vous et vos consultations réunis dans un seul espace.' }}
        </p>
      </div>
      <p class="relative text-xs text-slate-500">© {{ new Date().getFullYear() }} — Suivi des patients</p>
    </div>

    <!-- Formulaire -->
    <div class="flex items-center justify-center px-5 py-12">
      <div class="w-full max-w-md" style="animation: fadeUp .7s both">
        <div class="mb-8 lg:hidden"><Logo /></div>
        <h1 class="text-3xl font-extrabold tracking-tight">Connexion</h1>
        <p class="mt-2 text-sm text-slate-500">Choisissez votre espace puis identifiez-vous.</p>

        <!-- Sélecteur d'espace -->
        <div class="relative mt-6 grid grid-cols-2 rounded-2xl bg-slate-100 p-1.5">
          <div
            class="absolute inset-y-1.5 w-[calc(50%-0.375rem)] rounded-xl bg-white shadow transition-all duration-300"
            :class="role === 'medecin' ? 'left-[calc(50%+0.1875rem)]' : 'left-1.5'"
          />
          <button type="button" class="relative z-10 flex items-center justify-center gap-2 rounded-xl py-2.5 text-sm font-bold transition" :class="role === 'patient' ? 'text-brand-700' : 'text-slate-500'" @click="role = 'patient'">
            <Icon name="user" class="h-4 w-4" /> Patient
          </button>
          <button type="button" class="relative z-10 flex items-center justify-center gap-2 rounded-xl py-2.5 text-sm font-bold transition" :class="role === 'medecin' ? 'text-brand-700' : 'text-slate-500'" @click="role = 'medecin'">
            <Icon name="stethoscope" class="h-4 w-4" /> Médecin
          </button>
        </div>

        <form class="mt-6 space-y-5" @submit.prevent="submit">
          <div v-if="message && !errors.email" class="rounded-xl bg-rose-50 px-4 py-3 text-sm font-medium text-rose-700">{{ message }}</div>

          <div>
            <label class="label" for="email">Adresse e-mail</label>
            <input id="email" v-model="form.email" type="email" class="input" placeholder="vous@exemple.com" required autocomplete="email" />
            <p v-if="errors.email" class="error-text">{{ errors.email[0] }}</p>
          </div>
          <div>
            <label class="label" for="password">Mot de passe</label>
            <input id="password" v-model="form.password" type="password" class="input" placeholder="••••••••" required autocomplete="current-password" />
            <p v-if="errors.password" class="error-text">{{ errors.password[0] }}</p>
          </div>

          <button class="btn-primary w-full !py-3" :disabled="loading">
            <span v-if="loading" class="h-4 w-4 animate-spin rounded-full border-2 border-white/40 border-t-white" />
            {{ loading ? 'Connexion…' : 'Se connecter' }}
          </button>
        </form>

        <button type="button" class="mt-4 w-full text-center text-xs font-semibold text-slate-400 transition hover:text-brand-600" @click="demo">
          Remplir avec un compte de démonstration
        </button>

        <p v-if="role === 'patient'" class="mt-8 text-center text-sm text-slate-500">
          Pas encore de carnet ?
          <RouterLink to="/inscription" class="font-bold text-brand-600 hover:underline">Créer mon compte</RouterLink>
        </p>
        <p v-else class="mt-8 text-center text-xs text-slate-400">Les comptes médecins sont créés par l'administration de l'hôpital.</p>

        <RouterLink to="/" class="mt-6 flex items-center justify-center gap-2 text-sm font-semibold text-slate-500 hover:text-ink-900">
          <Icon name="back" class="h-4 w-4" /> Retour à l'accueil
        </RouterLink>
      </div>
    </div>
  </div>
</template>
