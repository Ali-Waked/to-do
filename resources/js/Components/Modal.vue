<template>
    <Teleport to="body">
        <Transition name="modal">
            <div v-if="show" class="fixed inset-0 z-50 flex items-center justify-center p-4" @click.self="$emit('close')">
                <div class="fixed inset-0 bg-black/50 backdrop-blur-sm"></div>
                <div
                    class="relative w-full max-w-[450px] max-h-[96vh]
                        bg-surface-container-lowest
                        rounded-2xl
                        shadow-premium-xl
                        border border-outline-variant/15
                        overflow-y-auto"
                >
                    <slot />
                </div>
            </div>
        </Transition>
    </Teleport>
</template>

<script setup>
defineProps({
    show: { type: Boolean, default: false },
})
defineEmits(['close'])
</script>

<style scoped>
.modal-enter-active, .modal-leave-active {
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
}
.modal-enter-from, .modal-leave-to {
    opacity: 0;
}
.modal-enter-from > div:last-child, .modal-leave-to > div:last-child {
    transform: scale(0.95) translateY(12px);
}
</style>
