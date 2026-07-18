<template>
    <button
        @click="toggle"
        class="p-1.5 hover:bg-surface-container-high rounded-lg transition-all duration-200 text-on-surface-variant/60 hover:text-on-surface cursor-pointer"
        :title="isDark ? 'Switch to light mode' : 'Switch to dark mode'"
    >
        <span class="material-symbols-outlined text-[18px] transition-transform duration-300" :class="{ 'rotate-180': true }">{{ isDark ? 'light_mode' : 'dark_mode' }}</span>
    </button>
</template>

<script setup>
import { useDarkMode } from '@/Composables/useDarkMode'

const { isDark, toggle } = useDarkMode()
</script>
