<script setup>
import { ref, watch, onMounted } from 'vue'

const props = defineProps({
  value: { type: Number, default: 0 },
  duration: { type: Number, default: 1200 },
  suffix: { type: String, default: '' },
})

const display = ref(0)

function animate(from, to) {
  const start = performance.now()
  const step = (now) => {
    const p = Math.min((now - start) / props.duration, 1)
    const eased = 1 - Math.pow(1 - p, 3) // easeOutCubic
    display.value = Math.round(from + (to - from) * eased)
    if (p < 1) requestAnimationFrame(step)
  }
  requestAnimationFrame(step)
}

onMounted(() => animate(0, props.value))
watch(() => props.value, (to, from) => animate(from || 0, to))
</script>

<template>
  <span>{{ display }}{{ suffix }}</span>
</template>
