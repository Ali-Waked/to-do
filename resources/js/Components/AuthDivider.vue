<template>
    <div class="relative flex items-center my-xl">
        <div class="flex-grow border-t border-outline-variant/40"></div>
        <span class="mx-base text-xs uppercase tracking-widest text-outline/70 font-medium">{{ text }}</span>
        <div class="flex-grow border-t border-outline-variant/40"></div>
    </div>
</template>

<script setup>
defineProps({
    text: { type: String, default: 'or continue with' },
})
</script>
