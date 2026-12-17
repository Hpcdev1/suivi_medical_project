<script setup>
import { computed } from 'vue'
import { statutMeta } from '../utils'

const props = defineProps({ statut: String })
const meta = computed(() => statutMeta[props.statut] || statutMeta.planifie)
</script>

<template>
  <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold" :class="meta.cls">
    {{ meta.label }}
  </span>
</template>
