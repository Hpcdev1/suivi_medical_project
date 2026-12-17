<script setup>
import { onMounted, reactive, ref, watch } from 'vue'
import api, { parseError } from '../../api'
import { notify } from '../../toast'
import { dayNumber, monthShort, fmtTime, relatif } from '../../utils'
import PageHeader from '../../components/PageHeader.vue'
import SkeletonList from '../../components/SkeletonList.vue'
import EmptyState from '../../components/EmptyState.vue'
import StatusBadge from '../../components/StatusBadge.vue'
import Modal from '../../components/Modal.vue'
import Icon from '../../components/Icon.vue'

const rdvs = ref([])
const patients = ref([])
const loading = ref(true)
const filtre = ref('a_venir')
const modal = ref(false)
const saving = ref(false)
const errors = ref({})
const form = reactive({ patient_id: '', date_heure: '', motif: '' })

const nowLocal = () => new Date(Date.now() - new Date().getTimezoneOffset() * 60000).toISOString().slice(0, 16)

async function load() {
  loading.value = true
  try {
    rdvs.value = (await api.get('/medecin/rendez-vous', { params: { filtre: filtre.value } })).data
  } finally {
    loading.value = false
  }
}
watch(filtre, load)
onMounted(load)

async function ouvrir() {
  Object.assign(form, { patient_id: '', date_heure: '', motif: '' })
  errors.value = {}
  modal.value = true
  if (!patients.value.length) patients.value = (await api.get('/medecin/patients', { params: { all: 1 } })).data
}

async function creer() {
  saving.value = true
  errors.value = {}
  try {
    await api.post('/medecin/rendez-vous', form)
    notify('Rendez-vous planifié')
    modal.value = false
    await load()
  } catch (e) {
    const err = parseError(e)
    errors.value = err.errors
    if (!Object.keys(err.errors).length) notify(err.message, 'error')
  } finally {
    saving.value = false
  }
}

async function changerStatut(r, statut) {
  try {
    await api.patch(`/medecin/rendez-vous/${r.id}`, { statut })
    notify('Statut mis à jour')
    await load()
  } catch (e) {
    notify(parseError(e).message, 'error')
  }
}
</script>

<template>
  <div>
    <PageHeader title="Rendez-vous" subtitle="Votre agenda — des rappels partent automatiquement par mail">
      <button class="btn-primary" @click="ouvrir"><Icon name="plus" class="h-4 w-4" /> Nouveau rendez-vous</button>
    </PageHeader>

    <div class="mb-6 inline-flex rounded-xl bg-slate-100 p-1 text-sm font-bold">
      <button v-for="f in [['a_venir', 'À venir'], ['passes', 'Passés'], ['tous', 'Tous']]" :key="f[0]" class="rounded-lg px-5 py-2 transition" :class="filtre === f[0] ? 'bg-white text-brand-700 shadow' : 'text-slate-500'" @click="filtre = f[0]">
        {{ f[1] }}
      </button>
    </div>

    <SkeletonList v-if="loading && !rdvs.length" />
    <TransitionGroup v-else-if="rdvs.length" name="list" tag="ul" class="space-y-4">
      <li v-for="r in rdvs" :key="r.id" class="card flex flex-wrap items-center gap-5">
        <div class="flex h-20 w-20 shrink-0 flex-col items-center justify-center rounded-2xl bg-gradient-to-br from-brand-500 to-brand-700 text-white shadow-lg shadow-brand-600/25">
          <span class="text-3xl font-extrabold leading-none">{{ dayNumber(r.date_heure) }}</span>
          <span class="text-xs font-bold uppercase">{{ monthShort(r.date_heure) }}</span>
        </div>
        <div class="min-w-0 flex-1">
          <RouterLink :to="`/medecin/patients/${r.patient_id}`" class="text-lg font-extrabold hover:text-brand-600">{{ r.patient.user.name }}</RouterLink>
          <p class="text-sm text-slate-500">{{ fmtTime(r.date_heure) }} · {{ r.motif || 'Consultation' }}</p>
          <p v-if="r.rappel_patient_envoye_at" class="mt-1 flex items-center gap-1 text-xs font-semibold text-emerald-600"><Icon name="mail" class="h-3.5 w-3.5" /> Rappel envoyé</p>
        </div>
        <div class="flex flex-col items-end gap-2">
          <StatusBadge :statut="r.statut" />
          <p v-if="filtre !== 'passes'" class="text-sm font-bold text-brand-600">{{ relatif(r.date_heure) }}</p>
          <div v-if="['planifie', 'confirme'].includes(r.statut)" class="flex gap-2">
            <button v-if="r.statut === 'planifie'" class="rounded-lg bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700 transition hover:bg-emerald-100" @click="changerStatut(r, 'confirme')">Confirmer</button>
            <button class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-bold text-slate-600 transition hover:bg-slate-200" @click="changerStatut(r, 'termine')">Terminer</button>
            <button class="rounded-lg bg-rose-50 px-3 py-1.5 text-xs font-bold text-rose-600 transition hover:bg-rose-100" @click="changerStatut(r, 'annule')">Annuler</button>
          </div>
        </div>
      </li>
    </TransitionGroup>
    <EmptyState v-else icon="calendar" title="Aucun rendez-vous" text="Planifiez un rendez-vous ou ajoutez un traitement avec prochain rendez-vous." />

    <Modal v-if="modal" title="Nouveau rendez-vous" @close="modal = false">
      <form class="space-y-4" @submit.prevent="creer">
        <div>
          <label class="label">Patient *</label>
          <select v-model="form.patient_id" class="input" required>
            <option value="" disabled>Choisir un patient…</option>
            <option v-for="p in patients" :key="p.id" :value="p.id">{{ p.user.name }} — {{ p.numero_carnet }}</option>
          </select>
          <p v-if="errors.patient_id" class="error-text">{{ errors.patient_id[0] }}</p>
        </div>
        <div>
          <label class="label">Date et heure *</label>
          <input v-model="form.date_heure" type="datetime-local" class="input" :min="nowLocal()" required />
          <p v-if="errors.date_heure" class="error-text">{{ errors.date_heure[0] }}</p>
        </div>
        <div>
          <label class="label">Motif</label>
          <input v-model="form.motif" class="input" placeholder="Contrôle, suivi de traitement…" />
        </div>
        <div class="flex justify-end gap-3 pt-2">
          <button type="button" class="btn-ghost" @click="modal = false">Annuler</button>
          <button class="btn-primary" :disabled="saving">{{ saving ? 'Planification…' : 'Planifier' }}</button>
        </div>
      </form>
    </Modal>
  </div>
</template>
