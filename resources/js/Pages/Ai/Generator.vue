<template>
    <AuthenticatedLayout page-title="AI Task Generator">
        <Head title="AI Task Generator" />

        <div class="max-w-4xl mx-auto space-y-8">
            <!-- Header -->
            <div>
                <h1 class="text-2xl font-bold text-on-surface">AI Task Generator</h1>
                <p class="text-sm text-on-surface-variant mt-1">Describe your idea and let AI break it down into actionable tasks.</p>
            </div>

            <!-- Input Section -->
            <div class="bg-surface-container-lowest border border-outline-variant/70 rounded-2xl p-6 space-y-4">
                <div class="space-y-1">
                    <label class="text-sm font-medium text-on-surface">What do you want to build?</label>
                    <p class="text-xs text-on-surface-variant">Describe a feature, project, use case, or goal.</p>
                </div>

                <textarea
                    v-model="idea"
                    rows="4"
                    placeholder="e.g. Build an online booking system"
                    class="w-full bg-surface-container-low border border-outline-variant/50 rounded-xl px-4 py-3.5 text-sm text-on-surface placeholder:text-on-surface-variant/30 resize-none focus:border-primary/50 focus:ring-2 focus:ring-primary/10 outline-none transition-all"
                />

                <div v-if="error" class="text-sm text-error flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-base">error</span>
                    {{ error }}
                </div>

                <div class="flex items-center gap-3">
                    <button
                        @click="generateTasks"
                        :disabled="loading || !idea.trim()"
                        class="inline-flex items-center gap-2 bg-primary text-on-primary px-6 py-2.5 rounded-xl font-semibold text-sm shadow-sm hover:brightness-110 active:brightness-90 transition-all disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer"
                    >
                        <svg v-if="loading" class="animate-spin h-4 w-4" viewBox="0 0 24 24" fill="none">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" />
                        </svg>
                        <span v-if="!loading" class="material-symbols-outlined text-[18px]">auto_awesome</span>
                        {{ loading ? 'Generating...' : 'Generate Tasks' }}
                    </button>

                    <button
                        v-if="tasks.length > 0"
                        @click="resetAll"
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl font-medium text-sm text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-all cursor-pointer"
                    >
                        <span class="material-symbols-outlined text-[18px]">refresh</span>
                        Reset
                    </button>
                </div>
            </div>

            <!-- Success Message (persists after save) -->
            <div v-if="saveSuccess" class="bg-success/10 border border-success/30 rounded-2xl px-5 py-4 text-sm text-success flex items-center gap-3">
                <span class="material-symbols-outlined text-xl">check_circle</span>
                <div class="flex-1">
                    <p class="font-semibold">{{ saveSuccess }}</p>
                </div>
                <button @click="saveSuccess = ''" class="text-success/60 hover:text-success transition-colors cursor-pointer">
                    <span class="material-symbols-outlined text-[18px]">close</span>
                </button>
            </div>

            <!-- Generated Tasks -->
            <div v-if="tasks.length > 0" class="space-y-5">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-semibold text-on-surface">{{ projectTitle }}</h2>
                        <p class="text-sm text-on-surface-variant">{{ tasks.length }} task{{ tasks.length !== 1 ? 's' : '' }}. Edit, reorder, then save.</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <button
                            @click="addNewTask"
                            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl font-medium text-sm text-primary border border-primary/30 hover:bg-primary/5 transition-all cursor-pointer"
                        >
                            <span class="material-symbols-outlined text-[18px]">add</span>
                            Add Task
                        </button>
                        <button
                            @click="saveAllTasks"
                            :disabled="saving"
                            class="inline-flex items-center gap-2 bg-primary text-on-primary px-6 py-2.5 rounded-xl font-semibold text-sm shadow-sm hover:brightness-110 active:brightness-90 transition-all disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer"
                        >
                            <svg v-if="saving" class="animate-spin h-4 w-4" viewBox="0 0 24 24" fill="none">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" />
                            </svg>
                            <span class="material-symbols-outlined text-[18px]">save</span>
                            {{ saving ? 'Saving...' : 'Save All Tasks' }}
                        </button>
                    </div>
                </div>

                <!-- Task Cards -->
                <div class="space-y-4">
                    <div
                        v-for="(task, index) in tasks"
                        :key="index"
                        class="bg-surface-container-lowest border rounded-2xl transition-all"
                        :class="editingIndex === index ? 'border-primary/40 ring-2 ring-primary/10' : 'border-outline-variant/30 hover:border-outline-variant'"
                    >
                        <!-- View Mode -->
                        <div v-if="editingIndex !== index" class="p-4">
                            <div class="flex items-start gap-3">
                                <!-- Drag Handle -->
                                <div class="flex flex-col items-center gap-1 pt-1">
                                    <button @click="moveTask(index, -1)" :disabled="index === 0" class="text-on-surface-variant/40 hover:text-on-surface disabled:opacity-30 cursor-pointer"><span class="material-symbols-outlined text-[16px]">keyboard_arrow_up</span></button>
                                    <span class="material-symbols-outlined text-[16px] text-on-surface-variant/30">drag_indicator</span>
                                    <button @click="moveTask(index, 1)" :disabled="index === tasks.length - 1" class="text-on-surface-variant/40 hover:text-on-surface disabled:opacity-30 cursor-pointer"><span class="material-symbols-outlined text-[16px]">keyboard_arrow_down</span></button>
                                </div>

                                <div class="flex-1 min-w-0">
                                    <div class="flex items-start justify-between gap-2">
                                        <h3 class="text-sm font-semibold text-on-surface">{{ task.title }}</h3>
                                        <div class="flex items-center gap-1 shrink-0">
                                            <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full uppercase" :class="priorityClass(task.priority)">{{ task.priority }}</span>
                                        </div>
                                    </div>
                                    <p v-if="task.description" class="text-xs text-on-surface-variant mt-1.5 line-clamp-2">{{ task.description }}</p>
                                    <div class="flex items-center gap-3 mt-2 flex-wrap">
                                        <div v-if="task.estimated_time" class="flex items-center gap-1">
                                            <span class="material-symbols-outlined text-[14px] text-on-surface-variant/60">schedule</span>
                                            <span class="text-[11px] text-on-surface-variant/70">{{ task.estimated_time }}</span>
                                        </div>
                                        <div v-if="task.category" class="flex items-center gap-1">
                                            <span class="material-symbols-outlined text-[14px] text-primary/60">label</span>
                                            <span class="text-[11px] text-primary/80 font-medium">{{ task.category }}</span>
                                        </div>
                                    </div>
                                    <div v-if="task.subtasks && task.subtasks.length > 0" class="mt-3 space-y-1">
                                        <div v-for="(st, si) in task.subtasks" :key="si" class="flex items-center gap-2 text-xs text-on-surface-variant/80">
                                            <span class="w-1 h-1 rounded-full bg-on-surface-variant/30 shrink-0" />
                                            {{ st }}
                                        </div>
                                    </div>
                                </div>

                                <!-- Actions -->
                                <div class="flex items-center gap-1 shrink-0">
                                    <button @click="startEdit(index)" class="p-1.5 rounded-lg text-on-surface-variant/60 hover:text-primary hover:bg-primary/5 transition-all cursor-pointer" title="Edit">
                                        <span class="material-symbols-outlined text-[18px]">edit</span>
                                    </button>
                                    <button @click="duplicateTask(index)" class="p-1.5 rounded-lg text-on-surface-variant/60 hover:text-on-surface hover:bg-surface-container-high transition-all cursor-pointer" title="Duplicate">
                                        <span class="material-symbols-outlined text-[18px]">content_copy</span>
                                    </button>
                                    <button @click="removeTask(index)" class="p-1.5 rounded-lg text-on-surface-variant/60 hover:text-error hover:bg-error/5 transition-all cursor-pointer" title="Delete">
                                        <span class="material-symbols-outlined text-[18px]">delete</span>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Edit Mode -->
                        <div v-else class="p-5 space-y-4">
                            <!-- Title -->
                            <div class="space-y-1">
                                <label class="text-xs font-medium text-on-surface-variant">Title</label>
                                <input
                                    v-model="editForm.title"
                                    type="text"
                                    class="w-full bg-surface-container-low border border-outline-variant/50 rounded-lg px-3 py-2 text-sm text-on-surface focus:border-primary/50 focus:ring-2 focus:ring-primary/10 outline-none transition-all"
                                    placeholder="Task title"
                                />
                            </div>

                            <!-- Description -->
                            <div class="space-y-1">
                                <label class="text-xs font-medium text-on-surface-variant">Description</label>
                                <textarea
                                    v-model="editForm.description"
                                    rows="3"
                                    class="w-full bg-surface-container-low border border-outline-variant/50 rounded-lg px-3 py-2 text-sm text-on-surface placeholder:text-on-surface-variant/30 resize-none focus:border-primary/50 focus:ring-2 focus:ring-primary/10 outline-none transition-all"
                                    placeholder="What does this task involve?"
                                />
                            </div>

                            <!-- Priority + Estimated Time -->
                            <div class="grid grid-cols-2 gap-3">
                                <div class="space-y-1">
                                    <label class="text-xs font-medium text-on-surface-variant">Priority</label>
                                    <select v-model="editForm.priority" class="w-full bg-surface-container-low border border-outline-variant/50 rounded-lg px-3 py-2 text-sm text-on-surface focus:border-primary/50 outline-none transition-all">
                                        <option value="low">Low</option>
                                        <option value="medium">Medium</option>
                                        <option value="high">High</option>
                                    </select>
                                </div>
                                <div class="space-y-1">
                                    <label class="text-xs font-medium text-on-surface-variant">Estimated Time</label>
                                    <input
                                        v-model="editForm.estimated_time"
                                        type="text"
                                        class="w-full bg-surface-container-low border border-outline-variant/50 rounded-lg px-3 py-2 text-sm text-on-surface placeholder:text-on-surface-variant/30 focus:border-primary/50 outline-none transition-all"
                                        placeholder="e.g. 2 hours"
                                    />
                                </div>
                            </div>

                            <!-- Category -->
                            <div class="space-y-1">
                                <label class="text-xs font-medium text-on-surface-variant">Category</label>
                                <div class="flex items-center gap-2">
                                    <select v-model="editForm.category" class="flex-1 bg-surface-container-low border border-outline-variant/50 rounded-lg px-3 py-2 text-sm text-on-surface focus:border-primary/50 outline-none transition-all">
                                        <option value="">No category</option>
                                        <option v-for="cat in categories" :key="cat.id" :value="cat.name">{{ cat.name }}</option>
                                    </select>
                                    <input
                                        v-model="editForm.newCategory"
                                        type="text"
                                        class="w-40 bg-surface-container-low border border-outline-variant/50 rounded-lg px-3 py-2 text-sm text-on-surface placeholder:text-on-surface-variant/30 focus:border-primary/50 outline-none transition-all"
                                        placeholder="Or type new..."
                                    />
                                </div>
                            </div>

                            <!-- Subtasks -->
                            <div class="space-y-2">
                                <div class="flex items-center justify-between">
                                    <label class="text-xs font-medium text-on-surface-variant">Subtasks</label>
                                    <button @click="addSubtask" class="text-xs text-primary font-medium hover:underline cursor-pointer">+ Add subtask</button>
                                </div>
                                <div v-if="editForm.subtasks.length === 0" class="text-xs text-on-surface-variant/50 italic py-2">No subtasks yet</div>
                                <div v-for="(sub, si) in editForm.subtasks" :key="si" class="flex items-center gap-2">
                                    <span class="w-1 h-1 rounded-full bg-on-surface-variant/30 shrink-0" />
                                    <input
                                        v-model="editForm.subtasks[si]"
                                        type="text"
                                        class="flex-1 bg-surface-container-low border border-outline-variant/50 rounded-lg px-3 py-1.5 text-sm text-on-surface focus:border-primary/50 outline-none transition-all"
                                        placeholder="Subtask..."
                                    />
                                    <button @click="removeSubtask(si)" class="p-1 rounded text-on-surface-variant/40 hover:text-error transition-colors cursor-pointer">
                                        <span class="material-symbols-outlined text-[16px]">close</span>
                                    </button>
                                </div>
                            </div>

                            <!-- Save / Cancel -->
                            <div class="flex items-center justify-end gap-2 pt-2 border-t border-outline-variant/20">
                                <button @click="cancelEdit" class="px-4 py-2 rounded-lg text-sm font-medium text-on-surface-variant hover:bg-surface-container-high transition-all cursor-pointer">Cancel</button>
                                <button @click="saveEdit" class="px-4 py-2 rounded-lg text-sm font-semibold bg-primary text-on-primary hover:brightness-110 transition-all cursor-pointer">Save Changes</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Empty State -->
            <div v-if="!loading && tasks.length === 0 && !error">
                <div class="flex flex-col items-center justify-center py-16 text-center">
                    <div class="w-16 h-16 bg-surface-container-high rounded-full flex items-center justify-center mb-4">
                        <span class="material-symbols-outlined text-3xl text-on-surface-variant">auto_awesome</span>
                    </div>
                    <h3 class="text-lg font-semibold text-on-surface mb-1">Ready when you are</h3>
                    <p class="text-sm text-on-surface-variant">Enter your idea above and generate a structured task breakdown.</p>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { ref, reactive } from 'vue'
