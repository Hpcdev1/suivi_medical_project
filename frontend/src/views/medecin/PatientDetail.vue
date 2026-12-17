<script setup>
import { onMounted, reactive, ref } from 'vue'
import api, { parseError } from '../../api'
import { notify } from '../../toast'
import { age, fmtDate, fmtDateTime, traitementEnCours, todayISO } from '../../utils'
import SkeletonList from '../../components/SkeletonList.vue'
import EmptyState from '../../components/EmptyState.vue'
import Avatar from '../../components/Avatar.vue'
import Modal from '../../components/Modal.vue'
import StatusBadge from '../../components/StatusBadge.vue'
import Icon from '../../components/Icon.vue'

const props = defineProps({ id: [String, Number] })

const data = ref(null)
const loading = ref(true)
const onglet = ref('traitements')
const modal = ref(null) // 'traitement' | 'consultation' | null
const saving = ref(false)
const errors = ref({})

const tForm = reactive({ intitule: '', description: '', posologie: '', date_debut: todayISO(), date_fin: '', prochain_rdv: '' })
const cForm = reactive({ date_consultation: '', motif: '', diagnostic: '', notes: '' })

const nowLocal = () => {
  const d = new Date(Date.now() - new Date().getTimezoneOffset() * 60000)
  return d.toISOString().slice(0, 16)
}

async function load() {
  data.value = (await api.get(`/medecin/patients/${props.id}`)).data
  loading.value = false
}
onMounted(load)

function ouvrir(type) {
  errors.value = {}
  if (type === 'traitement') Object.assign(tForm, { intitule: '', description: '', posologie: '', date_debut: todayISO(), date_fin: '', prochain_rdv: '' })
  else Object.assign(cForm, { date_consultation: nowLocal(), motif: '', diagnostic: '', notes: '' })
  modal.value = type
}

const clean = (o) => Object.fromEntries(Object.entries(o).filter(([, v]) => v !== ''))

async function enregistrer() {
  saving.value = true
  errors.value = {}
  const isT = modal.value === 'traitement'
  try {
    await api.post(`/medecin/patients/${props.id}/${isT ? 'traitements' : 'consultations'}`, clean(isT ? tForm : cForm))
    notify(isT ? 'Traitement ajouté au carnet' : 'Consultation enregistrée')
    modal.value = null
    await load()
  } catch (e) {
    const err = parseError(e)
    errors.value = err.errors
    if (!Object.keys(err.errors).length) notify(err.message, 'error')
  } finally {
    saving.value = false
  }
}
</script>

