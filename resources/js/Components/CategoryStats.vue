<template>
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 stagger-children">
        <div class="rounded-2xl border border-outline-variant/20 bg-surface-container-lowest p-5 transition-all duration-300 hover-lift">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-primary/15 to-primary/5 flex items-center justify-center text-primary">
                    <span class="material-symbols-outlined text-[22px]">category</span>
                </div>
                <div>
                    <p class="text-2xl font-bold tracking-tight text-on-surface">{{ stats.total }}</p>
                    <p class="text-xs font-medium text-on-surface-variant/60">Total Categories</p>
                </div>
            </div>
        </div>
        <div class="rounded-2xl border border-outline-variant/20 bg-surface-container-lowest p-5 transition-all duration-300 hover-lift">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-tertiary/15 to-tertiary/5 flex items-center justify-center text-tertiary">
                    <span class="material-symbols-outlined text-[22px]">star</span>
                </div>
                <div>
                    <p class="text-2xl font-bold tracking-tight text-on-surface truncate max-w-[160px]" :title="stats.mostUsed">{{ stats.mostUsed || 'N/A' }}</p>
                    <p class="text-xs font-medium text-on-surface-variant/60">Most Used</p>
                </div>
            </div>
        </div>
        <div class="rounded-2xl border border-outline-variant/20 bg-surface-container-lowest p-5 transition-all duration-300 hover-lift">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-warning/15 to-warning/5 flex items-center justify-center text-warning">
                    <span class="material-symbols-outlined text-[22px]">checklist</span>
                </div>
                <div>
                    <p class="text-2xl font-bold tracking-tight text-on-surface">{{ stats.tasksInCategories }}</p>
                    <p class="text-xs font-medium text-on-surface-variant/60">Tasks Assigned</p>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
defineProps({
    stats: {
        type: Object,
        required: true,
        default: () => ({ total: 0, mostUsed: 'N/A', tasksInCategories: 0 }),
    },
})
</script>