import { Head } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/Authenticated.vue'

const props = defineProps({
    categories: { type: Array, default: () => [] },
})

const idea = ref('')
const loading = ref(false)
const saving = ref(false)
const error = ref('')
const projectTitle = ref('')
const tasks = ref([])
const saveSuccess = ref('')

// Edit state
const editingIndex = ref(null)
const editForm = reactive({
    title: '',
    description: '',
    priority: 'medium',
    estimated_time: '',
    category: '',
    newCategory: '',
    subtasks: [],
})

function priorityClass(priority) {
    const map = {
        high: 'text-red-600 bg-red-100 dark:bg-red-900/30',
        medium: 'text-yellow-600 bg-yellow-100 dark:bg-yellow-900/30',
        low: 'text-green-600 bg-green-100 dark:bg-green-900/30',
    }
    return map[priority?.toLowerCase()] || 'text-on-surface-variant bg-surface-container-high'
}

// ---- Edit Functions ----

function startEdit(index) {
    const t = tasks.value[index]
    editingIndex.value = index
    editForm.title = t.title
    editForm.description = t.description || ''
    editForm.priority = t.priority || 'medium'
    editForm.estimated_time = t.estimated_time || ''
    editForm.category = t.category || ''
    editForm.newCategory = ''
    editForm.subtasks = t.subtasks ? [...t.subtasks] : []
}

