<template>
    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-semibold tracking-wide" :class="badgeClass">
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
            bg: 'bg-error/10 text-error',
            dot: 'bg-error',
        },
        medium: {
            bg: 'bg-warning/10 text-warning',
            dot: 'bg-warning',
        },
        low: {
            bg: 'bg-success/10 text-success',
            dot: 'bg-success',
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
