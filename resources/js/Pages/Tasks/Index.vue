<template>
    <AuthenticatedLayout page-title="Tasks">
        <Head title="Tasks" />
        <template #search>
            <div class="hidden sm:flex items-center bg-surface-container-high px-3 py-2 rounded-xl border border-outline-variant/30 focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/20 transition-all">
                <span class="material-symbols-outlined text-on-surface-variant/60 text-[20px] mr-2">search</span>
                <input v-model="search" @input="debouncedSearch" class="bg-transparent border-none focus:ring-0 text-sm placeholder:text-on-surface-variant/50 w-48 lg:w-64 outline-none text-on-surface" placeholder="Search tasks..." type="text" />
            </div>
        </template>
        <template #actions>
            <Link :href="route('tasks.create')" class="inline-flex items-center gap-2 bg-primary text-on-primary px-5 py-2.5 rounded-xl font-semibold text-sm shadow-sm hover:brightness-110 active:brightness-90 transition-all flex-shrink-0 cursor-pointer">
                <span class="material-symbols-outlined text-[18px]">add</span>
                New Task
            </Link>
        </template>

        <div class="max-w-5xl mx-auto space-y-6">
            <!-- Page Header -->
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-on-surface">Tasks</h2>
                <p class="text-sm text-on-surface-variant/70 mt-1">Manage and track your work.</p>
            </div>

            <!-- Status Filter Pills -->
            <div class="flex flex-wrap gap-2">
                <button @click="filterByStatus('all')" class="px-4 py-2 rounded-full text-sm font-medium transition-all duration-200 cursor-pointer" :class="currentStatus === 'all' ? 'bg-primary text-on-primary shadow-sm' : 'bg-surface-container-high text-on-surface-variant hover:bg-surface-container-highest'">
                    All Tasks <span class="ml-1 opacity-70">{{ tasks.total }}</span>
                </button>
                <button @click="filterByStatus('todo')" class="px-4 py-2 rounded-full text-sm font-medium transition-all duration-200 cursor-pointer" :class="currentStatus === 'todo' ? 'bg-blue-500 text-white shadow-sm dark:bg-blue-600' : 'bg-surface-container-high text-on-surface-variant hover:bg-surface-container-highest'">
                    To Do
                </button>
                <button @click="filterByStatus('in_progress')" class="px-4 py-2 rounded-full text-sm font-medium transition-all duration-200 cursor-pointer" :class="currentStatus === 'in_progress' ? 'bg-amber-500 text-white shadow-sm dark:bg-amber-600' : 'bg-surface-container-high text-on-surface-variant hover:bg-surface-container-highest'">
                    In Progress
                </button>
                <button @click="filterByStatus('completed')" class="px-4 py-2 rounded-full text-sm font-medium transition-all duration-200 cursor-pointer" :class="currentStatus === 'completed' ? 'bg-green-500 text-white shadow-sm dark:bg-green-600' : 'bg-surface-container-high text-on-surface-variant hover:bg-surface-container-highest'">
                    Completed
                </button>
            </div>

            <!-- Empty State -->
            <div v-if="tasks.data.length === 0 && !currentSearch && currentStatus === 'all'">
                <EmptyState icon="checklist" title="No tasks yet" description="Create your first task to get started.">
                    <Link :href="route('tasks.create')" class="mt-5 inline-flex items-center gap-2 bg-primary text-on-primary px-5 py-2.5 rounded-xl font-semibold text-sm shadow-sm hover:brightness-110 active:brightness-90 transition-all cursor-pointer">
                        <span class="material-symbols-outlined text-[18px]">add</span>
                        Create Task
                    </Link>
                </EmptyState>
            </div>

            <div v-else-if="tasks.data.length === 0 && (currentSearch || currentStatus !== 'all')" class="flex flex-col items-center justify-center py-16 text-center">
                <div class="w-16 h-16 rounded-2xl bg-surface-container flex items-center justify-center mb-5">
                    <span class="material-symbols-outlined text-3xl text-on-surface-variant/50">search_off</span>
                </div>
                <h3 class="text-lg font-semibold text-on-surface mb-1">No results found</h3>
                <p class="text-sm text-on-surface-variant/70">No tasks match your current filters.</p>
            </div>

            <!-- Task List -->
            <div v-else class="space-y-2">
                <div v-for="task in tasks.data" :key="task.id" class="bg-surface-container-lowest rounded-xl border transition-all duration-200" :class="expandedTask === task.uuid ? 'border-primary/30 shadow-sm' : 'border-outline-variant/30 hover:border-outline-variant/60'">
                    <!-- Task Header -->
                    <div @click="toggleExpand(task.uuid)" class="flex items-start gap-4 p-4 cursor-pointer select-none">
                        <!-- Status Toggle -->
                        <button @click.stop="toggleTaskStatus(task)" class="mt-0.5 shrink-0 cursor-pointer" :title="'Status: ' + task.status">
                            <span class="material-symbols-outlined text-[22px] transition-colors" :class="statusIconClass(task.status)">
                                {{ statusIcon(task.status) }}
                            </span>
                        </button>

                        <!-- Task Info -->
                        <div class="flex-grow min-w-0">
                            <div class="flex items-start justify-between gap-2">
                                <h3 class="font-semibold text-on-surface leading-snug" :class="{ 'line-through opacity-50': task.status === 'completed' }">
                                    {{ task.title }}
                                </h3>
                                <div class="flex items-center gap-2 shrink-0">
                                    <PriorityBadge :priority="task.priority" />
                                    <span class="material-symbols-outlined text-[18px] text-on-surface-variant/30 transition-transform duration-200" :class="{ 'rotate-180': expandedTask === task.uuid }">expand_more</span>
                                </div>
                            </div>

                            <p v-if="task.description" class="text-sm text-on-surface-variant/70 mt-1 line-clamp-1">{{ task.description }}</p>

                            <div class="flex flex-wrap items-center gap-3 mt-2 text-xs text-on-surface-variant/60">
                                <div v-if="task.due_date" class="flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[14px]">calendar_today</span>
                                    <span>{{ formatDate(task.due_date) }}</span>
                                </div>
                                <div v-if="task.category" class="flex items-center gap-1.5">
                                    <div class="w-2 h-2 rounded-full" :style="{ backgroundColor: task.category.color || 'var(--color-primary)' }"></div>
                                    <span>{{ task.category.name }}</span>
                                </div>
                                <div v-if="task.subtasks && task.subtasks.length > 0" class="flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[14px]">checklist</span>
                                    <span>{{ completedSubtasks(task) }}/{{ task.subtasks.length }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Expanded Panel -->
                    <transition
                        enter-active-class="transition-all duration-200 ease-out"
                        enter-from-class="max-h-0 opacity-0"
                        enter-to-class="max-h-[500px] opacity-100"
                        leave-active-class="transition-all duration-150 ease-in"
                        leave-from-class="max-h-[500px] opacity-100"
                        leave-to-class="max-h-0 opacity-0"
                    >
                        <div v-if="expandedTask === task.uuid" class="overflow-hidden">
                            <div class="px-4 pb-4 pt-0 border-t border-outline-variant/20">
                                <!-- Status Selector -->
                                <div class="mt-4 mb-4">
                                    <p class="text-[11px] font-semibold text-on-surface-variant/50 uppercase tracking-widest mb-2">Status</p>
                                    <div class="flex gap-2">
                                        <button v-for="s in statusOptions" :key="s.value" @click="updateTaskStatus(task, s.value)" class="flex items-center gap-2 px-3 py-2 rounded-xl text-sm font-medium transition-all border cursor-pointer" :class="task.status === s.value ? s.activeClass : 'border-outline-variant/30 text-on-surface-variant hover:bg-surface-container-high'">
                                            <span class="material-symbols-outlined text-[16px]">{{ s.icon }}</span>
                                            {{ s.label }}
                                        </button>
                                    </div>
                                </div>

                                <!-- Subtasks -->
                                <div v-if="task.subtasks && task.subtasks.length > 0">
                                    <p class="text-[11px] font-semibold text-on-surface-variant/50 uppercase tracking-widest mb-2">Subtasks</p>
                                    <div class="space-y-1">
                                        <div v-for="subtask in task.subtasks" :key="subtask.id" @click="toggleSubtask(subtask)" class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-surface-container transition-colors cursor-pointer group">
                                            <span class="material-symbols-outlined text-[18px] transition-colors" :class="subtask.is_completed ? 'text-green-500 dark:text-green-400' : 'text-on-surface-variant/30 group-hover:text-on-surface-variant/50'">
                                                {{ subtask.is_completed ? 'check_circle' : 'radio_button_unchecked' }}
                                            </span>
                                            <span class="text-sm transition-colors" :class="subtask.is_completed ? 'text-on-surface-variant line-through' : 'text-on-surface'">
                                                {{ subtask.title }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div v-else class="mt-4 text-sm text-on-surface-variant/40 italic">No subtasks</div>

                                <!-- Actions -->
                                <div class="flex items-center gap-2 mt-4 pt-3 border-t border-outline-variant/20">
                                    <Link :href="route('tasks.edit', task.uuid)" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium rounded-lg bg-surface-container-high text-on-surface hover:bg-surface-container-highest transition-colors cursor-pointer">
                                        <span class="material-symbols-outlined text-[14px]">edit</span>
                                        Edit
                                    </Link>
                                    <button @click="deleteTask(task)" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium rounded-lg text-error hover:bg-error-container/20 transition-colors cursor-pointer">
                                        <span class="material-symbols-outlined text-[14px]">delete</span>
                                        Delete
                                    </button>
                                </div>
                            </div>
                        </div>
                    </transition>
                </div>
            </div>

            <!-- Pagination -->
            <Pagination :data="tasks" />
        </div>

        <ConfirmDeleteModal
            :show="showDeleteModal"
            title="Delete Task"
            :item-name="taskToDelete?.title || ''"
            description="This will permanently remove this task and all its subtasks."
            :loading="deleting"
            @close="closeDeleteModal"
            @confirm="confirmDelete"
        />
    </AuthenticatedLayout>
</template>

<script setup>
import { ref, watch } from 'vue'
import { Head, Link, router, usePage } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/Authenticated.vue'
import PriorityBadge from '@/Components/PriorityBadge.vue'
import EmptyState from '@/Components/EmptyState.vue'
import ConfirmDeleteModal from '@/Components/ConfirmDeleteModal.vue'
import Pagination from '@/Components/Pagination.vue'

const props = defineProps({
    tasks: { type: Object, required: true },
    categories: { type: Array, default: () => [] },
    filters: { type: Object, default: () => ({}) },
})

const search = ref(props.filters.search || '')
const currentStatus = ref(props.filters.status || 'all')
const currentSearch = ref(props.filters.search || '')
const expandedTask = ref(null)
const showDeleteModal = ref(false)
const taskToDelete = ref(null)
const deleting = ref(false)

let searchTimeout = null

const statusOptions = [
    { value: 'todo', label: 'To Do', icon: 'radio_button_unchecked', activeClass: 'bg-blue-500/10 border-blue-500/30 text-blue-600 dark:bg-blue-500/20 dark:border-blue-400/30 dark:text-blue-400' },
    { value: 'in_progress', label: 'In Progress', icon: 'progress_activity', activeClass: 'bg-amber-500/10 border-amber-500/30 text-amber-600 dark:bg-amber-500/20 dark:border-amber-400/30 dark:text-amber-400' },
    { value: 'completed', label: 'Completed', icon: 'check_circle', activeClass: 'bg-green-500/10 border-green-500/30 text-green-600 dark:bg-green-500/20 dark:border-green-400/30 dark:text-green-400' },
]

function debouncedSearch() {
    clearTimeout(searchTimeout)
    searchTimeout = setTimeout(() => {
        applyFilters()
    }, 300)
}

function filterByStatus(status) {
    currentStatus.value = status
    applyFilters()
}

function applyFilters() {
    currentSearch.value = search.value
    const params = {}
    if (currentStatus.value !== 'all') params.status = currentStatus.value
    if (search.value) params.search = search.value

    router.get(route('tasks.index'), params, {
        preserveScroll: true,
        preserveState: true,
    })
}

function toggleExpand(uuid) {
    expandedTask.value = expandedTask.value === uuid ? null : uuid
}

function statusIcon(status) {
    return { todo: 'radio_button_unchecked', in_progress: 'progress_activity', completed: 'check_circle' }[status] || 'radio_button_unchecked'
}

function statusIconClass(status) {
    return { todo: 'text-blue-500 dark:text-blue-400', in_progress: 'text-amber-500 dark:text-amber-400', completed: 'text-green-500 dark:text-green-400' }[status] || ''
}

function completedSubtasks(task) {
    return task.subtasks?.filter(s => s.is_completed).length || 0
}

function formatDate(date) {
    if (!date) return ''
    const d = new Date(date)
    return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })
}

function toggleTaskStatus(task) {
    router.patch(route('tasks.toggle-status', task.uuid), {}, {
        preserveScroll: true,
    })
}

function updateTaskStatus(task, status) {
    router.patch(route('tasks.toggle-status', task.uuid), { status }, {
        preserveScroll: true,
    })
}

function toggleSubtask(subtask) {
    router.patch(route('subtasks.toggle', subtask.uuid), {}, {
        preserveScroll: true,
    })
}

function deleteTask(task) {
    taskToDelete.value = task
    showDeleteModal.value = true
}

function closeDeleteModal() {
    showDeleteModal.value = false
    taskToDelete.value = null
    deleting.value = false
}

function confirmDelete() {
    deleting.value = true
    router.delete(route('tasks.destroy', taskToDelete.value.uuid), {
        onFinish: () => closeDeleteModal(),
    })
}
</script>
