<script setup>
import { computed } from 'vue'
import { initials } from '../utils'

const props = defineProps({ name: String, size: { type: String, default: 'md' } })

const sizes = { sm: 'h-9 w-9 text-xs', md: 'h-11 w-11 text-sm', lg: 'h-16 w-16 text-xl', xl: 'h-24 w-24 text-3xl' }
const gradients = [
  'from-brand-400 to-brand-700',
  'from-sky-400 to-indigo-600',
  'from-violet-400 to-fuchsia-600',
  'from-amber-400 to-orange-600',
  'from-rose-400 to-pink-600',
]
const gradient = computed(() => {
  const n = (props.name || '?').split('').reduce((a, c) => a + c.charCodeAt(0), 0)
  return gradients[n % gradients.length]
})
</script>

<template>
  <div
    class="flex shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br font-bold text-white shadow-md"
    :class="[sizes[size], gradient]"
  >
    {{ initials(name) }}
  </div>
</template>
