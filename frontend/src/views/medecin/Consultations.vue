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
    items.value = (await api.get('/medecin/consultations')).data
  } finally {
    loading.value = false
  }
})
</script>

<template>
  <div>
    <PageHeader title="Consultations" subtitle="Toutes les consultations que vous avez enregistrées" />

    <SkeletonList v-if="loading" />
    <div v-else-if="items.length" class="space-y-4">
      <RouterLink
        v-for="(c, i) in items"
        :key="c.id"
        v-reveal="i * 40"
        :to="`/medecin/patients/${c.patient_id}`"
        class="card flex flex-wrap gap-5"
      >
        <Avatar :name="c.patient.user.name" />
        <div class="min-w-0 flex-1">
          <div class="flex flex-wrap items-center justify-between gap-2">
            <h3 class="text-lg font-extrabold">{{ c.patient.user.name }}</h3>
            <span class="text-xs font-bold uppercase tracking-wide text-brand-600">{{ fmtDateTime(c.date_consultation) }}</span>
          </div>
          <p class="font-semibold text-slate-700">{{ c.motif }}</p>
          <p v-if="c.diagnostic" class="mt-1 text-sm text-slate-500">Diagnostic : {{ c.diagnostic }}</p>
        </div>
      </RouterLink>
    </div>
    <EmptyState v-else icon="stethoscope" title="Aucune consultation" text="Enregistrez une consultation depuis le carnet d'un patient." />
  </div>
</template>
