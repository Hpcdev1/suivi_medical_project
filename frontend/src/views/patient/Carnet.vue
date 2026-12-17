<script setup>
import { computed, onMounted, ref } from 'vue'
import api from '../../api'
import { age, fmtDate, fmtDateTime, traitementEnCours } from '../../utils'
import PageHeader from '../../components/PageHeader.vue'
import SkeletonList from '../../components/SkeletonList.vue'
import EmptyState from '../../components/EmptyState.vue'
import Icon from '../../components/Icon.vue'

const data = ref(null)
const loading = ref(true)
const filtre = ref('tous')
const imprimer = () => window.print()

onMounted(async () => {
  try {
    data.value = (await api.get('/patient/carnet')).data
  } finally {
    loading.value = false
  }
})

const traitements = computed(() => {
  if (!data.value) return []
  const l = data.value.traitements
  if (filtre.value === 'cours') return l.filter(traitementEnCours)
  if (filtre.value === 'termines') return l.filter((t) => !traitementEnCours(t))
  return l
})
</script>

<template>
  <div>
    <PageHeader title="Mon carnet de santé" subtitle="L'historique complet de vos traitements et soins">
      <button class="btn-ghost" @click="imprimer"><Icon name="file" class="h-4 w-4" /> Imprimer</button>
    </PageHeader>

    <SkeletonList v-if="loading" :rows="4" />

    <template v-else-if="data">
      <!-- Couverture du carnet -->
      <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-ink-900 to-ink-700 p-7 text-white shadow-xl" style="animation: fadeUp .6s both">
        <div class="absolute -right-10 -top-10 h-48 w-48 rounded-full bg-brand-500/20 blur-2xl" />
        <div class="relative flex flex-wrap items-start justify-between gap-6">
          <div>
            <p class="text-xs font-bold uppercase tracking-widest text-brand-300">Carnet n°</p>
            <p class="mt-1 font-mono text-2xl font-bold">{{ data.patient.numero_carnet }}</p>
            <p class="mt-4 text-lg font-bold">{{ data.patient.user.name }}</p>
            <p class="text-sm text-slate-300">
              <template v-if="data.patient.date_naissance">{{ age(data.patient.date_naissance) }} ans · né(e) le {{ fmtDate(data.patient.date_naissance) }}</template>
              <template v-else>Date de naissance non renseignée</template>
            </p>
          </div>
          <div class="grid grid-cols-2 gap-3 text-sm">
            <div class="rounded-2xl bg-white/10 px-4 py-3">
              <p class="text-xs text-slate-300">Groupe sanguin</p>
              <p class="flex items-center gap-1.5 font-extrabold"><Icon name="drop" class="h-4 w-4 text-rose-400" /> {{ data.patient.groupe_sanguin || '—' }}</p>
            </div>
            <div class="rounded-2xl bg-white/10 px-4 py-3">
              <p class="text-xs text-slate-300">Sexe</p>
              <p class="font-extrabold">{{ { F: 'Féminin', M: 'Masculin' }[data.patient.sexe] || '—' }}</p>
            </div>
          </div>
        </div>
        <div v-if="data.patient.allergies || data.patient.antecedents" class="relative mt-6 grid gap-3 border-t border-white/10 pt-5 text-sm sm:grid-cols-2">
          <p v-if="data.patient.allergies"><span class="font-bold text-amber-300">Allergies :</span> {{ data.patient.allergies }}</p>
          <p v-if="data.patient.antecedents"><span class="font-bold text-brand-300">Antécédents :</span> {{ data.patient.antecedents }}</p>
        </div>
      </div>

      <!-- Traitements -->
      <div class="mt-10 flex flex-wrap items-center justify-between gap-3">
        <h2 class="text-xl font-extrabold">Traitements reçus <span class="text-slate-400">({{ traitements.length }})</span></h2>
        <div class="flex rounded-xl bg-slate-100 p-1 text-xs font-bold">
          <button v-for="f in [['tous', 'Tous'], ['cours', 'En cours'], ['termines', 'Terminés']]" :key="f[0]" class="rounded-lg px-3.5 py-1.5 transition" :class="filtre === f[0] ? 'bg-white text-brand-700 shadow' : 'text-slate-500'" @click="filtre = f[0]">
            {{ f[1] }}
          </button>
        </div>
      </div>

      <TransitionGroup v-if="traitements.length" name="list" tag="ol" class="relative mt-6 space-y-5 border-l-2 border-brand-100 pl-6 sm:pl-8">
        <li v-for="t in traitements" :key="t.id" class="relative">
          <span class="absolute -left-[2.15rem] top-5 flex h-5 w-5 items-center justify-center rounded-full ring-4 ring-slate-50 sm:-left-[2.65rem]" :class="traitementEnCours(t) ? 'bg-brand-500' : 'bg-slate-300'">
            <span v-if="traitementEnCours(t)" class="absolute inline-flex h-full w-full animate-ping rounded-full bg-brand-400 opacity-60" />
          </span>
          <div class="card">
            <div class="flex flex-wrap items-start justify-between gap-3">
              <div>
                <h3 class="text-lg font-extrabold">{{ t.intitule }}</h3>
                <p class="text-xs text-slate-500">Prescrit par Dr {{ t.medecin.user.name }} · {{ t.medecin.specialite }}</p>
              </div>
              <span class="rounded-full px-3 py-1 text-xs font-bold" :class="traitementEnCours(t) ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600'">
                {{ traitementEnCours(t) ? 'En cours' : 'Terminé' }}
              </span>
            </div>
            <p v-if="t.description" class="mt-3 text-sm leading-relaxed text-slate-600">{{ t.description }}</p>
            <div class="mt-4 grid gap-3 text-sm sm:grid-cols-3">
              <div class="rounded-xl bg-slate-50 p-3"><p class="text-xs font-semibold text-slate-400">Posologie</p><p class="font-semibold">{{ t.posologie || '—' }}</p></div>
              <div class="rounded-xl bg-slate-50 p-3"><p class="text-xs font-semibold text-slate-400">Période</p><p class="font-semibold">{{ fmtDate(t.date_debut) }}<template v-if="t.date_fin"> → {{ fmtDate(t.date_fin) }}</template></p></div>
              <div class="rounded-xl p-3" :class="t.prochain_rdv ? 'bg-brand-50' : 'bg-slate-50'">
                <p class="text-xs font-semibold" :class="t.prochain_rdv ? 'text-brand-700' : 'text-slate-400'">Prochain rendez-vous</p>
                <p class="font-semibold">{{ t.prochain_rdv ? fmtDateTime(t.prochain_rdv) : '—' }}</p>
              </div>
            </div>
          </div>
        </li>
      </TransitionGroup>
      <div v-else class="mt-6"><EmptyState icon="pill" title="Aucun traitement à afficher" text="Les traitements prescrits par votre médecin seront listés ici avec leurs dates." /></div>

      <!-- Consultations -->
      <h2 class="mt-12 text-xl font-extrabold">Consultations <span class="text-slate-400">({{ data.consultations.length }})</span></h2>
      <div v-if="data.consultations.length" class="mt-5 grid gap-4 md:grid-cols-2">
        <div v-for="(c, i) in data.consultations" :key="c.id" v-reveal="i * 60" class="card">
          <p class="text-xs font-bold uppercase tracking-wide text-brand-600">{{ fmtDateTime(c.date_consultation) }}</p>
          <h3 class="mt-1 font-extrabold">{{ c.motif }}</h3>
          <p v-if="c.diagnostic" class="mt-2 text-sm"><span class="font-semibold">Diagnostic :</span> {{ c.diagnostic }}</p>
          <p v-if="c.notes" class="mt-1 text-sm text-slate-500">{{ c.notes }}</p>
          <p class="mt-3 text-xs text-slate-400">Dr {{ c.medecin.user.name }}</p>
        </div>
      </div>
      <div v-else class="mt-5"><EmptyState icon="stethoscope" title="Aucune consultation enregistrée" /></div>
    </template>
  </div>
</template>
