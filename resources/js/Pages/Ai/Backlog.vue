<template>
    <AuthenticatedLayout page-title="Agile Sprint Planner">
        <Head title="Agile Sprint Planner" />

        <div class="max-w-5xl mx-auto space-y-8">
            <div>
                <h1 class="text-2xl font-bold text-on-surface">Agile Sprint Planner</h1>
                <p class="text-sm text-on-surface-variant mt-1">Generate a complete product backlog and sprint plan from any project idea.</p>
            </div>

            <div class="bg-surface-container-lowest border border-outline-variant/70 rounded-2xl p-6 space-y-4">
                <div class="space-y-1">
                    <label class="text-sm font-medium text-on-surface">Project Idea</label>
                    <p class="text-xs text-on-surface-variant">Describe your project, feature, or product idea.</p>
                </div>

                <textarea
                    v-model="idea"
                    rows="4"
                    placeholder="e.g. Create an e-commerce mobile application"
                    class="w-full bg-surface-container-low border border-outline-variant/50 rounded-xl px-4 py-3.5 text-sm text-on-surface placeholder:text-on-surface-variant/30 resize-none focus:border-primary/50 focus:ring-2 focus:ring-primary/10 outline-none transition-all"
                />

                <div class="flex items-center gap-4 flex-wrap">
                    <div class="space-y-1">
                        <label class="text-xs font-medium text-on-surface-variant mr-1">Sprint Duration:</label>
                        <select
                            v-model="sprintDuration"
                            class="bg-surface-container-low border border-outline-variant/50 rounded-xl px-4 py-2.5 text-sm text-on-surface focus:border-primary/50 focus:ring-2 focus:ring-primary/10 outline-none transition-all appearance-none cursor-pointer"
                        >
                            <option value="1 week">1 week</option>
                            <option value="2 weeks" selected>2 weeks</option>
                            <option value="3 weeks">3 weeks</option>
                            <option value="1 month">1 month</option>
                        </select>
                    </div>

                    <button
                        @click="generateBacklog"
                        :disabled="loading || !idea.trim()"
                        class="inline-flex items-center gap-2 bg-primary text-on-primary px-6 py-2.5 rounded-xl font-semibold text-sm shadow-sm hover:brightness-110 active:brightness-90 transition-all disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer"
                    >
                        <svg v-if="loading" class="animate-spin h-4 w-4" viewBox="0 0 24 24" fill="none">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" />
                        </svg>
                        <span v-if="!loading" class="material-symbols-outlined text-[18px]">auto_awesome</span>
                        {{ loading ? 'Generating...' : 'Generate Backlog' }}
                    </button>
                </div>

                <div v-if="error" class="text-sm text-error flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-base">error</span>
                    {{ error }}
                </div>
            </div>

            <div v-if="!loading && !result && !error">
                <div class="flex flex-col items-center justify-center py-16 text-center">
                    <div class="w-16 h-16 bg-surface-container-high rounded-full flex items-center justify-center mb-4">
                        <span class="material-symbols-outlined text-3xl text-on-surface-variant">sprint</span>
                    </div>
                    <h3 class="text-lg font-semibold text-on-surface mb-1">Plan your sprints</h3>
                    <p class="text-sm text-on-surface-variant">Enter your project idea and generate a complete agile backlog with epics, user stories, and sprint plans.</p>
                </div>
            </div>

            <div v-if="result" class="space-y-8">
                <div class="flex items-center justify-between flex-wrap gap-3">
                    <div>
                        <h2 class="text-xl font-bold text-on-surface">Generated Backlog</h2>
                        <p class="text-sm text-on-surface-variant">Based on: "{{ idea }}"</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <button @click="resetAll" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl font-medium text-sm text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-all cursor-pointer">
                            <span class="material-symbols-outlined text-[18px]">refresh</span>
                            Reset
                        </button>
                        <button
                            @click="showSaveModal = true"
                            :disabled="saving"
                            class="inline-flex items-center gap-2 bg-primary text-on-primary px-5 py-2.5 rounded-xl font-semibold text-sm shadow-sm hover:brightness-110 active:brightness-90 transition-all disabled:opacity-50 cursor-pointer"
                        >
                            <span class="material-symbols-outlined text-[18px]">save</span>
                            Save to Project
                        </button>
                    </div>
                </div>

                <!-- Success message -->
                <div v-if="saveSuccess" class="bg-success/10 border border-success/30 rounded-xl p-4 flex items-center gap-2 text-success text-sm font-medium">
                    <span class="material-symbols-outlined text-lg">check_circle</span>
                    {{ saveSuccess }}
                </div>

                <div v-if="result.epics && result.epics.length > 0" class="space-y-5">
                    <h3 class="text-lg font-semibold text-on-surface flex items-center gap-2">
                        <span class="material-symbols-outlined text-xl text-primary">layers</span>
                        Epics ({{ result.epics.length }})
                    </h3>

                    <div v-for="(epic, ei) in result.epics" :key="ei" class="bg-surface-container-lowest border border-outline-variant/70 rounded-2xl p-5 space-y-4">
                        <div class="flex items-start gap-3">
                            <div class="w-9 h-9 rounded-xl bg-primary/10 flex items-center justify-center text-primary shrink-0">
                                <span class="material-symbols-outlined text-lg">hub</span>
                            </div>
                            <div class="flex-1">
                                <h4 class="text-base font-semibold text-on-surface">{{ epic.name }}</h4>
                                <p v-if="epic.description" class="text-sm text-on-surface-variant mt-1">{{ epic.description }}</p>
                            </div>
                        </div>

                        <div v-if="epic.user_stories && epic.user_stories.length > 0" class="space-y-3 pl-12">
                            <div v-for="(story, si) in epic.user_stories" :key="si" class="bg-surface-container-low rounded-xl p-4 border border-outline-variant/20">
                                <div class="flex items-start gap-2 mb-2">
                                    <span class="material-symbols-outlined text-lg text-primary shrink-0 mt-0.5">description</span>
                                    <p class="text-sm font-medium text-on-surface">{{ story.story }}</p>
                                </div>

                                <div v-if="story.acceptance_criteria && story.acceptance_criteria.length > 0" class="ml-7 mb-3">
                                    <p class="text-xs font-medium text-on-surface-variant/70 uppercase tracking-wider mb-1.5">Acceptance Criteria</p>
                                    <ul class="space-y-1">
                                        <li v-for="(ac, ai) in story.acceptance_criteria" :key="ai" class="text-xs text-on-surface-variant flex items-start gap-1.5">
                                            <span class="text-success shrink-0 mt-0.5">●</span>
                                            {{ ac }}
                                        </li>
                                    </ul>
                                </div>

                                <div class="flex items-center gap-2 flex-wrap ml-7">
                                    <span
                                        v-if="story.priority"
                                        class="text-[10px] font-semibold px-2 py-0.5 rounded-full uppercase tracking-wider"
                                        :class="priorityClass(story.priority)"
                                    >
                                        {{ story.priority }}
                                    </span>
                                </div>

                                <div v-if="story.tasks && story.tasks.length > 0" class="ml-7 mt-2">
                                    <div class="flex flex-wrap gap-1.5">
                                        <span v-for="(t, ti) in story.tasks" :key="ti" class="text-[11px] bg-surface-container-high text-on-surface-variant px-2 py-0.5 rounded-md">
                                            {{ t }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div v-if="result.backlog && result.backlog.length > 0" class="bg-surface-container-lowest border border-outline-variant/70 rounded-2xl p-5">
                    <h3 class="text-base font-semibold text-on-surface flex items-center gap-2 mb-4">
                        <span class="material-symbols-outlined text-xl text-primary">list_alt</span>
                        Product Backlog ({{ result.backlog.length }} items)
                    </h3>

                    <div class="space-y-2">
                        <div v-for="(item, bi) in result.backlog" :key="bi" class="flex items-center justify-between p-3 rounded-xl hover:bg-surface-container transition-colors">
                            <div class="flex items-center gap-3 min-w-0">
                                <span class="w-6 h-6 rounded-full bg-surface-container-high flex items-center justify-center text-xs font-medium text-on-surface-variant shrink-0">{{ bi + 1 }}</span>
                                <span class="text-sm text-on-surface truncate">{{ item.user_story }}</span>
                            </div>
                            <div class="flex items-center gap-2 shrink-0 ml-3">
                                <span
                                    v-if="item.priority"
                                    class="text-[10px] font-semibold px-2 py-0.5 rounded-full uppercase tracking-wider"
                                    :class="priorityClass(item.priority)"
                                >
                                    {{ item.priority }}
                                </span>
                                <span v-if="item.story_points" class="text-[11px] text-on-surface-variant/60 bg-surface-container-high px-2 py-0.5 rounded-md">
                                    {{ item.story_points }} pts
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div v-if="result.sprints && result.sprints.length > 0" class="space-y-5">
                    <h3 class="text-lg font-semibold text-on-surface flex items-center gap-2">
                        <span class="material-symbols-outlined text-xl text-primary">sprint</span>
                        Sprints ({{ result.sprints.length }})
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div v-for="(sprint, si) in result.sprints" :key="si" class="bg-surface-container-lowest border border-outline-variant/70 rounded-2xl p-5">
                            <div class="flex items-center justify-between mb-3">
                                <h4 class="text-base font-semibold text-on-surface">{{ sprint.name }}</h4>
                                <span v-if="sprint.duration" class="text-[11px] text-on-surface-variant/60 bg-surface-container-high px-2 py-0.5 rounded-md">{{ sprint.duration }}</span>
                            </div>

                            <p v-if="sprint.goal" class="text-sm text-primary font-medium mb-3 flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-base">flag</span>
                                {{ sprint.goal }}
                            </p>

                            <div v-if="sprint.tasks && sprint.tasks.length > 0" class="space-y-1">
                                <div v-for="(st, sti) in sprint.tasks" :key="sti" class="flex items-center gap-2 text-sm text-on-surface-variant">
                                    <span class="w-1.5 h-1.5 rounded-full bg-primary/60 shrink-0" />
                                    {{ st }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Save to Project Modal -->
        <div v-if="showSaveModal" class="fixed inset-0 z-50 flex items-center justify-center p-4" @click.self="showSaveModal = false">
            <div class="fixed inset-0 bg-black/40 backdrop-blur-sm"></div>
            <div class="relative w-full max-w-[400px] bg-surface-container-lowest rounded-2xl shadow-2xl border border-outline-variant/20 p-6">
                <h3 class="text-lg font-semibold text-on-surface mb-2">Save Backlog</h3>
                <p class="text-sm text-on-surface-variant mb-4">Choose how to save this backlog.</p>

                <!-- Tab Switcher -->
                <div class="flex rounded-xl bg-surface-container-high p-1 mb-4">
                    <button
                        @click="saveMode = 'existing'"
                        class="flex-1 py-2 text-sm font-medium rounded-lg transition-all cursor-pointer"
                        :class="saveMode === 'existing' ? 'bg-surface-container-lowest text-on-surface shadow-sm' : 'text-on-surface-variant hover:text-on-surface'"
                    >
                        Existing Project
                    </button>
                    <button
                        @click="saveMode = 'new'"
                        class="flex-1 py-2 text-sm font-medium rounded-lg transition-all cursor-pointer"
                        :class="saveMode === 'new' ? 'bg-surface-container-lowest text-on-surface shadow-sm' : 'text-on-surface-variant hover:text-on-surface'"
                    >
                        New Project
                    </button>
                </div>

                <!-- Existing Project -->
                <div v-if="saveMode === 'existing'">
                    <div v-if="loadingProjects" class="flex items-center justify-center py-8">
                        <svg class="animate-spin h-6 w-6 text-primary" viewBox="0 0 24 24" fill="none">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" />
                        </svg>
                    </div>

                    <div v-else-if="projects.length === 0" class="text-center py-8">
                        <p class="text-sm text-on-surface-variant">No projects found.</p>
                        <button @click="saveMode = 'new'" class="inline-flex items-center gap-1.5 mt-3 text-sm font-medium text-primary hover:text-primary/80 cursor-pointer">
                            <span class="material-symbols-outlined text-[16px]">add</span>
                            Create New Project
                        </button>
                    </div>

                    <div v-else class="space-y-2 max-h-64 overflow-y-auto">
                        <button
                            v-for="project in projects"
                            :key="project.id"
                            @click="selectedProject = project"
                            class="w-full flex items-center gap-3 p-3 rounded-xl border transition-all text-left cursor-pointer"
                            :class="selectedProject?.id === project.id
                                ? 'border-primary bg-primary/5'
                                : 'border-outline-variant/30 hover:border-outline-variant/60 hover:bg-surface-container'"
                        >
                            <div class="w-9 h-9 rounded-xl bg-tertiary/10 flex items-center justify-center text-tertiary shrink-0">
                                <span class="material-symbols-outlined text-[18px]">folder</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-on-surface truncate">{{ project.name }}</p>
                                <p class="text-xs text-on-surface-variant/60">{{ project.team?.name || 'No team' }}</p>
                            </div>
                            <span v-if="selectedProject?.id === project.id" class="material-symbols-outlined text-primary text-[18px]">check_circle</span>
                        </button>
                    </div>
                </div>

                <!-- New Project -->
                <div v-if="saveMode === 'new'" class="space-y-3">
                    <div>
                        <label class="text-sm font-medium text-on-surface">Project Name</label>
                        <input
                            v-model="newProjectName"
                            type="text"
                            placeholder="e.g. My E-commerce App"
                            class="w-full mt-1 bg-surface-container-low border border-outline-variant/50 rounded-xl px-4 py-3 text-sm text-on-surface placeholder:text-on-surface-variant/30 focus:border-primary/50 focus:ring-2 focus:ring-primary/10 outline-none transition-all"
                        />
                    </div>
                </div>

                <div v-if="saveError" class="mt-3 text-sm text-error flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-base">error</span>
                    {{ saveError }}
                </div>

                <div class="flex items-center justify-end gap-3 mt-6">
                    <button @click="showSaveModal = false" class="px-4 py-2.5 text-sm font-medium rounded-xl border border-outline-variant/50 text-on-surface hover:bg-surface-container transition-colors cursor-pointer">
                        Cancel
                    </button>
                    <button
                        @click="saveMode === 'existing' ? saveToProject() : saveAsNewProject()"
                        :disabled="(saveMode === 'existing' && !selectedProject) || (saveMode === 'new' && !newProjectName.trim()) || saving"
                        class="inline-flex items-center gap-2 bg-primary text-on-primary px-5 py-2.5 rounded-xl font-semibold text-sm shadow-sm hover:brightness-110 active:brightness-90 transition-all disabled:opacity-50 cursor-pointer"
                    >
                        <svg v-if="saving" class="animate-spin h-4 w-4" viewBox="0 0 24 24" fill="none">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" />
                        </svg>
                        {{ saving ? 'Saving...' : (saveMode === 'existing' ? 'Save to Project' : 'Create & Save') }}
                    </button>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { Head } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/Authenticated.vue'

const idea = ref('')
const sprintDuration = ref('2 weeks')
const loading = ref(false)
const error = ref('')
const result = ref(null)

// Save to project
const showSaveModal = ref(false)
const projects = ref([])
const selectedProject = ref(null)
const loadingProjects = ref(false)
const saving = ref(false)
const saveError = ref('')
const saveSuccess = ref('')
const saveMode = ref('existing')
const newProjectName = ref('')

function priorityClass(priority) {
    const map = {
        high: 'text-red-600 bg-red-100 dark:bg-red-900/30',
        medium: 'text-yellow-600 bg-yellow-100 dark:bg-yellow-900/30',
        low: 'text-green-600 bg-green-100 dark:bg-green-900/30',
    }
    return map[priority?.toLowerCase()] || 'text-on-surface-variant bg-surface-container-high'
}

async function generateBacklog() {
    if (!idea.value.trim()) return

    loading.value = true
    error.value = ''
    result.value = null
    saveSuccess.value = ''

    try {
        const response = await fetch('/api/ai/backlog/generate', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                idea: idea.value.trim(),
                sprint_duration: sprintDuration.value,
            }),
        })

        const data = await response.json()

        if (!response.ok) {
            error.value = data.message || 'Failed to generate backlog. Please try again.'
            return
        }

        if (data.success && data.data) {
            result.value = data.data
        } else {
            error.value = 'Unexpected response format.'
        }
    } catch (e) {
        error.value = 'Network error. Please check your connection and try again.'
    } finally {
        loading.value = false
    }
}

