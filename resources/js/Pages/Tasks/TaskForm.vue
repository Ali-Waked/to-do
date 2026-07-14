<template>
    <form @submit.prevent="submit">
        <div class="max-w-4xl mx-auto">
            <div class="flex items-center justify-between mb-8">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-xl bg-primary/10 flex items-center justify-center text-primary">
                        <span class="material-symbols-outlined text-2xl">{{ isEditing ? 'edit_note' : 'add_task' }}</span>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-on-surface">{{ isEditing ? 'Edit Task' : 'New Task' }}</h1>
                        <p class="text-sm text-on-surface-variant/70">{{ isEditing ? 'Update your task details below' : 'Fill in the details for your new task' }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <Link :href="route('tasks.index')" class="px-5 py-2.5 text-sm font-medium text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high rounded-xl transition-all duration-200 cursor-pointer">
                        Cancel
                    </Link>
                    <button type="submit" :disabled="form.processing" class="px-5 py-2.5 text-sm font-semibold text-on-primary bg-primary hover:bg-primary/90 rounded-xl transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer inline-flex items-center gap-2 shadow-sm hover:shadow-md">
                        <svg v-if="form.processing" class="animate-spin h-4 w-4" viewBox="0 0 24 24" fill="none">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" />
                        </svg>
                        <span v-if="!form.processing">{{ isEditing ? 'Save Task' : 'Create Task' }}</span>
                        <span v-else>{{ isEditing ? 'Saving...' : 'Creating...' }}</span>
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                <div class="lg:col-span-7 space-y-6">
                    <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/20 p-6 space-y-6">
                        <div class="space-y-1">
                            <input v-model="form.title" required placeholder="What needs to be done?" class="w-full bg-transparent border-none outline-none text-2xl font-semibold text-on-surface placeholder:text-on-surface-variant/30 p-0" />
                            <p v-if="form.errors.title" class="text-sm text-error flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-base">error</span>
                                {{ form.errors.title }}
                            </p>
                        </div>

                        <div class="space-y-1">
                            <textarea ref="descriptionRef" v-model="form.description" rows="4" placeholder="Describe your task..." @input="autoResize" class="w-full bg-surface-container-low rounded-xl px-4 py-3.5 text-sm text-on-surface placeholder:text-on-surface-variant/30 border border-outline-variant/50 focus:border-primary/50 focus:ring-2 focus:ring-primary/10 outline-none resize-none transition-all duration-200 leading-relaxed" />
                            <p v-if="form.errors.description" class="text-sm text-error flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-base">error</span>
                                {{ form.errors.description }}
                            </p>
                        </div>

                        <div class="space-y-3">
                            <div class="flex items-center justify-between">
                                <label class="text-xs font-medium text-on-surface-variant/70 uppercase tracking-wider flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-base">checklist</span>
                                    Subtasks
                                </label>
                                <span class="text-xs text-on-surface-variant/50">{{ subtaskCount }} step{{ subtaskCount !== 1 ? 's' : '' }}</span>
                            </div>
                            <div class="bg-surface-container-low rounded-xl border border-outline-variant/30 divide-y divide-outline-variant/20">
                                <div v-for="(subtask, index) in form.subtasks" :key="index" class="flex items-center gap-3 px-4 py-2.5 group">
                                    <span class="material-symbols-outlined text-lg text-on-surface-variant/30 group-hover:text-on-surface-variant/50 transition-colors shrink-0 cursor-pointer">radio_button_unchecked</span>
                                    <input v-model="form.subtasks[index].title" type="text" class="flex-1 bg-transparent border-none outline-none text-sm text-on-surface placeholder:text-on-surface-variant/30 py-1" placeholder="Add a step..." />
                                    <button type="button" @click="removeSubtask(index)" class="opacity-0 group-hover:opacity-100 text-on-surface-variant/30 hover:text-error transition-all duration-200 cursor-pointer shrink-0">
                                        <span class="material-symbols-outlined text-lg">remove_circle</span>
                                    </button>
                                </div>
                                <button type="button" @click="addSubtask" class="flex items-center gap-3 px-4 py-3 w-full text-sm text-primary hover:bg-surface-container-high transition-colors rounded-b-xl cursor-pointer">
                                    <span class="material-symbols-outlined text-lg">add_circle</span>
                                    Add Subtask
                                </button>
                            </div>
                        </div>

                        <div v-if="form.errors.subtasks" class="text-sm text-error flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-base">error</span>
                            {{ form.errors.subtasks }}
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-5 space-y-5">
                    <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/20 p-5 space-y-5">
                        <h3 class="text-xs font-semibold text-on-surface-variant/50 uppercase tracking-wider">Details</h3>

                        <div class="flex bg-surface-container rounded-xl p-1 gap-px">
                            <button type="button" v-for="s in statuses" :key="s.value" @click="form.status = s.value" class="flex-1 flex items-center justify-center gap-2 px-3 py-2 rounded-lg text-sm font-medium transition-all duration-200 cursor-pointer" :class="form.status === s.value ? 'bg-surface-container-lowest shadow-sm ' + s.activeColor : 'text-on-surface-variant hover:text-on-surface'">
                                <span class="material-symbols-outlined text-lg" :class="form.status === s.value ? s.iconClass : ''">{{ s.icon }}</span>
                                <span class="text-xs">{{ s.label }}</span>
                            </button>
                        </div>

                        <div class="space-y-1.5">
                            <label class="text-xs font-medium text-on-surface-variant/70 uppercase tracking-wider flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-base">calendar_today</span>
                                Due Date
                            </label>
                            <div class="relative">
                                <div class="absolute left-3.5 top-1/2 -translate-y-1/2 text-on-surface-variant/40 pointer-events-none">
                                    <span class="material-symbols-outlined text-lg">calendar_today</span>
                                </div>
                                <input v-model="form.due_date" type="date" class="w-full bg-surface-container-low border border-outline-variant/50 rounded-xl pl-10 pr-4 py-2.5 text-sm text-on-surface focus:border-primary/50 focus:ring-2 focus:ring-primary/10 outline-none transition-all duration-200 cursor-pointer" />
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <label class="text-xs font-medium text-on-surface-variant/70 uppercase tracking-wider flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-base">schedule</span>
                                Reminder
                            </label>
                            <div class="relative">
                                <div class="absolute left-3.5 top-1/2 -translate-y-1/2 text-on-surface-variant/40 pointer-events-none">
                                    <span class="material-symbols-outlined text-lg">schedule</span>
                                </div>
                                <input v-model="form.reminder_time" type="time" class="w-full bg-surface-container-low border border-outline-variant/50 rounded-xl pl-10 pr-4 py-2.5 text-sm text-on-surface focus:border-primary/50 focus:ring-2 focus:ring-primary/10 outline-none transition-all duration-200 cursor-pointer" />
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <label class="text-xs font-medium text-on-surface-variant/70 uppercase tracking-wider flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-base">label</span>
                                Category
                            </label>
                            <div class="relative">
                                <div class="absolute left-3.5 top-1/2 -translate-y-1/2 text-on-surface-variant/40 pointer-events-none">
                                    <span class="material-symbols-outlined text-lg">label</span>
                                </div>
                                <select v-model="form.category_id" class="w-full bg-surface-container-low border border-outline-variant/50 rounded-xl pl-10 pr-10 py-2.5 text-sm text-on-surface appearance-none focus:border-primary/50 focus:ring-2 focus:ring-primary/10 outline-none transition-all duration-200 cursor-pointer">
                                    <option value="" class="text-on-surface-variant">No category</option>
                                    <option v-for="cat in categories" :key="cat.id" :value="cat.id" class="text-on-surface">{{ cat.name }}</option>
                                </select>
                                <div class="absolute right-3.5 top-1/2 -translate-y-1/2 text-on-surface-variant/40 pointer-events-none">
                                    <span class="material-symbols-outlined text-lg">expand_more</span>
                                </div>
                            </div>
                            <p v-if="form.errors.category_id" class="text-sm text-error flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-base">error</span>
                                {{ form.errors.category_id }}
                            </p>
                        </div>

                        <div class="space-y-2">
                            <label class="text-xs font-medium text-on-surface-variant/70 uppercase tracking-wider flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-base">flag</span>
                                Priority
                            </label>
                            <div class="grid grid-cols-3 gap-2">
                                <button type="button" v-for="p in priorities" :key="p.value" @click="form.priority = p.value" class="relative flex flex-col items-center gap-1.5 p-3 rounded-xl border-2 transition-all duration-200 cursor-pointer" :class="form.priority === p.value ? p.activeClass : 'border-outline-variant/40 bg-surface-container-low hover:border-outline-variant hover:bg-surface-container-high'">
                                    <span class="material-symbols-outlined text-xl" :class="form.priority === p.value ? p.iconActiveClass : 'text-on-surface-variant/50'">{{ p.icon }}</span>
                                    <span class="text-xs font-medium" :class="form.priority === p.value ? p.textActiveClass : 'text-on-surface-variant'">{{ p.label }}</span>
                                </button>
                            </div>
                            <p v-if="form.errors.priority" class="text-sm text-error flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-base">error</span>
                                {{ form.errors.priority }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</template>

<script setup>
import { ref, computed, nextTick } from 'vue'
import { Link, useForm } from '@inertiajs/vue3'

const props = defineProps({
    categories: { type: Array, default: () => [] },
    task: { type: Object, default: null },
})

const descriptionRef = ref(null)

const isEditing = computed(() => !!props.task)

const statuses = [
    { value: 'todo', label: 'Todo', icon: 'radio_button_unchecked', iconClass: '', activeColor: 'text-on-surface' },
    { value: 'in_progress', label: 'In Progress', icon: 'progress_activity', iconClass: 'text-amber-500', activeColor: 'text-amber-600 dark:text-amber-400' },
    { value: 'completed', label: 'Completed', icon: 'check_circle', iconClass: 'text-green-500', activeColor: 'text-green-600 dark:text-green-400' },
]

const priorities = [
    {
        value: 'low',
        label: 'Low',
        icon: 'arrow_downward',
        activeClass: 'border-green-500/40 bg-green-50 dark:bg-green-900/15',
        textActiveClass: 'text-green-700 dark:text-green-400',
        iconActiveClass: 'text-green-500',
        dotClass: 'bg-green-500',
    },
    {
        value: 'medium',
        label: 'Medium',
        icon: 'remove',
        activeClass: 'border-yellow-500/40 bg-yellow-50 dark:bg-yellow-900/15',
        textActiveClass: 'text-yellow-700 dark:text-yellow-400',
        iconActiveClass: 'text-yellow-500',
        dotClass: 'bg-yellow-500',
    },
    {
        value: 'high',
        label: 'High',
        icon: 'arrow_upward',
        activeClass: 'border-red-500/40 bg-red-50 dark:bg-red-900/15',
        textActiveClass: 'text-red-700 dark:text-red-400',
        iconActiveClass: 'text-red-500',
        dotClass: 'bg-red-500',
    },
]

const form = useForm({
    title: props.task?.title || '',
    description: props.task?.description || '',
    status: props.task?.status || 'todo',
    category_id: props.task?.category_id || '',
    priority: props.task?.priority || 'medium',
    due_date: props.task?.due_date || '',
    reminder_time: props.task?.reminder_time || '',
    subtasks: props.task?.subtasks?.map(s => ({ title: s.title, is_completed: s.is_completed })) || [{ title: '', is_completed: false }],
})

const subtaskCount = computed(() => form.subtasks.filter(s => s.title.trim()).length)

function autoResize() {
    const el = descriptionRef.value
    if (!el) return
    el.style.height = 'auto'
    el.style.height = el.scrollHeight + 'px'
}

function addSubtask() {
    form.subtasks.push({ title: '', is_completed: false })
}

function removeSubtask(index) {
    if (form.subtasks.length > 1) {
        form.subtasks.splice(index, 1)
    }
}

function submit() {
    if (isEditing.value) {
        form.put(route('tasks.update', props.task.uuid))
    } else {
        form.post(route('tasks.store'))
    }
}
</script>
