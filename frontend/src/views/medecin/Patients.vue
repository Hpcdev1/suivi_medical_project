<script setup>
import { onMounted, ref, watch } from 'vue'
import api from '../../api'
import { age, fmtDate } from '../../utils'
import PageHeader from '../../components/PageHeader.vue'
import SkeletonList from '../../components/SkeletonList.vue'
import EmptyState from '../../components/EmptyState.vue'
import Avatar from '../../components/Avatar.vue'
import Icon from '../../components/Icon.vue'

const patients = ref([])
const meta = ref(null)
const loading = ref(true)
const q = ref('')
const page = ref(1)

async function load() {
  loading.value = true
  try {
    const { data } = await api.get('/medecin/patients', { params: { q: q.value, page: page.value } })
    patients.value = data.data
    meta.value = data
  } finally {
    loading.value = false
  }
}

let timer
watch(q, () => {
  clearTimeout(timer)
  timer = setTimeout(() => { page.value = 1; load() }, 350) // recherche différée
})

onMounted(load)
const go = (p) => { page.value = p; load() }
</script>

<template>
  <div>
    <PageHeader title="Patients" subtitle="Accédez au carnet de chaque patient" />

    <div class="relative mb-6 max-w-md">
      <Icon name="search" class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" />
      <input v-model="q" class="input !pl-12" placeholder="Rechercher par nom, e-mail ou n° de carnet…" />
    </div>

    <SkeletonList v-if="loading && !patients.length" :rows="5" />

    <template v-else-if="patients.length">
      <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
        <RouterLink
          v-for="(p, i) in patients"
          :key="p.id"
          v-reveal="(i % 6) * 50"
          :to="`/medecin/patients/${p.id}`"
          class="card group flex flex-col"
        >
          <div class="flex items-center gap-4">
            <Avatar :name="p.user.name" />
            <div class="min-w-0">
              <p class="truncate font-extrabold group-hover:text-brand-600">{{ p.user.name }}</p>
              <p class="truncate font-mono text-xs text-slate-400">{{ p.numero_carnet }}</p>
            </div>
          </div>
          <div class="mt-4 flex flex-wrap gap-2 text-xs font-semibold">
            <span v-if="p.date_naissance" class="rounded-full bg-slate-100 px-2.5 py-1 text-slate-600">{{ age(p.date_naissance) }} ans</span>
            <span v-if="p.groupe_sanguin" class="rounded-full bg-rose-50 px-2.5 py-1 text-rose-600">{{ p.groupe_sanguin }}</span>
            <span class="rounded-full bg-brand-50 px-2.5 py-1 text-brand-700">{{ p.traitements_count }} traitement(s)</span>
          </div>
          <p class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3 text-xs text-slate-400">
            Inscrit le {{ fmtDate(p.created_at) }}
            <Icon name="arrow" class="h-4 w-4 transition group-hover:translate-x-1 group-hover:text-brand-600" />
          </p>
        </RouterLink>
      </div>

      <div v-if="meta && meta.last_page > 1" class="mt-8 flex items-center justify-center gap-2">
        <button class="btn-ghost !px-4" :disabled="meta.current_page === 1" @click="go(meta.current_page - 1)">Précédent</button>
        <span class="px-3 text-sm font-semibold text-slate-500">{{ meta.current_page }} / {{ meta.last_page }}</span>
        <button class="btn-ghost !px-4" :disabled="meta.current_page === meta.last_page" @click="go(meta.current_page + 1)">Suivant</button>
      </div>
    </template>

    <EmptyState v-else icon="users" title="Aucun patient trouvé" text="Modifiez votre recherche ou attendez de nouvelles inscriptions." />
  </div>
</template>
