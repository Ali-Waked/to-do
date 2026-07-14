<template>
    <AuthenticatedLayout :page-title="category.name">
        <Head :title="category.name" />
        <div class="max-w-7xl mx-auto space-y-8">
            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div>
                    <nav class="flex items-center gap-1 text-xs text-on-surface-variant/60 mb-2">
                        <Link :href="route('categories.index')" class="hover:text-primary transition-colors">Categories</Link>
                        <span class="material-symbols-outlined text-[12px]">chevron_right</span>
                        <span class="text-on-surface font-medium">{{ category.name }}</span>
                    </nav>
                    <div class="flex items-center gap-3">
                        <div class="w-1 h-10 rounded-full" :style="{ backgroundColor: category.color }"></div>
                        <div>
                            <h1 class="text-2xl font-bold tracking-tight text-on-surface">{{ category.name }}</h1>
                            <p class="text-sm text-on-surface-variant/70 mt-0.5">{{ category.description || 'No description' }}</p>
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <Link
                        :href="route('categories.edit', category.uuid)"
                        class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium rounded-xl border border-outline-variant/50 text-on-surface hover:bg-surface-container transition-colors"
                    >
                        <span class="material-symbols-outlined text-[18px]">edit</span>
                        Edit
                    </Link>
                    <button
                        @click="showDeleteModal = true"
                        class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium rounded-xl border border-error/30 text-error hover:bg-error-container/20 transition-colors cursor-pointer"
                    >
                        <span class="material-symbols-outlined text-[18px]">delete</span>
                        Delete
                    </button>
                </div>
            </div>

            <!-- Stats -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="rounded-2xl border border-outline-variant/30 bg-surface-container-lowest p-5 transition-all duration-200 hover:shadow-sm">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-primary/10 flex items-center justify-center text-primary">
                            <span class="material-symbols-outlined text-[22px]">trending_up</span>
                        </div>
                        <div>
                            <p class="text-2xl font-bold tracking-tight text-on-surface">{{ stats.progress }}%</p>
                            <p class="text-xs font-medium text-on-surface-variant/70">Completion Rate</p>
                        </div>
                    </div>
                </div>
                <div class="rounded-2xl border border-outline-variant/30 bg-surface-container-lowest p-5 transition-all duration-200 hover:shadow-sm">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-tertiary/10 flex items-center justify-center text-tertiary">
                            <span class="material-symbols-outlined text-[22px]">radio_button_unchecked</span>
                        </div>
                        <div>
                            <p class="text-2xl font-bold tracking-tight text-on-surface">{{ stats.active }}</p>
                            <p class="text-xs font-medium text-on-surface-variant/70">Active Tasks</p>
                        </div>
                    </div>
                </div>
                <div class="rounded-2xl border border-outline-variant/30 bg-surface-container-lowest p-5 transition-all duration-200 hover:shadow-sm">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-error/10 flex items-center justify-center text-error">
                            <span class="material-symbols-outlined text-[22px]">priority_high</span>
                        </div>
                        <div>
                            <p class="text-2xl font-bold tracking-tight text-on-surface">{{ stats.high }}</p>
                            <p class="text-xs font-medium text-on-surface-variant/70">High Priority</p>
                        </div>
                    </div>
                </div>
                <div class="rounded-2xl border border-outline-variant/30 bg-surface-container-lowest p-5 transition-all duration-200 hover:shadow-sm">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-warning/10 flex items-center justify-center text-warning">
                            <span class="material-symbols-outlined text-[22px]">schedule</span>
                        </div>
                        <div>
                            <p class="text-2xl font-bold tracking-tight text-on-surface">{{ stats.overdue }}</p>
                            <p class="text-xs font-medium text-on-surface-variant/70">Overdue</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tasks -->
            <div>
                <h2 class="text-lg font-semibold text-on-surface mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined text-[20px] text-on-surface-variant/60">checklist</span>
                    Tasks
                    <span class="text-sm font-normal text-on-surface-variant/60 bg-surface-container-high px-2 py-0.5 rounded-full">{{ tasks.length }} total</span>
                </h2>
                <div v-if="tasks.length === 0" class="rounded-2xl border border-dashed border-outline-variant/40 bg-surface-container-low/30 p-12 text-center">
                    <div class="w-14 h-14 rounded-xl bg-surface-container flex items-center justify-center mx-auto mb-4">
                        <span class="material-symbols-outlined text-2xl text-on-surface-variant/40">task_alt</span>
                    </div>
                    <p class="text-sm text-on-surface-variant/60">No tasks in this category yet.</p>
                </div>
                <div v-else class="space-y-2">
                    <div
                        v-for="task in tasks"
                        :key="task.id"
                        class="group flex items-center gap-4 rounded-xl border border-outline-variant/30 bg-surface-container-lowest p-4 transition-all duration-200 hover:border-outline-variant/60 hover:shadow-sm"
                    >
                        <div
                            class="w-6 h-6 rounded-full border-2 flex items-center justify-center shrink-0 transition-all duration-200 cursor-pointer"
                            :class="task.status === 'completed' ? 'bg-primary border-primary' : 'border-outline-variant hover:border-primary'"
                            @click="toggleTask(task)"
                        >
                            <span v-if="task.status === 'completed'" class="material-symbols-outlined text-on-primary text-sm">check</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2">
                                <span class="font-medium text-sm text-on-surface truncate" :class="task.status === 'completed' ? 'line-through opacity-50' : ''">{{ task.title }}</span>
                                <PriorityBadge :priority="task.priority" />
                            </div>
                            <div class="flex items-center gap-3 text-xs text-on-surface-variant/60 mt-1">
                                <span v-if="task.due_date" class="flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[12px]">calendar_today</span>
                                    {{ task.due_date }}
                                </span>
                                <span v-else class="flex items-center gap-1 opacity-50">
                                    <span class="material-symbols-outlined text-[12px]">event_busy</span>
                                    No date
                                </span>
                            </div>
                        </div>
                        <Link
                            :href="route('tasks.edit', task.id)"
                            class="opacity-0 group-hover:opacity-100 w-8 h-8 rounded-lg flex items-center justify-center text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-all"
                            :title="'Edit ' + task.title"
                        >
                            <span class="material-symbols-outlined text-[18px]">edit</span>
                        </Link>
                    </div>
                </div>
            </div>
        </div>

        <ConfirmDeleteModal
            :show="showDeleteModal"
            title="Delete Category"
            :item-name="category.name"
            description="This will permanently remove this category and its association with tasks."
            :loading="deleting"
            @close="showDeleteModal = false"
            @confirm="deleteCategory"
        />
    </AuthenticatedLayout>
</template>

<script setup>
import { ref } from 'vue'
import { Head, Link, router } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/Authenticated.vue'
import PriorityBadge from '@/Components/PriorityBadge.vue'
import ConfirmDeleteModal from '@/Components/ConfirmDeleteModal.vue'

const props = defineProps({
    category: { type: Object, required: true },
    tasks: { type: Array, default: () => [] },
    stats: { type: Object, default: () => ({ progress: 0, active: 0, high: 0, overdue: 0 }) },
})

const showDeleteModal = ref(false)
const deleting = ref(false)

function deleteCategory() {
    deleting.value = true
    router.delete(route('categories.destroy', props.category.uuid), {
        onSuccess: () => { showDeleteModal.value = false; deleting.value = false },
        onError: () => { deleting.value = false },
    })
}

function toggleTask(task) {
    const newStatus = task.status === 'completed' ? 'pending' : 'completed'
    router.put(route('tasks.update', task.id), {
        status: newStatus,
        title: task.title,
        priority: task.priority,
    }, {
        preserveScroll: true,
    })
}
</script>
