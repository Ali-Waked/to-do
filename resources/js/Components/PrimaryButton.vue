<template>
    <button
        :type="type"
        :disabled="disabled"
        class="w-full bg-gradient-to-b from-primary to-primary/90 text-on-primary py-3 px-6 rounded-xl text-sm font-semibold shadow-premium-sm hover:shadow-premium hover:-translate-y-0.5 active:translate-y-0 transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed disabled:translate-y-0 disabled:shadow-none cursor-pointer"
    >
        <slot />
    </button>
</template>

<script setup>
defineProps({
    type: { type: String, default: 'submit' },
    disabled: { type: Boolean, default: false },
})
</script>
