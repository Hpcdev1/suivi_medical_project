<script setup>
import { reactive, ref } from 'vue'
import { useRouter } from 'vue-router'
import { auth } from '../auth'
import { parseError } from '../api'
import { notify } from '../toast'
import Logo from '../components/Logo.vue'
import Icon from '../components/Icon.vue'

const router = useRouter()
const step = ref(1)
const loading = ref(false)
const errors = ref({})
const message = ref('')

const form = reactive({
  name: '', email: '', phone: '', password: '', password_confirmation: '',
  date_naissance: '', sexe: '', groupe_sanguin: '', adresse: '',
})

const groupes = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-']

function next() {
  errors.value = {}
  if (!form.name || !form.email || form.password.length < 8) {
    message.value = 'Renseignez votre nom, un e-mail valide et un mot de passe de 8 caractères minimum.'
    return
  }
  if (form.password !== form.password_confirmation) {
    message.value = 'Les mots de passe ne correspondent pas.'
    return
  }
  message.value = ''
  step.value = 2
}

async function submit() {
  loading.value = true
  errors.value = {}
  message.value = ''
  const payload = Object.fromEntries(Object.entries(form).filter(([, v]) => v !== ''))
  try {
    await auth.register(payload)
    notify('Compte créé : votre carnet est prêt !')
    router.push('/patient/carnet')
  } catch (e) {
    const err = parseError(e)
    errors.value = err.errors
    message.value = err.message
    if (err.errors.name || err.errors.email || err.errors.password) step.value = 1
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div class="grid min-h-screen lg:grid-cols-2">
    <div class="relative hidden overflow-hidden bg-gradient-to-br from-brand-600 to-ink-900 p-12 text-white lg:flex lg:flex-col lg:justify-between">
      <div class="absolute -right-20 top-10 h-80 w-80 animate-blob rounded-full bg-white/10 blur-3xl" />
      <Logo light class="relative" />
      <div class="relative">
        <div class="mb-6 flex h-16 w-16 animate-float items-center justify-center rounded-2xl bg-white/15 ring-1 ring-white/30">
          <Icon name="book" class="h-8 w-8" />
        </div>
        <h2 class="text-4xl font-extrabold leading-tight">Votre carnet de santé<br />dès l'inscription.</h2>
        <ul class="mt-6 space-y-3 text-brand-50">
          <li class="flex items-center gap-3"><Icon name="check" class="h-5 w-5 text-brand-200" /> Carnet personnel créé automatiquement</li>
          <li class="flex items-center gap-3"><Icon name="check" class="h-5 w-5 text-brand-200" /> Historique de tous vos traitements</li>
          <li class="flex items-center gap-3"><Icon name="check" class="h-5 w-5 text-brand-200" /> Rappels de rendez-vous par mail</li>
        </ul>
      </div>
      <p class="relative text-xs text-brand-100/70">© {{ new Date().getFullYear() }} — Suivi des patients</p>
    </div>

    <div class="flex items-center justify-center px-5 py-12">
      <div class="w-full max-w-md" style="animation: fadeUp .7s both">
        <div class="mb-8 lg:hidden"><Logo /></div>
        <h1 class="text-3xl font-extrabold tracking-tight">Créer mon compte patient</h1>
        <p class="mt-2 text-sm text-slate-500">Étape {{ step }} sur 2 — {{ step === 1 ? 'Vos accès' : 'Votre profil de santé' }}</p>

        <div class="mt-4 h-1.5 overflow-hidden rounded-full bg-slate-100">
          <div class="h-full rounded-full bg-gradient-to-r from-brand-500 to-brand-600 transition-all duration-500" :style="{ width: step === 1 ? '50%' : '100%' }" />
        </div>

        <div v-if="message" class="mt-5 rounded-xl bg-rose-50 px-4 py-3 text-sm font-medium text-rose-700">{{ message }}</div>

        <form class="mt-6 space-y-5" @submit.prevent="step === 1 ? next() : submit()">
          <Transition name="page" mode="out-in">
            <div v-if="step === 1" key="1" class="space-y-5">
              <div>
                <label class="label" for="name">Nom complet</label>
                <input id="name" v-model="form.name" class="input" placeholder="Ex : Afi Adjovi" required />
                <p v-if="errors.name" class="error-text">{{ errors.name[0] }}</p>
              </div>
              <div>
                <label class="label" for="email">Adresse e-mail</label>
                <input id="email" v-model="form.email" type="email" class="input" placeholder="vous@exemple.com" required />
                <p v-if="errors.email" class="error-text">{{ errors.email[0] }}</p>
              </div>
              <div>
                <label class="label" for="phone">Téléphone</label>
                <input id="phone" v-model="form.phone" class="input" placeholder="+229 97 00 00 00" />
              </div>
              <div class="grid gap-4 sm:grid-cols-2">
                <div>
                  <label class="label" for="pw">Mot de passe</label>
                  <input id="pw" v-model="form.password" type="password" class="input" placeholder="8 caractères min." required />
                  <p v-if="errors.password" class="error-text">{{ errors.password[0] }}</p>
                </div>
                <div>
                  <label class="label" for="pw2">Confirmation</label>
                  <input id="pw2" v-model="form.password_confirmation" type="password" class="input" placeholder="••••••••" required />
                </div>
              </div>
              <button class="btn-primary w-full !py-3">Continuer <Icon name="arrow" class="h-4 w-4" /></button>
            </div>

            <div v-else key="2" class="space-y-5">
              <div class="grid gap-4 sm:grid-cols-2">
                <div>
                  <label class="label" for="dob">Date de naissance</label>
                  <input id="dob" v-model="form.date_naissance" type="date" class="input" />
                  <p v-if="errors.date_naissance" class="error-text">{{ errors.date_naissance[0] }}</p>
                </div>
                <div>
                  <label class="label" for="sexe">Sexe</label>
                  <select id="sexe" v-model="form.sexe" class="input">
                    <option value="">—</option>
                    <option value="F">Féminin</option>
                    <option value="M">Masculin</option>
                  </select>
                </div>
              </div>
              <div>
                <label class="label" for="gs">Groupe sanguin</label>
                <select id="gs" v-model="form.groupe_sanguin" class="input">
                  <option value="">Je ne sais pas</option>
                  <option v-for="g in groupes" :key="g" :value="g">{{ g }}</option>
                </select>
              </div>
              <div>
                <label class="label" for="adr">Adresse</label>
                <input id="adr" v-model="form.adresse" class="input" placeholder="Quartier, ville" />
              </div>
              <div class="flex gap-3">
                <button type="button" class="btn-ghost" @click="step = 1"><Icon name="back" class="h-4 w-4" /></button>
                <button class="btn-primary flex-1 !py-3" :disabled="loading">
                  <span v-if="loading" class="h-4 w-4 animate-spin rounded-full border-2 border-white/40 border-t-white" />
                  {{ loading ? 'Création…' : 'Créer mon carnet' }}
                </button>
              </div>
            </div>
          </Transition>
        </form>

        <p class="mt-8 text-center text-sm text-slate-500">
          Déjà inscrit ?
          <RouterLink to="/connexion" class="font-bold text-brand-600 hover:underline">Se connecter</RouterLink>
        </p>
        <RouterLink to="/" class="mt-4 flex items-center justify-center gap-2 text-sm font-semibold text-slate-500 hover:text-ink-900">
          <Icon name="back" class="h-4 w-4" /> Retour à l'accueil
        </RouterLink>
      </div>
    </div>
  </div>
</template>
