<template>
    <div class="mb-lg text-center animate-fade-in">
        <h2 class="text-2xl font-bold text-on-surface mb-xs tracking-tight">{{ title }}</h2>
        <p class="text-sm text-on-surface-variant/70">{{ subtitle }}</p>
    </div>
</template>

<script setup>
defineProps({
    title: { type: String, required: true },
    subtitle: { type: String, required: true },
})
</script>
