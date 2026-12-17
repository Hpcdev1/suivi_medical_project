<script setup>
import { onMounted, ref } from 'vue'
import api from '../../api'
import { auth } from '../../auth'
import { dayNumber, monthShort, fmtTime, relatif } from '../../utils'
import PageHeader from '../../components/PageHeader.vue'
import StatCard from '../../components/StatCard.vue'
import SkeletonList from '../../components/SkeletonList.vue'
import EmptyState from '../../components/EmptyState.vue'
import Avatar from '../../components/Avatar.vue'
import StatusBadge from '../../components/StatusBadge.vue'
import Icon from '../../components/Icon.vue'

const data = ref(null)
const loading = ref(true)

onMounted(async () => {
  try {
    data.value = (await api.get('/medecin/dashboard')).data
  } finally {
    loading.value = false
  }
})
</script>

<template>
  <div>
    <PageHeader :title="`Bonjour Dr ${auth.state.user?.name?.split(' ').slice(-1)[0]}`" subtitle="Votre activité du jour en un coup d'œil">
      <RouterLink to="/medecin/rendez-vous" class="btn-ghost"><Icon name="calendar" class="h-4 w-4" /> Agenda</RouterLink>
      <RouterLink to="/medecin/patients" class="btn-primary"><Icon name="users" class="h-4 w-4" /> Mes patients</RouterLink>
    </PageHeader>

    <SkeletonList v-if="loading" :rows="3" />

    <template v-else-if="data">
      <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
        <StatCard label="Patients" :value="data.stats.patients" icon="users" tone="brand" />
        <StatCard label="RDV aujourd'hui" :value="data.stats.rdv_aujourdhui" icon="clock" tone="amber" />
        <StatCard label="RDV à venir" :value="data.stats.rdv_a_venir" icon="calendar" tone="sky" />
        <StatCard label="Traitements prescrits" :value="data.stats.traitements" icon="pill" tone="violet" />
      </div>

      <div class="mt-8 grid gap-6 lg:grid-cols-5">
        <div class="card lg:col-span-3">
          <div class="mb-5 flex items-center justify-between">
            <h2 class="text-lg font-extrabold">Prochains rendez-vous</h2>
            <RouterLink to="/medecin/rendez-vous" class="text-sm font-bold text-brand-600 hover:underline">Voir l'agenda</RouterLink>
          </div>
          <TransitionGroup v-if="data.prochains_rdv.length" name="list" tag="ul" class="space-y-3">
            <li v-for="r in data.prochains_rdv" :key="r.id">
              <RouterLink :to="`/medecin/patients/${r.patient_id}`" class="flex items-center gap-4 rounded-2xl bg-slate-50 p-3.5 transition hover:bg-brand-50">
                <div class="flex h-14 w-14 shrink-0 flex-col items-center justify-center rounded-xl bg-white shadow-sm">
                  <span class="text-xl font-extrabold leading-none text-ink-900">{{ dayNumber(r.date_heure) }}</span>
                  <span class="text-[10px] font-bold uppercase text-brand-600">{{ monthShort(r.date_heure) }}</span>
                </div>
                <div class="min-w-0 flex-1">
                  <p class="truncate font-bold">{{ r.patient.user.name }}</p>
                  <p class="truncate text-xs text-slate-500">{{ fmtTime(r.date_heure) }} · {{ r.motif || 'Consultation' }}</p>
                </div>
                <div class="text-right">
                  <StatusBadge :statut="r.statut" />
                  <p class="mt-1 text-xs font-semibold text-slate-400">{{ relatif(r.date_heure) }}</p>
                </div>
              </RouterLink>
            </li>
          </TransitionGroup>
          <EmptyState v-else icon="calendar" title="Aucun rendez-vous à venir" />
        </div>

        <div class="card lg:col-span-2">
          <h2 class="mb-5 text-lg font-extrabold">Patients récents</h2>
          <ul v-if="data.patients_recents.length" class="space-y-3">
            <li v-for="p in data.patients_recents" :key="p.id">
              <RouterLink :to="`/medecin/patients/${p.id}`" class="flex items-center gap-3 rounded-2xl p-2 transition hover:bg-slate-50">
                <Avatar :name="p.user.name" size="sm" />
                <div class="min-w-0 flex-1">
                  <p class="truncate text-sm font-bold">{{ p.user.name }}</p>
                  <p class="truncate font-mono text-xs text-slate-400">{{ p.numero_carnet }}</p>
                </div>
                <Icon name="arrow" class="h-4 w-4 text-slate-300" />
              </RouterLink>
            </li>
          </ul>
          <EmptyState v-else icon="users" title="Aucun patient" />
        </div>
      </div>
    </template>
  </div>
</template>
