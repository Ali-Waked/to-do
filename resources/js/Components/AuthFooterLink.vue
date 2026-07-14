<template>
    <div class="text-center mt-xl">
        <p class="text-sm text-on-surface-variant">
            {{ text }}
            <Link :href="href" class="text-primary font-semibold hover:underline cursor-pointer">{{ linkText }}</Link>
        </p>
    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'

defineProps({
    text: { type: String, required: true },
    linkText: { type: String, required: true },
    href: { type: String, required: true },
})
</script>
