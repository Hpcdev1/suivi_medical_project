<script setup>
import { onMounted, ref } from 'vue'
import api from '../../api'
import { auth } from '../../auth'
import { dayNumber, monthShort, fmtTime, fmtDate, relatif, traitementEnCours } from '../../utils'
import PageHeader from '../../components/PageHeader.vue'
import StatCard from '../../components/StatCard.vue'
import SkeletonList from '../../components/SkeletonList.vue'
import EmptyState from '../../components/EmptyState.vue'
import Icon from '../../components/Icon.vue'

const data = ref(null)
const loading = ref(true)

onMounted(async () => {
  try {
    data.value = (await api.get('/patient/dashboard')).data
  } finally {
    loading.value = false
  }
})
</script>

<template>
  <div>
    <PageHeader :title="`Bonjour, ${auth.state.user?.name?.split(' ')[0]} 👋`" subtitle="Voici le résumé de votre suivi de santé">
      <RouterLink to="/patient/carnet" class="btn-primary"><Icon name="book" class="h-4 w-4" /> Ouvrir mon carnet</RouterLink>
    </PageHeader>

    <SkeletonList v-if="loading" :rows="3" />

    <template v-else-if="data">
      <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
        <StatCard label="Traitements" :value="data.stats.traitements" icon="pill" tone="brand" />
        <StatCard label="En cours" :value="data.stats.traitements_en_cours" icon="activity" tone="sky" />
        <StatCard label="Consultations" :value="data.stats.consultations" icon="stethoscope" tone="violet" />
        <StatCard label="RDV à venir" :value="data.stats.rdv_a_venir" icon="calendar" tone="amber" />
      </div>

      <div class="mt-8 grid gap-6 lg:grid-cols-5">
        <!-- Prochain rendez-vous -->
        <div class="lg:col-span-2">
          <div v-if="data.prochain_rdv" class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-brand-600 to-ink-900 p-7 text-white shadow-xl shadow-brand-700/20">
            <div class="absolute -right-8 -top-8 h-36 w-36 animate-blob rounded-full bg-white/10 blur-xl" />
            <p class="relative flex items-center gap-2 text-xs font-bold uppercase tracking-widest text-brand-200">
              <Icon name="bell" class="h-4 w-4" /> Prochain rendez-vous
            </p>
            <div class="relative mt-5 flex items-center gap-5">
              <div class="flex h-20 w-20 flex-col items-center justify-center rounded-2xl bg-white text-ink-900">
                <span class="text-3xl font-extrabold leading-none">{{ dayNumber(data.prochain_rdv.date_heure) }}</span>
                <span class="text-xs font-bold uppercase text-brand-600">{{ monthShort(data.prochain_rdv.date_heure) }}</span>
              </div>
              <div>
                <p class="text-2xl font-extrabold">{{ fmtTime(data.prochain_rdv.date_heure) }}</p>
                <p class="text-sm text-brand-100">{{ relatif(data.prochain_rdv.date_heure) }}</p>
              </div>
            </div>
            <div class="relative mt-6 rounded-2xl bg-white/10 p-4 text-sm">
              <p class="font-bold">Dr {{ data.prochain_rdv.medecin.user.name }}</p>
              <p class="text-brand-100">{{ data.prochain_rdv.medecin.specialite }}</p>
              <p v-if="data.prochain_rdv.motif" class="mt-2 text-xs text-brand-100">{{ data.prochain_rdv.motif }}</p>
            </div>
            <p class="relative mt-4 flex items-center gap-2 text-xs text-brand-100"><Icon name="mail" class="h-4 w-4" /> Un rappel vous sera envoyé par mail.</p>
          </div>
          <EmptyState v-else icon="calendar" title="Aucun rendez-vous prévu" text="Votre médecin programmera votre prochain rendez-vous lors de votre suivi." />
        </div>

        <!-- Derniers traitements -->
        <div class="card lg:col-span-3">
          <div class="mb-5 flex items-center justify-between">
            <h2 class="text-lg font-extrabold">Derniers traitements</h2>
            <RouterLink to="/patient/carnet" class="text-sm font-bold text-brand-600 hover:underline">Tout voir</RouterLink>
          </div>
          <TransitionGroup v-if="data.derniers_traitements.length" name="list" tag="ul" class="space-y-3">
            <li v-for="t in data.derniers_traitements" :key="t.id" class="flex items-center gap-4 rounded-2xl bg-slate-50 p-4 transition hover:bg-brand-50">
              <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-white text-brand-600 shadow-sm"><Icon name="pill" class="h-5 w-5" /></span>
              <div class="min-w-0 flex-1">
                <p class="truncate font-bold">{{ t.intitule }}</p>
                <p class="truncate text-xs text-slate-500">{{ t.posologie || 'Posologie non précisée' }} · Dr {{ t.medecin.user.name }}</p>
              </div>
              <div class="text-right">
                <span class="rounded-full px-2.5 py-1 text-xs font-semibold" :class="traitementEnCours(t) ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-600'">
                  {{ traitementEnCours(t) ? 'En cours' : 'Terminé' }}
                </span>
                <p class="mt-1 text-xs text-slate-400">{{ fmtDate(t.date_debut) }}</p>
              </div>
            </li>
          </TransitionGroup>
          <EmptyState v-else icon="pill" title="Aucun traitement" text="Vos traitements apparaîtront ici après votre première consultation." />
        </div>
      </div>
    </template>
  </div>
</template>
