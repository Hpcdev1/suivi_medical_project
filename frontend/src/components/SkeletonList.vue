<script setup>
defineProps({ rows: { type: Number, default: 4 } })
</script>

<template>
  <div class="space-y-3">
    <div v-for="n in rows" :key="n" class="skeleton h-20 w-full" />
  </div>
</template>
