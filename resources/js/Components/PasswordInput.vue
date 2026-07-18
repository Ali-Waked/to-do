<template>
    <div class="space-y-1.5">
        <label v-if="label" :for="name" class="text-sm font-medium text-on-surface">{{ label }}</label>
        <div class="relative">
            <input
                :id="name"
                :name="name"
                :type="visible ? 'text' : 'password'"
                :placeholder="placeholder"
                :value="modelValue"
                :disabled="disabled"
                autocomplete="off"
                @input="$emit('update:modelValue', $event.target.value)"
                @blur="$emit('blur')"
                v-bind="$attrs"
                class="w-full rounded-xl px-4 py-3 pr-12 text-sm outline-none transition-all duration-200 placeholder:text-on-surface-variant/40"
                :class="[
                    disabled ? 'opacity-50 cursor-not-allowed' : '',
                    hasError
                        ? 'border-2 border-error bg-error/5 text-on-surface focus:ring-2 focus:ring-error/20'
                        : 'border-2 border-outline-variant/40 bg-surface-container-low text-on-surface focus:ring-2 focus:ring-primary/15 hover:border-outline-variant/70'
                ]"
                :aria-invalid="hasError"
                :aria-describedby="hasError ? `${name}-error` : undefined"
            />
            <button
                type="button"
                @click="visible = !visible"
                class="absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant/50 hover:text-on-surface transition-colors duration-200 p-1 cursor-pointer"
                :aria-label="visible ? 'Hide password' : 'Show password'"
                :tabindex="-1"
            >
                <span class="material-symbols-outlined text-[20px]">{{ visible ? 'visibility_off' : 'visibility' }}</span>
            </button>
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
import { ref, computed } from 'vue'

const props = defineProps({
    name: { type: String, required: true },
    label: { type: String, default: null },
    placeholder: { type: String, default: '' },
    modelValue: { type: String, default: '' },
    error: { type: String, default: null },
    disabled: { type: Boolean, default: false },
})

defineEmits(['update:modelValue', 'blur'])

const visible = ref(false)
const hasError = computed(() => !!props.error)
</script>
