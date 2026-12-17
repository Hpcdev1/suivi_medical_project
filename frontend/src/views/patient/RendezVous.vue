<script setup>
import { computed, onMounted, ref } from 'vue'
import api from '../../api'
import { dayNumber, monthShort, fmtTime, relatif } from '../../utils'
import PageHeader from '../../components/PageHeader.vue'
import SkeletonList from '../../components/SkeletonList.vue'
import EmptyState from '../../components/EmptyState.vue'
import StatusBadge from '../../components/StatusBadge.vue'

const rdvs = ref([])
const loading = ref(true)
const onglet = ref('avenir')

onMounted(async () => {
  try {
    rdvs.value = (await api.get('/patient/rendez-vous')).data
  } finally {
    loading.value = false
  }
})

const isFuture = (r) => new Date(r.date_heure) >= new Date() && ['planifie', 'confirme'].includes(r.statut)
const liste = computed(() =>
  onglet.value === 'avenir'
    ? rdvs.value.filter(isFuture).sort((a, b) => new Date(a.date_heure) - new Date(b.date_heure))
    : rdvs.value.filter((r) => !isFuture(r)),
)
</script>

<template>
  <div>
    <PageHeader title="Mes rendez-vous" subtitle="Un rappel vous est envoyé par mail quelques jours avant chaque rendez-vous" />

    <div class="mb-6 inline-flex rounded-xl bg-slate-100 p-1 text-sm font-bold">
      <button class="rounded-lg px-5 py-2 transition" :class="onglet === 'avenir' ? 'bg-white text-brand-700 shadow' : 'text-slate-500'" @click="onglet = 'avenir'">À venir</button>
      <button class="rounded-lg px-5 py-2 transition" :class="onglet === 'passes' ? 'bg-white text-brand-700 shadow' : 'text-slate-500'" @click="onglet = 'passes'">Historique</button>
    </div>

    <SkeletonList v-if="loading" />
    <TransitionGroup v-else-if="liste.length" name="list" tag="ul" class="space-y-4">
      <li v-for="r in liste" :key="r.id" class="card flex flex-wrap items-center gap-5">
        <div class="flex h-20 w-20 shrink-0 flex-col items-center justify-center rounded-2xl bg-gradient-to-br from-brand-500 to-brand-700 text-white shadow-lg shadow-brand-600/25">
          <span class="text-3xl font-extrabold leading-none">{{ dayNumber(r.date_heure) }}</span>
          <span class="text-xs font-bold uppercase">{{ monthShort(r.date_heure) }}</span>
        </div>
        <div class="min-w-0 flex-1">
          <p class="text-lg font-extrabold">{{ fmtTime(r.date_heure) }} · Dr {{ r.medecin.user.name }}</p>
          <p class="text-sm text-slate-500">{{ r.medecin.specialite }}<template v-if="r.motif"> — {{ r.motif }}</template></p>
        </div>
        <div class="text-right">
          <StatusBadge :statut="r.statut" />
          <p v-if="onglet === 'avenir'" class="mt-2 text-sm font-bold text-brand-600">{{ relatif(r.date_heure) }}</p>
        </div>
      </li>
    </TransitionGroup>
    <EmptyState v-else icon="calendar" :title="onglet === 'avenir' ? 'Aucun rendez-vous à venir' : 'Aucun historique'" text="Les rendez-vous programmés par votre médecin apparaîtront ici." />
  </div>
</template>
