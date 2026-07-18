<template>
    <Modal :show="show" @close="$emit('close')">
        <div class="p-6">
            <div class="flex items-center gap-4 mb-4">
                <div class="w-11 h-11 rounded-xl bg-error/10 flex items-center justify-center text-error">
                    <span class="material-symbols-outlined text-[22px]">delete_forever</span>
                </div>
                <div>
                    <h3 class="font-semibold text-on-surface text-base">{{ title }}</h3>
                    <p class="text-xs text-on-surface-variant/60">This action cannot be undone</p>
                </div>
            </div>
            <p class="text-sm text-on-surface-variant/80 mb-6 leading-relaxed">
                Are you sure you want to delete <strong class="text-on-surface">"{{ itemName }}"</strong>? {{ description }}
            </p>
            <div class="flex items-center justify-end gap-3">
                <button
                    @click="$emit('close')"
                    :disabled="loading"
                    class="px-4 py-2.5 text-sm font-medium rounded-xl border border-outline-variant/40 text-on-surface hover:bg-surface-container transition-all duration-200 disabled:opacity-50 cursor-pointer"
                >
                    Cancel
                </button>
                <button
                    @click="$emit('confirm')"
                    :disabled="loading"
                    class="px-4 py-2.5 text-sm font-medium rounded-xl bg-error text-on-error hover:bg-error/90 transition-all duration-200 disabled:opacity-50 flex items-center gap-2 shadow-premium-sm cursor-pointer"
                >
                    <svg v-if="loading" class="animate-spin h-4 w-4" viewBox="0 0 24 24" fill="none">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" />
                    </svg>
                    {{ loading ? 'Deleting...' : 'Delete' }}
                </button>
            </div>
        </div>
    </Modal>
</template>

<script setup>
import Modal from '@/Components/Modal.vue'

defineProps({
    show: { type: Boolean, default: false },
    title: { type: String, default: 'Delete Item' },
    itemName: { type: String, default: '' },
    description: { type: String, default: '' },
    loading: { type: Boolean, default: false },
})

defineEmits(['close', 'confirm'])
</script>
