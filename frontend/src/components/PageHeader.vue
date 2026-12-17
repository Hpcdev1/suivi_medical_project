<script setup>
defineProps({ title: String, subtitle: String })
</script>

<template>
  <div class="mb-8 flex flex-wrap items-end justify-between gap-4" style="animation: fadeUp .6s both">
    <div>
      <h1 class="text-2xl font-extrabold tracking-tight text-ink-900 sm:text-3xl">{{ title }}</h1>
      <p v-if="subtitle" class="mt-1 text-sm text-slate-500">{{ subtitle }}</p>
    </div>
    <div class="flex flex-wrap gap-3"><slot /></div>
  </div>
</template>
