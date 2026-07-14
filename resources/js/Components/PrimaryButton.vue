<template>
    <button
        :type="type"
        :disabled="disabled"
        class="w-full bg-primary text-on-primary py-3 px-6 rounded-xl text-sm font-semibold hover:brightness-110 active:brightness-90 transition-all duration-200 shadow-sm hover:shadow-md disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer"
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
