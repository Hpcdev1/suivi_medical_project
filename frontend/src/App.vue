<script setup>
import { toasts } from './toast'
import Icon from './components/Icon.vue'
</script>

<template>
  <RouterView v-slot="{ Component, route }">
    <Transition name="page" mode="out-in">
      <component :is="Component" :key="route.matched[0]?.path || route.path" />
    </Transition>
  </RouterView>

  <!-- Notifications -->
  <div class="pointer-events-none fixed bottom-5 right-5 z-[100] flex flex-col gap-3">
    <TransitionGroup name="list">
      <div
        v-for="t in toasts"
        :key="t.id"
        class="pointer-events-auto flex min-w-[260px] max-w-sm items-center gap-3 rounded-2xl bg-ink-900 px-4 py-3 text-sm font-medium text-white shadow-2xl"
      >
        <span
          class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full"
          :class="t.type === 'error' ? 'bg-rose-500' : 'bg-brand-500'"
        >
          <Icon :name="t.type === 'error' ? 'x' : 'check'" class="h-4 w-4" />
        </span>
        {{ t.message }}
      </div>
    </TransitionGroup>
  </div>
</template>