async function loadProjects() {
    loadingProjects.value = true
    try {
        const response = await fetch('/api/projects', {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        })
        const data = await response.json()
        if (data.success) {
            projects.value = data.data
        }
    } catch (e) {
        console.error(e)
    } finally {
        loadingProjects.value = false
    }
}

async function saveToProject() {
    if (!selectedProject.value || !result.value) return

    saving.value = true
    saveError.value = ''

    try {
        const response = await fetch('/api/ai/backlog/save', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify({
                project_id: selectedProject.value.id,
                data: result.value,
            }),
        })

        const data = await response.json()

        if (data.success) {
            showSaveModal.value = false
            saveSuccess.value = 'Backlog saved to ' + selectedProject.value.name + ' successfully!'
            selectedProject.value = null
        } else {
            saveError.value = data.message || 'Failed to save backlog.'
        }
    } catch (e) {
        saveError.value = 'Network error. Please try again.'
    } finally {
        saving.value = false
    }
}

async function saveAsNewProject() {
    if (!newProjectName.value.trim() || !result.value) return

    saving.value = true
    saveError.value = ''

    try {
        const response = await fetch('/api/ai/backlog/save-as-project', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify({
                project_name: newProjectName.value.trim(),
                data: result.value,
            }),
        })

        const data = await response.json()

        if (data.success) {
            showSaveModal.value = false
            saveSuccess.value = 'Project "' + newProjectName.value.trim() + '" created and backlog saved!'
            newProjectName.value = ''
        } else {
            saveError.value = data.message || 'Failed to save backlog.'
        }
    } catch (e) {
        saveError.value = 'Network error. Please try again.'
    } finally {
        saving.value = false
    }
}

function resetAll() {
    idea.value = ''
    result.value = null
    error.value = ''
    saveSuccess.value = ''
    saveMode.value = 'existing'
    newProjectName.value = ''
    selectedProject.value = null
}

onMounted(() => {
    loadProjects()
})
</script>
