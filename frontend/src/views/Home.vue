<script setup>
import { onMounted, onUnmounted, ref } from 'vue'
import { auth } from '../auth'
import Logo from '../components/Logo.vue'
import Icon from '../components/Icon.vue'
import CountUp from '../components/CountUp.vue'

const scrolled = ref(false)
const onScroll = () => (scrolled.value = window.scrollY > 20)

// Effet de parallaxe léger sur les formes du hero
const mx = ref(0)
const my = ref(0)
const onMove = (e) => {
  mx.value = (e.clientX / window.innerWidth - 0.5) * 30
  my.value = (e.clientY / window.innerHeight - 0.5) * 30
}

onMounted(() => {
  window.addEventListener('scroll', onScroll, { passive: true })
  window.addEventListener('mousemove', onMove, { passive: true })
})
onUnmounted(() => {
  window.removeEventListener('scroll', onScroll)
  window.removeEventListener('mousemove', onMove)
})

const features = [
  { icon: 'book', title: 'Carnet de santé en ligne', text: 'Dès son inscription, chaque patient reçoit son carnet : traitements, dates et suivi, accessibles à tout moment.' },
  { icon: 'calendar', title: 'Rendez-vous simplifiés', text: 'Le médecin planifie le prochain rendez-vous directement depuis le traitement prescrit.' },
  { icon: 'mail', title: 'Rappels par mail', text: 'Patients et médecins sont prévenus automatiquement quelques jours avant chaque rendez-vous.' },
  { icon: 'stethoscope', title: 'Suivi des consultations', text: 'Motif, diagnostic et notes sont conservés et consultables dans le dossier du patient.' },
  { icon: 'pill', title: 'Traitements détaillés', text: 'Posologie, durée et dates de début et de fin : tout le suivi médical au même endroit.' },
  { icon: 'shield', title: 'Données protégées', text: 'Accès séparés patient / médecin, authentification sécurisée et données confidentielles.' },
]

const steps = [
  { n: '01', title: 'Inscription', text: 'Le patient crée son compte en une minute et son carnet est généré immédiatement.' },
  { n: '02', title: 'Consultation', text: 'Le médecin consulte le carnet, enregistre la consultation et prescrit les soins.' },
  { n: '03', title: 'Suivi & rappels', text: 'Le prochain rendez-vous est programmé et chacun reçoit un rappel par mail.' },
]
</script>

