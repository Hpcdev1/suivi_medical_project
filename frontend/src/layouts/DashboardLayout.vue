<script setup>
import { computed, ref, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { auth } from '../auth'
import Logo from '../components/Logo.vue'
import Icon from '../components/Icon.vue'
import Avatar from '../components/Avatar.vue'

const route = useRoute()
const router = useRouter()
const open = ref(false)

const isMedecin = computed(() => auth.role.value === 'medecin')

const links = computed(() =>
  isMedecin.value
    ? [
        { to: '/medecin', label: 'Tableau de bord', icon: 'home', exact: true },
        { to: '/medecin/patients', label: 'Patients', icon: 'users' },
        { to: '/medecin/rendez-vous', label: 'Rendez-vous', icon: 'calendar' },
        { to: '/medecin/consultations', label: 'Consultations', icon: 'stethoscope' },
        { to: '/medecin/profil', label: 'Mon profil', icon: 'user' },
      ]
    : [
        { to: '/patient', label: 'Tableau de bord', icon: 'home', exact: true },
        { to: '/patient/carnet', label: 'Mon carnet', icon: 'book' },
        { to: '/patient/rendez-vous', label: 'Rendez-vous', icon: 'calendar' },
        { to: '/patient/consultations', label: 'Consultations', icon: 'stethoscope' },
        { to: '/patient/profil', label: 'Mon profil', icon: 'user' },
      ],
)

const isActive = (l) => (l.exact ? route.path === l.to : route.path.startsWith(l.to))

watch(() => route.path, () => (open.value = false))

async function logout() {
  await auth.logout()
  router.push('/')
}
</script>

<template>
  <div class="min-h-screen lg:flex">
    <!-- Voile mobile -->
    <Transition name="page">
      <div v-if="open" class="fixed inset-0 z-30 bg-ink-900/50 backdrop-blur-sm lg:hidden" @click="open = false" />
    </Transition>

    <!-- Barre latérale -->
    <aside
      class="fixed inset-y-0 left-0 z-40 flex w-72 flex-col bg-ink-900 p-5 text-white transition-transform duration-300 lg:sticky lg:top-0 lg:h-screen lg:translate-x-0"
      :class="open ? 'translate-x-0' : '-translate-x-full'"
    >
      <div class="px-2 pb-6 pt-1"><Logo light /></div>

      <div class="mb-6 flex items-center gap-3 rounded-2xl bg-white/5 p-3 ring-1 ring-white/10">
        <Avatar :name="auth.state.user?.name" />
        <div class="min-w-0">
          <p class="truncate text-sm font-bold">{{ isMedecin ? 'Dr ' : '' }}{{ auth.state.user?.name }}</p>
          <p class="truncate text-xs text-brand-300">
            {{ isMedecin ? auth.state.user?.medecin?.specialite || 'Médecin' : 'Patient' }}
          </p>
        </div>
      </div>

      <nav class="flex-1 space-y-1">
        <RouterLink
          v-for="l in links"
          :key="l.to"
          :to="l.to"
          class="group flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition-all duration-200"
          :class="isActive(l) ? 'bg-gradient-to-r from-brand-600 to-brand-500 text-white shadow-lg shadow-brand-600/30' : 'text-slate-300 hover:bg-white/5 hover:text-white'"
        >
          <Icon :name="l.icon" class="h-5 w-5 transition-transform duration-200 group-hover:scale-110" />
          {{ l.label }}
        </RouterLink>
      </nav>

      <button
        class="mt-4 flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold text-slate-300 transition hover:bg-rose-500/10 hover:text-rose-300"
        @click="logout"
      >
        <Icon name="logout" class="h-5 w-5" /> Se déconnecter
      </button>
    </aside>

    <!-- Contenu -->
    <div class="min-w-0 flex-1">
      <header class="sticky top-0 z-20 flex items-center justify-between border-b border-slate-100 bg-white/80 px-4 py-3 backdrop-blur lg:hidden">
        <Logo />
        <button class="rounded-xl p-2 text-ink-800 ring-1 ring-slate-200" aria-label="Menu" @click="open = true">
          <Icon name="menu" class="h-6 w-6" />
        </button>
      </header>

      <main class="mx-auto max-w-6xl px-4 py-8 sm:px-8 lg:py-10">
        <RouterView v-slot="{ Component }">
          <Transition name="page" mode="out-in">
            <component :is="Component" :key="route.path" />
          </Transition>
        </RouterView>
      </main>
    </div>
  </div>
</template>
