const toDate = (d) => new Date(String(d).length === 10 ? `${d}T00:00:00` : d)

export const fmtDate = (d) =>
  d ? toDate(d).toLocaleDateString('fr-FR', { day: '2-digit', month: 'long', year: 'numeric' }) : '—'

export const fmtDateShort = (d) =>
  d ? toDate(d).toLocaleDateString('fr-FR', { day: '2-digit', month: 'short' }) : '—'

export const fmtDateTime = (d) =>
  d
    ? toDate(d).toLocaleString('fr-FR', {
        day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit',
      })
    : '—'

export const fmtTime = (d) =>
  d ? toDate(d).toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' }) : '—'

export const dayNumber = (d) => toDate(d).getDate()
export const monthShort = (d) => toDate(d).toLocaleDateString('fr-FR', { month: 'short' })

export const initials = (name = '') =>
  name.split(' ').filter(Boolean).slice(0, 2).map((p) => p[0].toUpperCase()).join('')

export const age = (dob) => {
  if (!dob) return null
  const diff = Date.now() - toDate(dob).getTime()
  return Math.floor(diff / (365.25 * 24 * 3600 * 1000))
}

/** "dans 2 jours", "aujourd'hui", "demain" */
export const relatif = (d) => {
  const start = new Date(); start.setHours(0, 0, 0, 0)
  const target = toDate(d); target.setHours(0, 0, 0, 0)
  const jours = Math.round((target - start) / 86400000)
  if (jours === 0) return "Aujourd'hui"
  if (jours === 1) return 'Demain'
  if (jours > 1) return `Dans ${jours} jours`
  if (jours === -1) return 'Hier'
  return `Il y a ${Math.abs(jours)} jours`
}

export const statutMeta = {
  planifie: { label: 'Planifié', cls: 'bg-sky-100 text-sky-700' },
  confirme: { label: 'Confirmé', cls: 'bg-emerald-100 text-emerald-700' },
  termine: { label: 'Terminé', cls: 'bg-slate-100 text-slate-600' },
  annule: { label: 'Annulé', cls: 'bg-rose-100 text-rose-700' },
}

export const traitementEnCours = (t) => !t.date_fin || toDate(t.date_fin) >= new Date(new Date().setHours(0, 0, 0, 0))

export const todayISO = () => new Date().toISOString().slice(0, 10)
