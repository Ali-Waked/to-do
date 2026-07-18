<template>
    <div class="flex flex-col items-center justify-center py-16 text-center animate-fade-in">
        <div class="w-20 h-20 bg-gradient-to-br from-surface-container-high to-surface-container rounded-2xl flex items-center justify-center mb-5 shadow-premium-sm">
            <span class="material-symbols-outlined text-4xl text-on-surface-variant/40">{{ icon }}</span>
        </div>
        <h3 class="text-lg font-semibold text-on-surface mb-1">{{ title }}</h3>
        <p class="text-sm text-on-surface-variant/60 max-w-sm">{{ description }}</p>
        <div v-if="$slots.default" class="mt-6">
            <slot />
        </div>
    </div>
</template>

<script setup>
defineProps({
    icon: { type: String, default: 'inbox' },
    title: { type: String, required: true },
    description: { type: String, required: true },
})
</script>
