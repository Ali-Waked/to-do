<template>
    <button
        :type="type"
        :disabled="disabled || loading"
        class="relative w-full rounded-xl py-3 px-6 text-sm font-semibold transition-all duration-200 flex items-center justify-center gap-2 overflow-hidden cursor-pointer"
        :class="[
            variant === 'primary'
                ? 'bg-gradient-to-b from-primary to-primary/90 text-on-primary shadow-premium-sm hover:shadow-premium hover:-translate-y-0.5 active:translate-y-0'
                : 'border-2 border-outline-variant/40 text-on-surface hover:bg-surface-container hover:border-outline-variant/70',
            (disabled || loading) ? 'opacity-50 cursor-not-allowed shadow-none translate-y-0' : ''
        ]"
    >
        <svg v-if="loading" class="animate-spin h-4 w-4" viewBox="0 0 24 24" fill="none">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" />
        </svg>
        <span :class="loading ? 'opacity-0 absolute' : ''"><slot /></span>
        <span v-if="loading" class="opacity-0"><slot /></span>
    </button>
</template>

<script setup>
defineProps({
    type: { type: String, default: 'submit' },
    disabled: { type: Boolean, default: false },
    loading: { type: Boolean, default: false },
    variant: { type: String, default: 'primary' },
})
</script>
