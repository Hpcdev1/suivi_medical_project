<script setup>
import Icon from './Icon.vue'

defineProps({ icon: { type: String, default: 'file' }, title: String, text: String })
</script>

<template>
  <div class="flex flex-col items-center justify-center rounded-2xl border border-dashed border-slate-200 bg-white/60 px-6 py-14 text-center">
    <div class="mb-4 flex h-16 w-16 animate-float items-center justify-center rounded-2xl bg-brand-50 text-brand-600">
      <Icon :name="icon" class="h-8 w-8" />
    </div>
    <h3 class="text-base font-bold text-ink-900">{{ title }}</h3>
    <p v-if="text" class="mt-1 max-w-sm text-sm text-slate-500">{{ text }}</p>
    <div class="mt-5"><slot /></div>
  </div>
</template>
