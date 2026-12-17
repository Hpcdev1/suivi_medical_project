import { reactive } from 'vue'

export const toasts = reactive([])
let id = 0

export function notify(message, type = 'success', duration = 3500) {
  const toast = { id: ++id, message, type }
  toasts.push(toast)
  setTimeout(() => {
    const i = toasts.findIndex((t) => t.id === toast.id)
    if (i !== -1) toasts.splice(i, 1)
  }, duration)
}
