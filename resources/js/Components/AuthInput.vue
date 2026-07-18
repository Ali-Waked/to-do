<template>
    <div class="space-y-1.5">
        <label v-if="label" :for="name" class="text-sm font-medium text-on-surface">{{ label }}</label>
        <div class="relative">
            <input
                :id="name"
                :name="name"
                :type="type"
                :placeholder="placeholder"
                :value="modelValue"
                :disabled="disabled"
                autocomplete="off"
                @input="$emit('update:modelValue', $event.target.value)"
                @blur="$emit('blur')"
                v-bind="$attrs"
                class="w-full rounded-xl px-4 py-3 text-sm outline-none transition-all duration-200 placeholder:text-on-surface-variant/40"
                :class="[
                    disabled ? 'opacity-50 cursor-not-allowed' : '',
                    hasError
                        ? 'border-2 border-error bg-error/5 text-on-surface focus:ring-2 focus:ring-error/20'
                        : 'border-2 border-outline-variant/40 bg-surface-container-low text-on-surface focus:ring-2 focus:ring-primary/15 hover:border-outline-variant/70'
                ]"
                :aria-invalid="hasError"
                :aria-describedby="hasError ? `${name}-error` : undefined"
            />
        </div>
        <p v-if="error" :id="`${name}-error`" class="text-xs text-error font-medium flex items-center gap-1">
            <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
            {{ error }}
        </p>
    </div>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
    name: { type: String, required: true },
    label: { type: String, default: null },
    type: { type: String, default: 'text' },
    placeholder: { type: String, default: '' },
    modelValue: { type: [String, Number], default: '' },
    error: { type: String, default: null },
    disabled: { type: Boolean, default: false },
})

defineEmits(['update:modelValue', 'blur'])

const hasError = computed(() => !!props.error)
</script>