<template>
  <div>
    <RouterLink to="/medecin/patients" class="mb-5 inline-flex items-center gap-2 text-sm font-semibold text-slate-500 hover:text-ink-900">
      <Icon name="back" class="h-4 w-4" /> Retour aux patients
    </RouterLink>

    <SkeletonList v-if="loading" :rows="4" />

    <template v-else-if="data">
      <!-- En-tête patient -->
      <div class="card flex flex-wrap items-center gap-5" style="animation: fadeUp .6s both">
        <Avatar :name="data.patient.user.name" size="lg" />
        <div class="min-w-0 flex-1">
          <h1 class="text-2xl font-extrabold">{{ data.patient.user.name }}</h1>
          <p class="font-mono text-sm text-slate-400">{{ data.patient.numero_carnet }}</p>
          <div class="mt-3 flex flex-wrap gap-2 text-xs font-semibold">
            <span v-if="data.patient.date_naissance" class="rounded-full bg-slate-100 px-3 py-1">{{ age(data.patient.date_naissance) }} ans</span>
            <span v-if="data.patient.groupe_sanguin" class="rounded-full bg-rose-50 px-3 py-1 text-rose-600">{{ data.patient.groupe_sanguin }}</span>
            <span class="flex items-center gap-1 rounded-full bg-slate-100 px-3 py-1"><Icon name="mail" class="h-3.5 w-3.5" /> {{ data.patient.user.email }}</span>
            <span v-if="data.patient.user.phone" class="flex items-center gap-1 rounded-full bg-slate-100 px-3 py-1"><Icon name="phone" class="h-3.5 w-3.5" /> {{ data.patient.user.phone }}</span>
          </div>
        </div>
        <div class="flex flex-wrap gap-3">
          <button class="btn-ghost" @click="ouvrir('consultation')"><Icon name="stethoscope" class="h-4 w-4" /> Consultation</button>
          <button class="btn-primary" @click="ouvrir('traitement')"><Icon name="plus" class="h-4 w-4" /> Ajouter un traitement</button>
        </div>
      </div>

      <div v-if="data.patient.allergies || data.patient.antecedents" class="mt-5 grid gap-4 md:grid-cols-2">
        <div v-if="data.patient.allergies" class="rounded-2xl bg-amber-50 p-4 text-sm ring-1 ring-amber-100"><p class="font-bold text-amber-700">⚠ Allergies</p><p class="mt-1 text-amber-900">{{ data.patient.allergies }}</p></div>
        <div v-if="data.patient.antecedents" class="rounded-2xl bg-sky-50 p-4 text-sm ring-1 ring-sky-100"><p class="font-bold text-sky-700">Antécédents</p><p class="mt-1 text-sky-900">{{ data.patient.antecedents }}</p></div>
      </div>

      <!-- Onglets -->
      <div class="mt-8 inline-flex rounded-xl bg-slate-100 p-1 text-sm font-bold">
        <button v-for="o in [['traitements', 'Traitements', data.traitements.length], ['consultations', 'Consultations', data.consultations.length], ['rdv', 'Rendez-vous', data.rendez_vous.length]]" :key="o[0]" class="rounded-lg px-4 py-2 transition" :class="onglet === o[0] ? 'bg-white text-brand-700 shadow' : 'text-slate-500'" @click="onglet = o[0]">
          {{ o[1] }} <span class="ml-1 text-xs opacity-60">{{ o[2] }}</span>
        </button>
      </div>

      <div class="mt-6">
        <Transition name="page" mode="out-in">
          <div v-if="onglet === 'traitements'" key="t">
            <TransitionGroup v-if="data.traitements.length" name="list" tag="ul" class="space-y-4">
              <li v-for="t in data.traitements" :key="t.id" class="card">
                <div class="flex flex-wrap items-start justify-between gap-3">
                  <div>
                    <h3 class="text-lg font-extrabold">{{ t.intitule }}</h3>
                    <p class="text-xs text-slate-500">Dr {{ t.medecin.user.name }}</p>
                  </div>
                  <span class="rounded-full px-3 py-1 text-xs font-bold" :class="traitementEnCours(t) ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600'">{{ traitementEnCours(t) ? 'En cours' : 'Terminé' }}</span>
                </div>
                <p v-if="t.description" class="mt-2 text-sm text-slate-600">{{ t.description }}</p>
                <div class="mt-3 grid gap-3 text-sm sm:grid-cols-3">
                  <div class="rounded-xl bg-slate-50 p-3"><p class="text-xs font-semibold text-slate-400">Posologie</p><p class="font-semibold">{{ t.posologie || '—' }}</p></div>
                  <div class="rounded-xl bg-slate-50 p-3"><p class="text-xs font-semibold text-slate-400">Période</p><p class="font-semibold">{{ fmtDate(t.date_debut) }}<template v-if="t.date_fin"> → {{ fmtDate(t.date_fin) }}</template></p></div>
                  <div class="rounded-xl p-3" :class="t.prochain_rdv ? 'bg-brand-50' : 'bg-slate-50'"><p class="text-xs font-semibold text-slate-400">Prochain RDV</p><p class="font-semibold">{{ t.prochain_rdv ? fmtDateTime(t.prochain_rdv) : '—' }}</p></div>
                </div>
              </li>
            </TransitionGroup>
            <EmptyState v-else icon="pill" title="Aucun traitement" text="Ajoutez le premier traitement au carnet de ce patient.">
              <button class="btn-primary" @click="ouvrir('traitement')"><Icon name="plus" class="h-4 w-4" /> Ajouter un traitement</button>
            </EmptyState>
          </div>

          <div v-else-if="onglet === 'consultations'" key="c">
            <ul v-if="data.consultations.length" class="space-y-4">
              <li v-for="c in data.consultations" :key="c.id" class="card">
                <p class="text-xs font-bold uppercase tracking-wide text-brand-600">{{ fmtDateTime(c.date_consultation) }}</p>
                <h3 class="mt-1 font-extrabold">{{ c.motif }}</h3>
                <p v-if="c.diagnostic" class="mt-2 text-sm"><span class="font-semibold">Diagnostic :</span> {{ c.diagnostic }}</p>
                <p v-if="c.notes" class="mt-1 text-sm text-slate-500">{{ c.notes }}</p>
                <p class="mt-2 text-xs text-slate-400">Dr {{ c.medecin.user.name }}</p>
              </li>
            </ul>
            <EmptyState v-else icon="stethoscope" title="Aucune consultation" />
          </div>

          <div v-else key="r">
            <ul v-if="data.rendez_vous.length" class="space-y-3">
              <li v-for="r in data.rendez_vous" :key="r.id" class="card flex flex-wrap items-center justify-between gap-3 !p-4">
                <div><p class="font-bold">{{ fmtDateTime(r.date_heure) }}</p><p class="text-sm text-slate-500">{{ r.motif || 'Consultation' }} · Dr {{ r.medecin.user.name }}</p></div>
                <StatusBadge :statut="r.statut" />
              </li>
            </ul>
            <EmptyState v-else icon="calendar" title="Aucun rendez-vous" />
          </div>
        </Transition>
      </div>
    </template>

    <!-- Modale traitement -->
    <Modal v-if="modal === 'traitement'" title="Nouveau traitement" @close="modal = null">
      <form class="space-y-4" @submit.prevent="enregistrer">
        <div>
          <label class="label">Traitement / soin *</label>
          <input v-model="tForm.intitule" class="input" placeholder="Ex : Amoxicilline 500 mg" required />
          <p v-if="errors.intitule" class="error-text">{{ errors.intitule[0] }}</p>
        </div>
        <div>
          <label class="label">Description</label>
          <textarea v-model="tForm.description" rows="2" class="input" placeholder="Indications, précautions…" />
        </div>
        <div>
          <label class="label">Posologie</label>
          <input v-model="tForm.posologie" class="input" placeholder="1 comprimé matin et soir pendant 7 jours" />
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
          <div>
            <label class="label">Date de début *</label>
            <input v-model="tForm.date_debut" type="date" class="input" required />
            <p v-if="errors.date_debut" class="error-text">{{ errors.date_debut[0] }}</p>
          </div>
          <div>
            <label class="label">Date de fin</label>
            <input v-model="tForm.date_fin" type="date" class="input" :min="tForm.date_debut" />
            <p v-if="errors.date_fin" class="error-text">{{ errors.date_fin[0] }}</p>
          </div>
        </div>
        <div class="rounded-2xl bg-brand-50 p-4">
          <label class="label !text-brand-700">Prochain rendez-vous (optionnel)</label>
          <input v-model="tForm.prochain_rdv" type="datetime-local" class="input" :min="nowLocal()" />
          <p v-if="errors.prochain_rdv" class="error-text">{{ errors.prochain_rdv[0] }}</p>
          <p class="mt-2 flex items-center gap-1.5 text-xs text-brand-700"><Icon name="bell" class="h-4 w-4" /> Il sera ajouté à l'agenda et un rappel sera envoyé par mail au patient et à vous-même.</p>
        </div>
        <div class="flex justify-end gap-3 pt-2">
          <button type="button" class="btn-ghost" @click="modal = null">Annuler</button>
          <button class="btn-primary" :disabled="saving">{{ saving ? 'Enregistrement…' : 'Ajouter au carnet' }}</button>
        </div>
      </form>
    </Modal>

    <!-- Modale consultation -->
    <Modal v-if="modal === 'consultation'" title="Nouvelle consultation" @close="modal = null">
      <form class="space-y-4" @submit.prevent="enregistrer">
        <div class="grid gap-4 sm:grid-cols-2">
          <div>
            <label class="label">Date et heure *</label>
            <input v-model="cForm.date_consultation" type="datetime-local" class="input" required />
          </div>
          <div>
            <label class="label">Motif *</label>
            <input v-model="cForm.motif" class="input" placeholder="Fièvre, contrôle…" required />
            <p v-if="errors.motif" class="error-text">{{ errors.motif[0] }}</p>
          </div>
        </div>
        <div>
          <label class="label">Diagnostic</label>
          <textarea v-model="cForm.diagnostic" rows="2" class="input" />
        </div>
        <div>
          <label class="label">Notes</label>
          <textarea v-model="cForm.notes" rows="3" class="input" />
        </div>
        <div class="flex justify-end gap-3 pt-2">
          <button type="button" class="btn-ghost" @click="modal = null">Annuler</button>
          <button class="btn-primary" :disabled="saving">{{ saving ? 'Enregistrement…' : 'Enregistrer' }}</button>
        </div>
      </form>
    </Modal>
  </div>
</template>
