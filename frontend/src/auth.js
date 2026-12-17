import { reactive, computed } from 'vue'
import api from './api'

const state = reactive({
  token: localStorage.getItem('token'),
  user: JSON.parse(localStorage.getItem('user') || 'null'),
})

function persist(token, user) {
  state.token = token
  state.user = user
  if (token) {
    localStorage.setItem('token', token)
    localStorage.setItem('user', JSON.stringify(user))
  } else {
    localStorage.removeItem('token')
    localStorage.removeItem('user')
  }
}

export const auth = {
  state,
  isLoggedIn: computed(() => !!state.token && !!state.user),
  role: computed(() => state.user?.role),

  async login(payload) {
    const { data } = await api.post('/login', payload)
    persist(data.token, data.user)
    return data.user
  },

  async register(payload) {
    const { data } = await api.post('/register', payload)
    persist(data.token, data.user)
    return data.user
  },

  async refresh() {
    const { data } = await api.get('/me')
    persist(state.token, data)
    return data
  },

  setUser(user) {
    persist(state.token, user)
  },

  async logout() {
    try {
      await api.post('/logout')
    } catch (e) {
      /* token déjà invalide : on déconnecte quand même */
    }
    persist(null, null)
  },

  homeRoute() {
    return state.user?.role === 'medecin' ? '/medecin' : '/patient'
  },
}
