<template>
    <div class="rounded-2xl border border-dashed border-outline-variant/50 bg-surface-container-low/30 p-6">
        <p class="text-xs font-medium text-on-surface-variant/50 uppercase tracking-wider mb-4">Live Preview</p>
        <div
            class="rounded-xl border border-outline-variant/30 bg-surface-container-lowest p-5 transition-all duration-300 shadow-premium-sm"
            :style="previewStyle"
        >
            <div class="flex items-center gap-3 mb-3">
                <div
                    class="w-12 h-12 rounded-xl flex items-center justify-center text-2xl transition-all duration-300"
                    :style="{ backgroundColor: color + '15', color: color }"
                >
                    <span class="material-symbols-outlined">{{ icon || 'folder' }}</span>
                </div>
                <div>
                    <p class="font-semibold text-on-surface text-base" :class="!name ? 'opacity-30' : ''">{{ name || 'Category Name' }}</p>
                    <p class="text-xs text-on-surface-variant/50 mt-0.5">Preview</p>
                </div>
            </div>
            <p class="text-sm text-on-surface-variant/70 leading-relaxed" :class="!description ? 'opacity-30 italic' : ''">
                {{ description || 'No description provided' }}
            </p>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
    name: { type: String, default: '' },
    description: { type: String, default: '' },
    color: { type: String, default: '#00685f' },
    icon: { type: String, default: 'folder' },
})

const previewStyle = computed(() => ({
    borderLeftColor: props.color,
    borderLeftWidth: '4px',
}))
</script>
