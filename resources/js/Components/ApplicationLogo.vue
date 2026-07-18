<template>
    <div class="flex flex-col items-center mb-8">
        <div class="w-12 h-12 bg-gradient-to-br from-primary to-primary/80 flex items-center justify-center rounded-xl mb-base shadow-primary-glow">
            <span class="material-symbols-outlined text-on-primary text-3xl">checklist</span>
        </div>
        <h1 class="text-xl font-bold text-primary">{{ title }}</h1>
    </div>
</template>

<script setup>
defineProps({
    title: { type: String, default: 'TaskFlow' },
})
</script>
