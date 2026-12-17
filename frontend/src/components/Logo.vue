<script setup>
import Icon from './Icon.vue'

defineProps({ light: Boolean })
const name = import.meta.env.VITE_APP_NAME || 'MediSuivi'
</script>

<template>
  <RouterLink to="/" class="group inline-flex items-center gap-2.5">
    <span
      class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-brand-400 to-brand-700 text-white shadow-lg shadow-brand-600/30 transition-transform duration-300 group-hover:rotate-12"
    >
      <Icon name="heart" class="h-5 w-5" />
    </span>
    <span class="text-xl font-extrabold tracking-tight" :class="light ? 'text-white' : 'text-ink-900'">
      {{ name }}
    </span>
  </RouterLink>
</template>
