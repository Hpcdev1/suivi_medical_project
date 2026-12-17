<script setup>
import { computed, reactive, ref } from 'vue'
import api, { parseError } from '../api'
import { auth } from '../auth'
import { notify } from '../toast'
import PageHeader from '../components/PageHeader.vue'
import Avatar from '../components/Avatar.vue'

const user = auth.state.user
const isPatient = computed(() => user.role === 'patient')
const p = user.patient || {}

const form = reactive({
  name: user.name || '',
  phone: user.phone || '',
  date_naissance: p.date_naissance || '',
  sexe: p.sexe || '',
  groupe_sanguin: p.groupe_sanguin || '',
  adresse: p.adresse || '',
  allergies: p.allergies || '',
  antecedents: p.antecedents || '',
  specialite: user.medecin?.specialite || '',
})
const saving = ref(false)
const errors = ref({})

async function save() {
  saving.value = true
  errors.value = {}
  try {
    const { data } = await api.put('/profil', form)
    auth.setUser(data)
    notify('Profil mis à jour')
  } catch (e) {
    const err = parseError(e)
    errors.value = err.errors
    notify(err.message, 'error')
  } finally {
    saving.value = false
  }
}
</script>

<template>
  <div>
    <PageHeader title="Mon profil" subtitle="Gérez vos informations personnelles" />

    <div class="grid gap-6 lg:grid-cols-3">
      <div class="card flex flex-col items-center text-center lg:self-start">
        <Avatar :name="user.name" size="xl" />
        <h2 class="mt-4 text-lg font-extrabold">{{ isPatient ? '' : 'Dr ' }}{{ user.name }}</h2>
        <p class="text-sm text-slate-500">{{ user.email }}</p>
        <div v-if="isPatient" class="mt-5 w-full rounded-2xl bg-brand-50 p-4">
          <p class="text-xs font-semibold uppercase tracking-wide text-brand-700">N° de carnet</p>
          <p class="mt-1 font-mono text-lg font-bold text-brand-800">{{ p.numero_carnet }}</p>
        </div>
        <div v-else class="mt-5 w-full rounded-2xl bg-brand-50 p-4">
          <p class="text-xs font-semibold uppercase tracking-wide text-brand-700">Spécialité</p>
          <p class="mt-1 font-bold text-brand-800">{{ user.medecin?.specialite }}</p>
        </div>
      </div>

      <form class="card space-y-5 lg:col-span-2" @submit.prevent="save">
        <div class="grid gap-4 sm:grid-cols-2">
          <div>
            <label class="label">Nom complet</label>
            <input v-model="form.name" class="input" required />
            <p v-if="errors.name" class="error-text">{{ errors.name[0] }}</p>
          </div>
          <div>
            <label class="label">Téléphone</label>
            <input v-model="form.phone" class="input" />
          </div>
        </div>

        <template v-if="isPatient">
          <div class="grid gap-4 sm:grid-cols-3">
            <div>
              <label class="label">Date de naissance</label>
              <input v-model="form.date_naissance" type="date" class="input" />
            </div>
            <div>
              <label class="label">Sexe</label>
              <select v-model="form.sexe" class="input">
                <option value="">—</option><option value="F">Féminin</option><option value="M">Masculin</option>
              </select>
            </div>
            <div>
              <label class="label">Groupe sanguin</label>
              <input v-model="form.groupe_sanguin" class="input" maxlength="3" placeholder="O+" />
            </div>
          </div>
          <div>
            <label class="label">Adresse</label>
            <input v-model="form.adresse" class="input" />
          </div>
          <div>
            <label class="label">Allergies connues</label>
            <textarea v-model="form.allergies" rows="2" class="input" placeholder="Pénicilline, arachides…" />
          </div>
          <div>
            <label class="label">Antécédents médicaux</label>
            <textarea v-model="form.antecedents" rows="3" class="input" placeholder="Maladies, opérations, traitements au long cours…" />
          </div>
        </template>
        <div v-else>
          <label class="label">Spécialité</label>
          <input v-model="form.specialite" class="input" />
        </div>

        <div class="flex justify-end">
          <button class="btn-primary" :disabled="saving">{{ saving ? 'Enregistrement…' : 'Enregistrer' }}</button>
        </div>
      </form>
    </div>
  </div>
</template>