function saveEdit() {
    if (!editForm.title.trim()) return
    const t = tasks.value[editingIndex.value]
    t.title = editForm.title.trim()
    t.description = editForm.description.trim()
    t.priority = editForm.priority
    t.estimated_time = editForm.estimated_time.trim()
    t.category = editForm.newCategory.trim() || editForm.category
    t.subtasks = editForm.subtasks.filter(s => s.trim()).map(s => s.trim())
    editingIndex.value = null
}

function cancelEdit() {
    editingIndex.value = null
}

function addSubtask() {
    editForm.subtasks.push('')
}

function removeSubtask(index) {
    editForm.subtasks.splice(index, 1)
}

function addNewTask() {
    tasks.value.push({
        title: 'New Task',
        description: '',
        priority: 'medium',
        estimated_time: '',
        category: '',
        subtasks: [],
    })
    startEdit(tasks.value.length - 1)
}

function duplicateTask(index) {
    const copy = JSON.parse(JSON.stringify(tasks.value[index]))
    copy.title = copy.title + ' (copy)'
    tasks.value.splice(index + 1, 0, copy)
}

function removeTask(index) {
    tasks.value.splice(index, 1)
    if (editingIndex.value === index) editingIndex.value = null
    else if (editingIndex.value > index) editingIndex.value--
}

