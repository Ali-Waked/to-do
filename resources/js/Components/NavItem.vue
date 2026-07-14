<template>
    <Link
        :href="href"
        class="transition-all duration-200 group"
        :class="[
            block
                ? 'flex flex-col items-center gap-1 px-3 py-3 rounded-xl text-xs'
                : 'flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm',
            active
                ? 'bg-primary/10 text-primary border-l-[3px] border-primary font-semibold'
                : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface border-l-[3px] border-transparent font-medium'
        ]"
    >
        <span class="material-symbols-outlined" :class="block ? 'text-[22px]' : 'text-[20px]'">{{ icon }}</span>
        <span><slot /></span>
    </Link>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'

defineProps({
    href: { type: String, required: true },
    icon: { type: String, required: true },
    active: { type: Boolean, default: false },
    block: { type: Boolean, default: false },
})
</script>
