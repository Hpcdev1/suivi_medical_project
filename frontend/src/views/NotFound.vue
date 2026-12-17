<script setup>
import Icon from '../components/Icon.vue'
</script>

<template>
  <div class="flex min-h-screen flex-col items-center justify-center bg-slate-50 px-5 text-center">
    <div class="flex h-24 w-24 animate-float items-center justify-center rounded-3xl bg-brand-50 text-brand-600">
      <Icon name="activity" class="h-12 w-12" />
    </div>
    <p class="mt-8 text-7xl font-extrabold text-gradient">404</p>
    <h1 class="mt-2 text-2xl font-extrabold">Page introuvable</h1>
    <p class="mt-2 max-w-sm text-slate-500">La page que vous cherchez n'existe pas ou a été déplacée.</p>
    <RouterLink to="/" class="btn-primary mt-8">Retour à l'accueil</RouterLink>
  </div>
</template>
