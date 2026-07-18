<template>
    <Link
        :href="href"
        class="transition-all duration-200 group relative"
        :class="[
            block
                ? 'flex flex-col items-center gap-1 px-3 py-3 rounded-xl text-xs'
                : 'flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm',
            active
                ? 'bg-primary/8 text-primary font-semibold'
                : 'text-on-surface-variant/70 hover:bg-surface-container hover:text-on-surface font-medium'
        ]"
    >
        <span v-if="active" class="absolute left-0 top-1/2 -translate-y-1/2 w-[3px] h-5 bg-primary rounded-r-full transition-all duration-300"></span>
        <span class="material-symbols-outlined transition-colors duration-200" :class="block ? 'text-[22px]' : 'text-[20px]'">{{ icon }}</span>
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
