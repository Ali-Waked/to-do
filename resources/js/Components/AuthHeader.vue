<template>
    <div class="mb-lg text-center">
        <h2 class="text-2xl font-bold text-on-surface mb-xs">{{ title }}</h2>
        <p class="text-sm text-on-surface-variant">{{ subtitle }}</p>
    </div>
</template>

<script setup>
defineProps({
    title: { type: String, required: true },
    subtitle: { type: String, required: true },
})
</script>