function moveTask(index, direction) {
    const newIndex = index + direction
    if (newIndex < 0 || newIndex >= tasks.value.length) return
    const temp = tasks.value[index]
    tasks.value[index] = tasks.value[newIndex]
    tasks.value[newIndex] = temp
    if (editingIndex.value === index) editingIndex.value = newIndex
    else if (editingIndex.value === newIndex) editingIndex.value = index
}

// ---- Generate & Save ----

async function generateTasks() {
    if (!idea.value.trim()) return
    loading.value = true
    error.value = ''
    tasks.value = []
    saveSuccess.value = ''

    try {
        const response = await fetch('/api/ai/tasks/generate', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
            body: JSON.stringify({ idea: idea.value.trim() }),
        })
        const result = await response.json()
        if (!response.ok) {
            error.value = result.message || 'Failed to generate tasks.'
            return
        }
        if (result.success && result.data) {
            projectTitle.value = result.data.title || 'Generated Tasks'
            tasks.value = result.data.tasks || []
        } else {
            error.value = 'Unexpected response format.'
        }
    } catch (e) {
        error.value = 'Network error. Please check your connection.'
    } finally {
        loading.value = false
    }
}

async function saveAllTasks() {
    if (tasks.value.length === 0) return
    saving.value = true
    saveSuccess.value = ''
    error.value = ''

    const tasksToSave = tasks.value.map(t => ({
        title: t.title,
        description: t.description || '',
        priority: t.priority || 'medium',
        category_name: t.category || null,
        subtasks: t.subtasks || [],
    }))

    try {
        const response = await fetch('/api/ai/tasks/save', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
            body: JSON.stringify({ tasks: tasksToSave }),
        })
        const result = await response.json()
        if (!response.ok) {
            error.value = result.message || 'Failed to save tasks.'
            return
        }
        if (result.success) {
            saveSuccess.value = result.message || 'Tasks saved successfully!'
            tasks.value = []
            projectTitle.value = ''
            idea.value = ''
        }
    } catch (e) {
        error.value = 'Network error. Failed to save tasks.'
    } finally {
        saving.value = false
    }
}

function resetAll() {
    idea.value = ''
    tasks.value = []
    error.value = ''
    saveSuccess.value = ''
    projectTitle.value = ''
    editingIndex.value = null
}
</script>
