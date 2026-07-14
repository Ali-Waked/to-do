<template>
    <div
        class="group relative rounded-2xl border border-outline-variant/30 bg-surface-container-lowest p-5 transition-all duration-200 hover:shadow-md hover:border-outline-variant/60 cursor-pointer overflow-hidden"
        @click="router.visit(route('categories.show', category.uuid))"
    >
        <!-- Color accent bar -->
        <div class="absolute left-0 top-0 bottom-0 w-[3px] rounded-l-2xl transition-all duration-200 group-hover:w-1" :style="{ backgroundColor: category.color }"></div>

        <div class="flex items-start justify-between mb-4">
            <div
                class="w-11 h-11 rounded-xl flex items-center justify-center text-lg transition-transform duration-200 group-hover:scale-105"
                :style="{ backgroundColor: category.color + '18', color: category.color }"
            >
                <span class="material-symbols-outlined">{{ category.icon || 'folder' }}</span>
            </div>
            <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity duration-150">
                <Link
                    :href="route('categories.edit', category.uuid)"
                    class="w-8 h-8 rounded-lg flex items-center justify-center text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-all cursor-pointer"
                    @click.stop
                    :title="'Edit ' + category.name"
                >
                    <span class="material-symbols-outlined text-[18px]">edit</span>
                </Link>
                <button
                    @click.stop="$emit('delete', category)"
                    class="w-8 h-8 rounded-lg flex items-center justify-center text-on-surface-variant hover:bg-error-container/30 hover:text-error transition-all cursor-pointer"
                    :title="'Delete ' + category.name"
                >
                    <span class="material-symbols-outlined text-[18px]">delete</span>
                </button>
            </div>
        </div>

        <h3 class="font-semibold text-on-surface text-base mb-1 truncate pr-2">{{ category.name }}</h3>
        <p class="text-sm text-on-surface-variant/70 line-clamp-2 leading-relaxed mb-4 min-h-[2.5rem]">
            {{ category.description || 'No description' }}
        </p>

        <div class="flex items-center justify-between pt-3 border-t border-outline-variant/30">
            <div class="flex items-center gap-1.5 text-xs text-on-surface-variant/60">
                <span class="material-symbols-outlined text-[14px]">checklist</span>
                <span>{{ category.tasks_count || 0 }} {{ (category.tasks_count || 0) === 1 ? 'task' : 'tasks' }}</span>
            </div>
            <div class="flex items-center gap-1.5 text-xs text-on-surface-variant/40">
                <span class="material-symbols-outlined text-[12px]">calendar_today</span>
                <span>{{ formatDate(category.created_at) }}</span>
            </div>
        </div>
    </div>
</template>

<script setup>
import { router, Link } from '@inertiajs/vue3'

const props = defineProps({
    category: { type: Object, required: true },
})

defineEmits(['delete'])

function formatDate(date) {
    if (!date) return ''
    const d = new Date(date)
    const now = new Date()
    const diff = now - d
    const days = Math.floor(diff / (1000 * 60 * 60 * 24))
    if (days === 0) return 'Today'
    if (days === 1) return 'Yesterday'
    if (days < 7) return `${days}d ago`
    if (days < 30) return `${Math.floor(days / 7)}w ago`
    return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric' })
}
</script>
