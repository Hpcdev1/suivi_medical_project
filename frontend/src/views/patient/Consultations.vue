<script setup>
import { onMounted, ref } from 'vue'
import api from '../../api'
import { fmtDateTime } from '../../utils'
import PageHeader from '../../components/PageHeader.vue'
import SkeletonList from '../../components/SkeletonList.vue'
import EmptyState from '../../components/EmptyState.vue'
import Avatar from '../../components/Avatar.vue'

const items = ref([])
const loading = ref(true)

onMounted(async () => {
  try {
    items.value = (await api.get('/patient/consultations')).data
  } finally {
    loading.value = false
  }
})
</script>

<template>
  <div>
    <PageHeader title="Mes consultations" subtitle="Historique de vos visites médicales" />

    <SkeletonList v-if="loading" />
    <div v-else-if="items.length" class="space-y-4">
      <div v-for="(c, i) in items" :key="c.id" v-reveal="i * 50" class="card flex flex-wrap gap-5">
        <Avatar :name="c.medecin.user.name" />
        <div class="min-w-0 flex-1">
          <div class="flex flex-wrap items-center justify-between gap-2">
            <h3 class="text-lg font-extrabold">{{ c.motif }}</h3>
            <span class="text-xs font-bold uppercase tracking-wide text-brand-600">{{ fmtDateTime(c.date_consultation) }}</span>
          </div>
          <p class="text-sm text-slate-500">Dr {{ c.medecin.user.name }} · {{ c.medecin.specialite }}</p>
          <div v-if="c.diagnostic || c.notes" class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
            <div v-if="c.diagnostic" class="rounded-xl bg-slate-50 p-3"><p class="text-xs font-semibold text-slate-400">Diagnostic</p><p class="font-semibold">{{ c.diagnostic }}</p></div>
            <div v-if="c.notes" class="rounded-xl bg-slate-50 p-3"><p class="text-xs font-semibold text-slate-400">Notes du médecin</p><p>{{ c.notes }}</p></div>
          </div>
        </div>
      </div>
    </div>
    <EmptyState v-else icon="stethoscope" title="Aucune consultation" text="Vos consultations seront enregistrées par votre médecin." />
  </div>
</template>
