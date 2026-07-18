<script setup>
import { useDarkMode } from '@/Composables/useDarkMode'
useDarkMode()
</script>

<template>
  <div class="min-h-screen flex items-center justify-center bg-[var(--color-surface)] text-[var(--color-on-surface)] relative overflow-hidden">
    <div class="absolute -top-40 -left-40 w-96 h-96 bg-[var(--color-primary-fixed)]/5 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-40 -right-40 w-96 h-96 bg-[var(--color-primary)]/5 rounded-full blur-3xl pointer-events-none"></div>
    <div class="relative z-10 w-full animate-fade-in">
      <slot />
    </div>
  </div>
</template>
