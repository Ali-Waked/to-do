<template>
    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium" :class="badgeClass">
        <span class="w-1.5 h-1.5 rounded-full" :class="dotClass"></span>
        {{ label }}
    </span>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
    priority: { type: String, required: true },
})

const config = computed(() => {
    const map = {
        high: {
            bg: 'bg-error-container text-on-error-container dark:bg-red-950 dark:text-red-300',
            dot: 'bg-error dark:bg-red-400',
        },
        medium: {
            bg: 'bg-amber-50 text-amber-700 dark:bg-amber-950 dark:text-amber-300',
            dot: 'bg-amber-500 dark:bg-amber-400',
        },
        low: {
            bg: 'bg-green-50 text-green-700 dark:bg-green-950 dark:text-green-300',
            dot: 'bg-green-500 dark:bg-green-400',
        },
    }
    return map[props.priority] || map.low
})

const badgeClass = computed(() => config.value.bg)
const dotClass = computed(() => config.value.dot)

const label = computed(() => {
    return props.priority ? props.priority.charAt(0).toUpperCase() + props.priority.slice(1) : ''
})
</script>
