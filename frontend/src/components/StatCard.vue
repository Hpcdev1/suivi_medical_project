<script setup>
import CountUp from './CountUp.vue'
import Icon from './Icon.vue'

defineProps({
  label: String,
  value: { type: Number, default: 0 },
  icon: String,
  tone: { type: String, default: 'brand' },
})

const tones = {
  brand: 'from-brand-500 to-brand-700',
  sky: 'from-sky-400 to-sky-600',
  violet: 'from-violet-400 to-violet-600',
  amber: 'from-amber-400 to-orange-500',
}
</script>

<template>
  <div class="card group relative overflow-hidden">
    <div
      class="absolute -right-6 -top-6 h-24 w-24 rounded-full bg-gradient-to-br opacity-10 transition-transform duration-500 group-hover:scale-150"
      :class="tones[tone]"
    />
    <div class="flex items-center justify-between">
      <div>
        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ label }}</p>
        <p class="mt-2 text-4xl font-extrabold tracking-tight text-ink-900">
          <CountUp :value="value" />
        </p>
      </div>
      <div
        class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br text-white shadow-lg transition-transform duration-300 group-hover:rotate-6 group-hover:scale-110"
        :class="tones[tone]"
      >
        <Icon :name="icon" class="h-6 w-6" />
      </div>
    </div>
  </div>
</template>