<template>
  <div class="overflow-x-hidden bg-white">
    <!-- Navigation -->
    <header
      class="fixed inset-x-0 top-0 z-40 transition-all duration-300"
      :class="scrolled ? 'bg-white/85 py-3 shadow-sm backdrop-blur' : 'py-5'"
    >
      <div class="mx-auto flex max-w-6xl items-center justify-between px-5">
        <Logo />
        <nav class="hidden items-center gap-8 text-sm font-semibold text-ink-800 md:flex">
          <a href="#fonctionnalites" class="transition hover:text-brand-600">Fonctionnalités</a>
          <a href="#parcours" class="transition hover:text-brand-600">Comment ça marche</a>
          <a href="#espaces" class="transition hover:text-brand-600">Espaces</a>
        </nav>
        <div class="flex items-center gap-2">
          <RouterLink v-if="auth.isLoggedIn.value" :to="auth.homeRoute()" class="btn-primary">Mon espace</RouterLink>
          <template v-else>
            <RouterLink to="/connexion" class="btn-ghost hidden sm:inline-flex">Connexion</RouterLink>
            <RouterLink to="/inscription" class="btn-primary">S'inscrire</RouterLink>
          </template>
        </div>
      </div>
    </header>

    <!-- Hero -->
    <section class="relative isolate overflow-hidden bg-ink-900 pb-24 pt-36 text-white sm:pt-44">
      <div class="pointer-events-none absolute inset-0 -z-10">
        <div
          class="absolute -left-24 top-10 h-96 w-96 animate-blob rounded-full bg-brand-500/30 blur-3xl"
          :style="{ transform: `translate(${mx}px, ${my}px)` }"
        />
        <div
          class="absolute -right-24 bottom-0 h-[28rem] w-[28rem] animate-blob rounded-full bg-sky-500/20 blur-3xl"
          style="animation-delay: -6s"
          :style="{ transform: `translate(${-mx}px, ${-my}px)` }"
        />
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_1px_1px,rgba(255,255,255,.06)_1px,transparent_0)] [background-size:28px_28px]" />
      </div>

      <div class="mx-auto grid max-w-6xl items-center gap-14 px-5 lg:grid-cols-2">
        <div>
          <span class="inline-flex animate-fade-up items-center gap-2 rounded-full bg-white/10 px-4 py-1.5 text-xs font-semibold ring-1 ring-white/20">
            <span class="relative flex h-2 w-2">
              <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-brand-400 opacity-75" />
              <span class="relative inline-flex h-2 w-2 rounded-full bg-brand-400" />
            </span>
            Plateforme de suivi hospitalier
          </span>

          <h1 class="mt-6 animate-fade-up text-4xl font-extrabold leading-[1.1] tracking-tight sm:text-6xl" style="animation-delay: .1s">
            Votre santé,<br />
            <span class="text-gradient">suivie pas à pas.</span>
          </h1>

          <p class="mt-6 max-w-xl animate-fade-up text-lg leading-relaxed text-slate-300" style="animation-delay: .25s">
            Un carnet de santé en ligne pour chaque patient, un espace de travail clair pour chaque médecin et des rappels
            automatiques pour ne plus manquer un rendez-vous.
          </p>

          <div class="mt-9 flex animate-fade-up flex-wrap gap-4" style="animation-delay: .4s">
            <RouterLink to="/inscription" class="btn-primary !px-7 !py-3.5 text-base">
              Créer mon carnet <Icon name="arrow" class="h-5 w-5" />
            </RouterLink>
            <RouterLink
              :to="{ path: '/connexion', query: { role: 'medecin' } }"
              class="btn !px-7 !py-3.5 text-base text-white ring-1 ring-white/30 hover:bg-white/10"
            >
              Espace médecin
            </RouterLink>
          </div>

          <div class="mt-12 flex animate-fade-up gap-10" style="animation-delay: .55s">
            <div>
              <p class="text-3xl font-extrabold"><CountUp :value="24" suffix="/7" /></p>
              <p class="text-xs text-slate-400">Carnet accessible</p>
            </div>
            <div>
              <p class="text-3xl font-extrabold"><CountUp :value="100" suffix="%" /></p>
              <p class="text-xs text-slate-400">Suivi numérique</p>
            </div>
            <div>
              <p class="text-3xl font-extrabold"><CountUp :value="2" /></p>
              <p class="text-xs text-slate-400">Espaces dédiés</p>
            </div>
          </div>
        </div>

        <!-- Visuel : carnet flottant -->
        <div class="relative mx-auto hidden w-full max-w-md lg:block">
          <div class="absolute inset-0 -z-10 animate-pulse-ring rounded-[2rem] bg-brand-500/30" />
          <div class="animate-float rounded-[2rem] bg-white p-6 text-ink-900 shadow-2xl">
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-3">
                <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-brand-50 text-brand-600"><Icon name="book" class="h-6 w-6" /></span>
                <div>
                  <p class="text-sm font-bold">Carnet de santé</p>
                  <p class="text-xs text-slate-500">CRN-2026-A7K2QX</p>
                </div>
              </div>
              <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-bold text-emerald-700">Actif</span>
            </div>
            <div class="mt-5 space-y-3">
              <div class="flex items-center gap-3 rounded-2xl bg-slate-50 p-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-sky-100 text-sky-600"><Icon name="pill" class="h-5 w-5" /></span>
                <div class="flex-1"><p class="text-sm font-bold">Antipaludique</p><p class="text-xs text-slate-500">2 comprimés matin et soir</p></div>
                <span class="text-xs font-semibold text-slate-400">3 jours</span>
              </div>
              <div class="flex items-center gap-3 rounded-2xl bg-slate-50 p-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-100 text-violet-600"><Icon name="stethoscope" class="h-5 w-5" /></span>
                <div class="flex-1"><p class="text-sm font-bold">Consultation</p><p class="text-xs text-slate-500">Dr Mensah — Médecine générale</p></div>
              </div>
              <div class="flex items-center gap-3 rounded-2xl bg-brand-50 p-3 ring-1 ring-brand-200">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-600 text-white"><Icon name="bell" class="h-5 w-5" /></span>
                <div class="flex-1"><p class="text-sm font-bold">Prochain rendez-vous</p><p class="text-xs text-brand-700">Rappel envoyé par mail</p></div>
              </div>
            </div>
          </div>
          <div class="absolute -bottom-6 -left-8 hidden animate-float-slow rounded-2xl bg-white p-4 text-ink-900 shadow-xl xl:block">
            <div class="flex items-center gap-3">
              <span class="flex h-10 w-10 items-center justify-center rounded-full bg-rose-100 text-rose-500"><Icon name="heart" class="h-5 w-5" /></span>
              <div><p class="text-xs text-slate-500">Suivi</p><p class="text-sm font-extrabold">Patient en bonne voie</p></div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Fonctionnalités -->
    <section id="fonctionnalites" class="mx-auto max-w-6xl px-5 py-24">
      <div v-reveal class="mx-auto max-w-2xl text-center">
        <p class="text-sm font-bold uppercase tracking-widest text-brand-600">Fonctionnalités</p>
        <h2 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">Tout le suivi médical, simplement</h2>
        <p class="mt-4 text-slate-500">Une plateforme claire, pensée pour gagner du temps côté soignants et offrir de la transparence aux patients.</p>
      </div>

      <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        <div
          v-for="(f, i) in features"
          :key="f.title"
          v-reveal="i * 80"
          class="group rounded-3xl bg-white p-7 ring-1 ring-slate-100 transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl hover:shadow-brand-600/10 hover:ring-brand-200"
        >
          <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-50 text-brand-600 transition-all duration-300 group-hover:rotate-6 group-hover:bg-brand-600 group-hover:text-white">
            <Icon :name="f.icon" class="h-7 w-7" />
          </span>
          <h3 class="mt-5 text-lg font-bold">{{ f.title }}</h3>
          <p class="mt-2 text-sm leading-relaxed text-slate-500">{{ f.text }}</p>
        </div>
      </div>
    </section>

    <!-- Parcours -->
    <section id="parcours" class="bg-slate-50 py-24">
      <div class="mx-auto max-w-6xl px-5">
        <div v-reveal class="mx-auto max-w-2xl text-center">
          <p class="text-sm font-bold uppercase tracking-widest text-brand-600">Comment ça marche</p>
          <h2 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">Trois étapes, un suivi continu</h2>
        </div>
        <div class="relative mt-14 grid gap-8 md:grid-cols-3">
          <div class="absolute left-[16%] right-[16%] top-8 hidden h-0.5 bg-gradient-to-r from-brand-200 via-brand-400 to-brand-200 md:block" />
          <div v-for="(s, i) in steps" :key="s.n" v-reveal="i * 140" class="relative text-center">
            <div class="relative mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-brand-500 to-brand-700 text-lg font-extrabold text-white shadow-xl shadow-brand-600/30">
              {{ s.n }}
            </div>
            <h3 class="mt-5 text-lg font-bold">{{ s.title }}</h3>
            <p class="mx-auto mt-2 max-w-xs text-sm leading-relaxed text-slate-500">{{ s.text }}</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Espaces -->
    <section id="espaces" class="mx-auto max-w-6xl px-5 py-24">
      <div v-reveal class="mx-auto max-w-2xl text-center">
        <p class="text-sm font-bold uppercase tracking-widest text-brand-600">Deux espaces</p>
        <h2 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">Choisissez votre espace</h2>
      </div>

      <div class="mt-14 grid gap-8 md:grid-cols-2">
        <div v-reveal class="group relative overflow-hidden rounded-3xl bg-gradient-to-br from-brand-600 to-brand-800 p-9 text-white shadow-2xl shadow-brand-700/20">
          <div class="absolute -right-10 -top-10 h-48 w-48 rounded-full bg-white/10 transition-transform duration-700 group-hover:scale-150" />
          <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white/15"><Icon name="user" class="h-7 w-7" /></span>
          <h3 class="mt-6 text-2xl font-extrabold">Espace patient</h3>
          <ul class="mt-4 space-y-2 text-sm text-brand-50">
            <li class="flex items-center gap-2"><Icon name="check" class="h-4 w-4" /> Mon carnet et chaque traitement reçu</li>
            <li class="flex items-center gap-2"><Icon name="check" class="h-4 w-4" /> Mes rendez-vous et consultations</li>
            <li class="flex items-center gap-2"><Icon name="check" class="h-4 w-4" /> Rappels par mail</li>
          </ul>
          <div class="mt-8 flex flex-wrap gap-3">
            <RouterLink to="/connexion" class="btn bg-white text-brand-700 hover:bg-brand-50">Se connecter</RouterLink>
            <RouterLink to="/inscription" class="btn text-white ring-1 ring-white/40 hover:bg-white/10">Créer un compte</RouterLink>
          </div>
        </div>

        <div v-reveal="150" class="group relative overflow-hidden rounded-3xl bg-ink-900 p-9 text-white shadow-2xl shadow-ink-900/20">
          <div class="absolute -right-10 -top-10 h-48 w-48 rounded-full bg-brand-500/20 transition-transform duration-700 group-hover:scale-150" />
          <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white/10"><Icon name="stethoscope" class="h-7 w-7" /></span>
          <h3 class="mt-6 text-2xl font-extrabold">Espace médecin</h3>
          <ul class="mt-4 space-y-2 text-sm text-slate-300">
            <li class="flex items-center gap-2"><Icon name="check" class="h-4 w-4 text-brand-400" /> Liste des patients et carnets</li>
            <li class="flex items-center gap-2"><Icon name="check" class="h-4 w-4 text-brand-400" /> Prochains rendez-vous</li>
            <li class="flex items-center gap-2"><Icon name="check" class="h-4 w-4 text-brand-400" /> Saisie des traitements et soins</li>
          </ul>
          <div class="mt-8">
            <RouterLink :to="{ path: '/connexion', query: { role: 'medecin' } }" class="btn-primary">
              Accès médecin <Icon name="arrow" class="h-4 w-4" />
            </RouterLink>
          </div>
        </div>
      </div>
    </section>

    <!-- Appel à l'action + pied de page -->
    <section class="px-5 pb-24">
      <div v-reveal class="relative mx-auto max-w-5xl overflow-hidden rounded-[2rem] bg-gradient-to-r from-brand-600 to-ink-900 px-8 py-14 text-center text-white">
        <div class="absolute -left-10 -top-10 h-40 w-40 animate-blob rounded-full bg-white/10 blur-2xl" />
        <h2 class="relative text-3xl font-extrabold sm:text-4xl">Prenez en main votre suivi de santé</h2>
        <p class="relative mx-auto mt-3 max-w-xl text-brand-50">Créez votre compte gratuitement : votre carnet en ligne est prêt immédiatement.</p>
        <RouterLink to="/inscription" class="btn relative mt-8 bg-white !px-8 !py-3.5 text-base text-brand-700 hover:bg-brand-50">
          Commencer maintenant
        </RouterLink>
      </div>
    </section>

    <footer class="border-t border-slate-100 py-8">
      <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-3 px-5 text-sm text-slate-500 sm:flex-row">
        <Logo />
        <p>© {{ new Date().getFullYear() }} — Plateforme de suivi des patients. Cotonou, Bénin.</p>
      </div>
    </footer>
  </div>
</template>
