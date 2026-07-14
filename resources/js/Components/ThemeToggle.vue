<template>
    <button
        @click="toggle"
        class="p-1.5 hover:bg-surface-container-high rounded-lg transition-colors text-on-surface-variant hover:text-on-surface cursor-pointer"
        :title="isDark ? 'Switch to light mode' : 'Switch to dark mode'"
    >
        <span class="material-symbols-outlined text-[18px]">{{ isDark ? 'light_mode' : 'dark_mode' }}</span>
    </button>
</template>

<script setup>
import { useDarkMode } from '@/Composables/useDarkMode'

const { isDark, toggle } = useDarkMode()
</script>
