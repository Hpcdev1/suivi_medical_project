import axios from 'axios'

const api = axios.create({
  baseURL: import.meta.env.VITE_API_URL || 'http://localhost:8000/api',
  headers: { Accept: 'application/json' },
})

api.interceptors.request.use((config) => {
  const token = localStorage.getItem('token')
  if (token) config.headers.Authorization = `Bearer ${token}`
  return config
})

api.interceptors.response.use(
  (res) => res,
  (error) => {
    // Session expirée : on nettoie et on renvoie vers la connexion
    if (error.response?.status === 401 && !error.config.url.includes('/login')) {
      localStorage.removeItem('token')
      localStorage.removeItem('user')
      if (!location.pathname.startsWith('/connexion')) location.href = '/connexion'
    }
    return Promise.reject(error)
  },
)

/** Retourne { message, errors } lisible depuis une erreur axios. */
export function parseError(error) {
  const data = error.response?.data
  return {
    message: data?.message || 'Une erreur est survenue. Vérifiez votre connexion.',
    errors: data?.errors || {},
  }
}

export default api
