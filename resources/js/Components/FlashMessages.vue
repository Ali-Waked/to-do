<template>
    <div class="fixed top-4 right-4 z-50 space-y-2">
        <TransitionGroup name="flash">
            <div
                v-for="(msg, type) in messages"
                :key="type"
                class="px-4 py-3 rounded-xl flex items-center gap-2.5 text-sm font-medium shadow-premium-lg backdrop-blur-sm border"
                :class="type === 'success'
                    ? 'bg-success-container/90 text-on-success-container border-success/20'
                    : 'bg-error-container/90 text-on-error-container border-error/20'"
            >
                <span class="material-symbols-outlined text-[18px]">{{ type === 'success' ? 'check_circle' : 'error' }}</span>
                {{ msg }}
            </div>
        </TransitionGroup>
    </div>
</template>

<script setup>
import { computed, watch } from 'vue'
import { usePage } from '@inertiajs/vue3'

const page = usePage()

const flash = computed(() => page.props.flash || {})

const messages = computed(() => {
    const result = {}
    if (flash.value.success) result.success = flash.value.success
    if (flash.value.error) result.error = flash.value.error
    if (flash.value.warning) result.warning = flash.value.warning
    return result
})
</script>

<style scoped>
.flash-enter-active, .flash-leave-active {
    transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
}
.flash-enter-from {
    opacity: 0;
    transform: translateX(100%) scale(0.95);
}
.flash-leave-to {
    opacity: 0;
    transform: translateX(100%) scale(0.95);
}
</style>
