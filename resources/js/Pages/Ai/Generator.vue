<template>
    <AuthenticatedLayout page-title="AI Task Generator">
        <Head title="AI Task Generator" />

        <div class="max-w-4xl mx-auto space-y-8">
            <div>
                <h1 class="text-2xl font-bold text-on-surface">AI Task Generator</h1>
                <p class="text-sm text-on-surface-variant mt-1">Describe your idea and let AI break it down into actionable tasks.</p>
            </div>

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
                        v-if="generatedTasks.length > 0"
                        @click="resetAll"
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl font-medium text-sm text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-all cursor-pointer"
                    >
                        <span class="material-symbols-outlined text-[18px]">refresh</span>
                        Reset
                    </button>
                </div>
            </div>

            <div v-if="generatedTasks.length > 0" class="space-y-5">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-semibold text-on-surface">{{ projectTitle }}</h2>
                        <p class="text-sm text-on-surface-variant">{{ generatedTasks.length }} task{{ generatedTasks.length !== 1 ? 's' : '' }} generated. Select the ones you'd like to save.</p>
                    </div>
                    <button
                        @click="saveSelectedTasks"
                        :disabled="saving || selectedTasks.length === 0"
                        class="inline-flex items-center gap-2 bg-primary text-on-primary px-6 py-2.5 rounded-xl font-semibold text-sm shadow-sm hover:brightness-110 active:brightness-90 transition-all disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer"
                    >
                        <svg v-if="saving" class="animate-spin h-4 w-4" viewBox="0 0 24 24" fill="none">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" />
                        </svg>
                        <span class="material-symbols-outlined text-[18px]">save</span>
                        {{ saving ? 'Saving...' : `Save Selected (${selectedTasks.length})` }}
                    </button>
                </div>

                <div v-if="saveSuccess" class="bg-success/10 border border-success/30 rounded-xl px-4 py-3 text-sm text-success flex items-center gap-2">
                    <span class="material-symbols-outlined text-base">check_circle</span>
                    {{ saveSuccess }}
                </div>

                <div class="space-y-3">
                    <div
                        v-for="(task, index) in generatedTasks"
                        :key="index"
                        @click="toggleTask(index)"
                        class="bg-surface-container-lowest border border-outline-variant/30 rounded-xl p-4 transition-all hover:border-outline-variant cursor-pointer"
                        :class="{ 'ring-2 ring-primary/40 border-primary/40': selectedTasks.includes(index) }"
                    >
                        <div class="flex items-start gap-3">
                            <div
                                class="w-5 h-5 rounded-md border-2 mt-0.5 flex items-center justify-center shrink-0 transition-all"
                                :class="selectedTasks.includes(index) ? 'bg-primary border-primary text-on-primary' : 'border-outline-variant'"
                            >
                                <span v-if="selectedTasks.includes(index)" class="material-symbols-outlined text-[14px]">check</span>
                            </div>

                            <div class="flex-1 min-w-0">
                                <div class="flex items-start justify-between gap-2">
                                    <h3 class="text-sm font-semibold text-on-surface">{{ task.title }}</h3>
                                    <span
                                        class="shrink-0 text-[10px] font-semibold px-2 py-0.5 rounded-full uppercase tracking-wider"
                                        :class="priorityClass(task.priority)"
                                    >
                                        {{ task.priority }}
                                    </span>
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
                        </div>
                    </div>
                </div>
            </div>

            <div v-if="!loading && generatedTasks.length === 0 && !error">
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
import { ref } from 'vue'
import { Head, router } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/Authenticated.vue'

const idea = ref('')
const loading = ref(false)
const saving = ref(false)
const error = ref('')
const projectTitle = ref('')
const generatedTasks = ref([])
const selectedTasks = ref([])
const saveSuccess = ref('')

function priorityClass(priority) {
    const map = {
        high: 'text-red-600 bg-red-100 dark:bg-red-900/30',
        medium: 'text-yellow-600 bg-yellow-100 dark:bg-yellow-900/30',
        low: 'text-green-600 bg-green-100 dark:bg-green-900/30',
    }
    return map[priority?.toLowerCase()] || 'text-on-surface-variant bg-surface-container-high'
}

function toggleTask(index) {
    const pos = selectedTasks.value.indexOf(index)
    if (pos === -1) {
        selectedTasks.value.push(index)
    } else {
        selectedTasks.value.splice(pos, 1)
    }
}

async function generateTasks() {
    if (!idea.value.trim()) return

    loading.value = true
    error.value = ''
    generatedTasks.value = []
    selectedTasks.value = []
    saveSuccess.value = ''

    try {
        const response = await fetch('/api/ai/tasks/generate', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            body: JSON.stringify({ idea: idea.value.trim() }),
        })

        const result = await response.json()

        if (!response.ok) {
            error.value = result.message || 'Failed to generate tasks. Please try again.'
            return
        }

        if (result.success && result.data) {
            projectTitle.value = result.data.title || 'Generated Tasks'
            generatedTasks.value = result.data.tasks || []
        } else {
            error.value = 'Unexpected response format.'
        }
    } catch (e) {
        error.value = 'Network error. Please check your connection and try again.'
    } finally {
        loading.value = false
    }
}

async function saveSelectedTasks() {
    if (selectedTasks.value.length === 0) return

    saving.value = true
    saveSuccess.value = ''

    const tasksToSave = selectedTasks.value.map(i => ({
        title: generatedTasks.value[i].title,
        description: generatedTasks.value[i].description || '',
        priority: generatedTasks.value[i].priority || 'medium',
        category_name: generatedTasks.value[i].category || null,
        subtasks: generatedTasks.value[i].subtasks || [],
    }))

    try {
        const response = await fetch('/api/ai/tasks/save', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            body: JSON.stringify({ tasks: tasksToSave }),
        })

        const result = await response.json()

        if (!response.ok) {
            error.value = result.message || 'Failed to save tasks.'
            return
        }

        if (result.success) {
            saveSuccess.value = result.message || 'Tasks saved successfully!'
            selectedTasks.value = []
            generatedTasks.value = []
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
    generatedTasks.value = []
    selectedTasks.value = []
    error.value = ''
    saveSuccess.value = ''
    projectTitle.value = ''
}
</script>
