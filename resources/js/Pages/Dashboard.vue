<template>
    <AuthenticatedLayout page-title="Dashboard">
        <Head title="Dashboard" />
        <div class="max-w-7xl mx-auto space-y-8">
            <!-- Welcome Header -->
            <header class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold tracking-tight text-on-surface">{{ greeting }}, {{ page.props.auth.user?.name || 'User' }}!</h1>
                    <p class="text-sm text-on-surface-variant/70 mt-1">Here's your productivity overview for today.</p>
                </div>
                <div class="flex items-center gap-2">
                    <Link :href="route('tasks.create')" class="inline-flex items-center gap-2 bg-primary text-on-primary px-4 py-2 rounded-xl font-semibold text-sm shadow-sm hover:brightness-110 active:brightness-90 transition-all cursor-pointer">
                        <span class="material-symbols-outlined text-[18px]">add</span>
                        New Task
                    </Link>
                    <Link :href="route('categories.create')" class="inline-flex items-center gap-2 bg-surface-container-high text-on-surface px-4 py-2 rounded-xl font-semibold text-sm border border-outline-variant/50 hover:bg-surface-container-highest transition-all cursor-pointer">
                        <span class="material-symbols-outlined text-[18px]">add</span>
                        New Category
                    </Link>
                </div>
            </header>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-surface-container-lowest border border-outline-variant/30 rounded-2xl p-5 transition-all duration-200 hover:shadow-sm">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-3" style="background-color: color-mix(in srgb, var(--color-primary) 12%, transparent)">
                        <span class="material-symbols-outlined text-[22px]" style="color: var(--color-primary)">checklist</span>
                    </div>
                    <p class="text-3xl font-bold tracking-tight text-on-surface">{{ stats.totalTasks }}</p>
                    <p class="text-xs font-medium text-on-surface-variant/60 uppercase tracking-wide mt-1">Total Tasks</p>
                </div>

                <div class="bg-surface-container-lowest border border-outline-variant/30 rounded-2xl p-5 transition-all duration-200 hover:shadow-sm">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-3" style="background-color: color-mix(in srgb, var(--color-success) 12%, transparent)">
                        <span class="material-symbols-outlined text-[22px]" style="color: var(--color-success)">check_circle</span>
                    </div>
                    <p class="text-3xl font-bold tracking-tight text-on-surface">{{ stats.completedTasks }}</p>
                    <p class="text-xs font-medium text-on-surface-variant/60 uppercase tracking-wide mt-1">Completed</p>
                </div>

                <div class="bg-surface-container-lowest border border-outline-variant/30 rounded-2xl p-5 transition-all duration-200 hover:shadow-sm">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-3" style="background-color: color-mix(in srgb, var(--color-warning) 12%, transparent)">
                        <span class="material-symbols-outlined text-[22px]" style="color: var(--color-warning)">pending</span>
                    </div>
                    <p class="text-3xl font-bold tracking-tight text-on-surface">{{ stats.pendingTasks }}</p>
                    <p class="text-xs font-medium text-on-surface-variant/60 uppercase tracking-wide mt-1">Pending</p>
                </div>

                <div class="bg-surface-container-lowest border border-outline-variant/30 rounded-2xl p-5 transition-all duration-200 hover:shadow-sm">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-3" style="background-color: color-mix(in srgb, var(--color-error) 12%, transparent)">
                        <span class="material-symbols-outlined text-[22px]" style="color: var(--color-error)">warning</span>
                    </div>
                    <p class="text-3xl font-bold tracking-tight text-on-surface">{{ stats.overdueTasks }}</p>
                    <p class="text-xs font-medium text-on-surface-variant/60 uppercase tracking-wide mt-1">Overdue</p>
                </div>
            </div>

            <!-- Progress Bar -->
            <div class="bg-surface-container-lowest border border-outline-variant/30 rounded-2xl p-5">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-base font-semibold text-on-surface">Track your progress</h2>
                    <span class="text-xl font-bold tracking-tight" style="color: var(--color-primary)">{{ stats.completionRate }}%</span>
                </div>
                <div class="w-full h-2 bg-surface-container-high rounded-full overflow-hidden">
                    <div class="h-full rounded-full progress-bar" :style="{ '--progress-target': stats.completionRate + '%', background: 'linear-gradient(90deg, var(--color-primary), var(--color-primary-container))' }"></div>
                </div>
            </div>

            <!-- Recent Tasks + Categories -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Recent Tasks -->
                <div class="bg-surface-container-lowest border border-outline-variant/30 rounded-2xl p-6">
                    <div class="flex items-center justify-between mb-5">
                        <h2 class="text-base font-semibold text-on-surface">Recent Tasks</h2>
                        <span class="text-xs font-medium px-2 py-0.5 rounded-full bg-surface-container-high text-on-surface-variant/70">{{ recentTasks.length }}</span>
                    </div>

                    <div v-if="recentTasks.length === 0">
                        <EmptyState icon="checklist" title="No tasks yet" description="Create your first task to get started.">
                            <Link :href="route('tasks.create')" class="mt-5 inline-flex items-center gap-2 bg-primary text-on-primary px-5 py-2.5 rounded-xl font-semibold text-sm shadow-sm hover:brightness-110 active:brightness-90 transition-all cursor-pointer">
                                <span class="material-symbols-outlined text-[18px]">add</span>
                                Create Task
                            </Link>
                        </EmptyState>
                    </div>

                    <div v-else class="space-y-1">
                        <Link
                            v-for="task in recentTasks"
                            :key="task.id"
                            :href="route('tasks.edit', task.uuid)"
                            class="flex items-center justify-between p-3.5 rounded-xl hover:bg-surface-container transition-colors -mx-2 group cursor-pointer"
                        >
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-on-surface truncate max-w-[200px] sm:max-w-[300px]" :class="{ 'line-through opacity-50': task.status === 'completed' }">{{ task.title }}</p>
                                    <div class="flex items-center gap-2 mt-1.5">
                                        <PriorityBadge :priority="task.priority" />
                                        <span v-if="task.due_date" class="text-xs text-on-surface-variant/60 flex items-center gap-1">
                                            <span class="material-symbols-outlined text-[13px]">calendar_today</span>
                                            {{ task.due_date }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div v-if="task.category" class="flex items-center gap-1.5 shrink-0 ml-3">
                                <div class="w-2 h-2 rounded-full" :style="{ backgroundColor: task.category.color || 'var(--color-primary)' }"></div>
                                <span class="text-xs text-on-surface-variant/60">{{ task.category.name }}</span>
                            </div>
                            <span class="material-symbols-outlined text-[18px] text-on-surface-variant/20 group-hover:text-on-surface-variant/50 transition-colors ml-2">chevron_right</span>
                        </Link>
                    </div>

                    <div v-if="recentTasks.length > 0" class="mt-4 pt-4 border-t border-outline-variant/20">
                        <Link :href="route('tasks.index')" class="text-sm font-medium flex items-center gap-1.5 hover:gap-2.5 transition-all" style="color: var(--color-primary)">
                            View all tasks
                            <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                        </Link>
                    </div>
                </div>

                <!-- Categories -->
                <div class="bg-surface-container-lowest border border-outline-variant/30 rounded-2xl p-6">
                    <div class="flex items-center justify-between mb-5">
                        <h2 class="text-base font-semibold text-on-surface">Categories</h2>
                        <span class="text-xs font-medium px-2 py-0.5 rounded-full bg-surface-container-high text-on-surface-variant/70">{{ categories.length }}</span>
                    </div>

                    <div v-if="categories.length === 0">
                        <EmptyState icon="category" title="No categories yet" description="Organize your tasks with categories to stay on top of your workflow.">
                            <Link :href="route('categories.index')" class="mt-5 inline-flex items-center gap-2 bg-primary text-on-primary px-5 py-2.5 rounded-xl font-semibold text-sm shadow-sm hover:brightness-110 active:brightness-90 transition-all cursor-pointer">
                                <span class="material-symbols-outlined text-[18px]">add</span>
                                Create Category
                            </Link>
                        </EmptyState>
                    </div>

                    <div v-else class="space-y-1">
                        <div
                            v-for="category in categories"
                            :key="category.id"
                            class="flex items-center justify-between p-3.5 rounded-xl hover:bg-surface-container transition-colors -mx-2"
                        >
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-9 h-9 rounded-xl flex items-center justify-center text-base"
                                    :style="{ backgroundColor: (category.color || 'var(--color-primary)') + '12', color: category.color || 'var(--color-primary)' }"
                                >
                                    <span class="material-symbols-outlined">{{ category.icon || 'folder' }}</span>
                                </div>
                                <span class="text-sm font-medium text-on-surface">{{ category.name }}</span>
                            </div>
                            <span class="text-xs font-medium px-2 py-0.5 rounded-full bg-surface-container-high text-on-surface-variant/70">{{ category.tasks_count || 0 }}</span>
                        </div>
                    </div>

                    <div v-if="categories.length > 0" class="mt-4 pt-4 border-t border-outline-variant/20">
                        <Link :href="route('categories.index')" class="text-sm font-medium flex items-center gap-1.5 hover:gap-2.5 transition-all" style="color: var(--color-primary)">
                            View all categories
                            <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { computed } from 'vue'
import { Head, Link, usePage } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/Authenticated.vue'
import PriorityBadge from '@/Components/PriorityBadge.vue'
import EmptyState from '@/Components/EmptyState.vue'

const props = defineProps({
    stats: { type: Object, default: () => ({ totalTasks: 0, completedTasks: 0, pendingTasks: 0, overdueTasks: 0, completionRate: 0 }) },
    recentTasks: { type: Array, default: () => [] },
    categories: { type: Array, default: () => [] },
})

const page = usePage()

const greeting = computed(() => {
    const hour = new Date().getHours()
    if (hour < 12) return 'Good morning'
    if (hour < 18) return 'Good afternoon'
    return 'Good evening'
})
</script>

<style scoped>
@keyframes progressGrow {
    from { width: 0%; }
    to { width: var(--progress-target); }
}

.progress-bar {
    animation: progressGrow 1.2s ease-out forwards;
}
</style>
