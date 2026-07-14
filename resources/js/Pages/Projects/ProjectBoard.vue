<template>
    <AuthenticatedLayout :page-title="project?.name || 'Project Board'">
        <Head :title="project?.name || 'Project Board'" />

        <div class="space-y-6">
            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div>
                    <nav class="flex items-center gap-1 text-xs text-on-surface-variant/60 mb-2">
                        <Link :href="route('projects.index')" class="hover:text-primary transition-colors">Projects</Link>
                        <span class="material-symbols-outlined text-[12px]">chevron_right</span>
                        <span class="text-on-surface font-medium">{{ project?.name }}</span>
                    </nav>
                    <h1 class="text-2xl font-bold tracking-tight text-on-surface">{{ project?.name }}</h1>
                    <p v-if="project?.description" class="text-sm text-on-surface-variant/70 mt-1">{{ project.description }}</p>
                </div>
                <div class="flex items-center gap-2">
                    <button @click="showAddEpic = true" class="inline-flex items-center gap-2 bg-surface-container-high text-on-surface px-4 py-2 rounded-xl font-semibold text-sm border border-outline-variant/50 hover:bg-surface-container-highest transition-all cursor-pointer">
                        <span class="material-symbols-outlined text-[18px]">add</span>
                        Epic
                    </button>
                    <button @click="showAddBacklog = true" class="inline-flex items-center gap-2 bg-surface-container-high text-on-surface px-4 py-2 rounded-xl font-semibold text-sm border border-outline-variant/50 hover:bg-surface-container-highest transition-all cursor-pointer">
                        <span class="material-symbols-outlined text-[18px]">add</span>
                        Backlog
                    </button>
                    <button @click="showAddSprint = true" class="inline-flex items-center gap-2 bg-primary text-on-primary px-4 py-2 rounded-xl font-semibold text-sm shadow-sm hover:brightness-110 active:brightness-90 transition-all cursor-pointer">
                        <span class="material-symbols-outlined text-[18px]">add</span>
                        Sprint
                    </button>
                </div>
            </div>

            <!-- Board -->
            <div v-if="loading" class="flex items-center justify-center py-16">
                <svg class="animate-spin h-8 w-8 text-primary" viewBox="0 0 24 24" fill="none">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" />
                </svg>
            </div>

            <div v-else class="flex gap-4 overflow-x-auto pb-4">
                <!-- Backlog Column -->
                <div class="flex-shrink-0 w-80 bg-surface-container-low rounded-2xl border border-outline-variant/30 p-4">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-sm font-semibold text-on-surface flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-on-surface-variant/40"></span>
                            Backlog
                            <span class="text-xs font-normal text-on-surface-variant/50 bg-surface-container-high px-1.5 py-0.5 rounded-full">{{ boardData.backlog?.length || 0 }}</span>
                        </h3>
                    </div>
                    <div class="space-y-2">
                        <div
                            v-for="item in boardData.backlog || []"
                            :key="item.id"
                            class="bg-surface-container-lowest rounded-xl border border-outline-variant/30 p-3 hover:shadow-sm transition-all cursor-pointer"
                        >
                            <p class="text-sm font-medium text-on-surface line-clamp-2">{{ item.title }}</p>
                            <p v-if="item.user_story" class="text-xs text-on-surface-variant/60 mt-1 line-clamp-1">{{ item.user_story.title }}</p>
                            <div class="flex items-center gap-2 mt-2">
                                <span class="text-[10px] font-semibold px-1.5 py-0.5 rounded-full uppercase" :class="priorityClass(item.priority)">
                                    {{ item.priority }}
                                </span>
                            </div>
                        </div>
                        <div v-if="!boardData.backlog?.length" class="text-center py-6">
                            <p class="text-xs text-on-surface-variant/50">No backlog items</p>
                        </div>
                    </div>
                </div>

                <!-- Sprint Columns -->
                <div
                    v-for="sprint in boardData.sprints || []"
                    :key="sprint.id"
                    class="flex-shrink-0 w-80 bg-surface-container-low rounded-2xl border border-outline-variant/30 p-4"
                >
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-sm font-semibold text-on-surface flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full" :class="sprint.status === 'active' ? 'bg-green-500' : 'bg-on-surface-variant/30'"></span>
                            {{ sprint.name }}
                            <span class="text-xs font-normal text-on-surface-variant/50 bg-surface-container-high px-1.5 py-0.5 rounded-full">{{ sprint.backlog_items?.length || 0 }}</span>
                        </h3>
                        <span class="text-[10px] font-semibold px-1.5 py-0.5 rounded-full uppercase" :class="sprintStatusClass(sprint.status)">
                            {{ sprint.status }}
                        </span>
                    </div>
                    <p v-if="sprint.goal" class="text-xs text-primary font-medium mb-3 flex items-center gap-1">
                        <span class="material-symbols-outlined text-[12px]">flag</span>
                        {{ sprint.goal }}
                    </p>
                    <div class="space-y-2">
                        <div
                            v-for="item in sprint.backlog_items || []"
                            :key="item.id"
                            class="bg-surface-container-lowest rounded-xl border border-outline-variant/30 p-3 hover:shadow-sm transition-all cursor-pointer"
                        >
                            <p class="text-sm font-medium text-on-surface line-clamp-2">{{ item.title }}</p>
                            <p v-if="item.user_story" class="text-xs text-on-surface-variant/60 mt-1 line-clamp-1">{{ item.user_story.title }}</p>
                            <div class="flex items-center gap-2 mt-2">
                                <span class="text-[10px] font-semibold px-1.5 py-0.5 rounded-full uppercase" :class="priorityClass(item.priority)">
                                    {{ item.priority }}
                                </span>
                            </div>
                        </div>
                        <div v-if="!sprint.backlog_items?.length" class="text-center py-6">
                            <p class="text-xs text-on-surface-variant/50">No items in sprint</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Epics Section -->
            <div v-if="boardData.project?.epics?.length" class="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 p-6">
                <h3 class="text-base font-semibold text-on-surface mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined text-xl text-primary">layers</span>
                    Epics
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                    <div
                        v-for="epic in boardData.project.epics"
                        :key="epic.id"
                        class="bg-surface-container-low rounded-xl border border-outline-variant/20 p-4"
                    >
                        <h4 class="text-sm font-semibold text-on-surface">{{ epic.title }}</h4>
                        <p v-if="epic.description" class="text-xs text-on-surface-variant/60 mt-1 line-clamp-2">{{ epic.description }}</p>
                        <div class="flex items-center gap-2 mt-2">
                            <span class="text-[10px] font-semibold px-1.5 py-0.5 rounded-full uppercase" :class="priorityClass(epic.priority)">
                                {{ epic.priority }}
                            </span>
                            <span class="text-[10px] text-on-surface-variant/50">{{ epic.user_stories?.length || 0 }} stories</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add Epic Modal -->
        <div v-if="showAddEpic" class="fixed inset-0 z-50 flex items-center justify-center p-4" @click.self="showAddEpic = false">
            <div class="fixed inset-0 bg-black/40 backdrop-blur-sm"></div>
            <div class="relative w-full max-w-[400px] bg-surface-container-lowest rounded-2xl shadow-2xl border border-outline-variant/20 p-6">
                <h3 class="text-lg font-semibold text-on-surface mb-4">Add Epic</h3>
                <div class="space-y-4">
                    <div class="space-y-1.5">
                        <label class="text-sm font-medium text-on-surface">Title</label>
                        <input v-model="epicForm.title" type="text" placeholder="e.g. Authentication" class="w-full bg-surface-container-low border border-outline-variant/50 rounded-xl px-4 py-3 text-sm text-on-surface placeholder:text-on-surface-variant/40 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all" />
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-sm font-medium text-on-surface">Description</label>
                        <textarea v-model="epicForm.description" rows="2" class="w-full bg-surface-container-low border border-outline-variant/50 rounded-xl px-4 py-3 text-sm text-on-surface placeholder:text-on-surface-variant/40 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all resize-none" />
                    </div>
                </div>
                <div class="flex items-center justify-end gap-3 mt-6">
                    <button @click="showAddEpic = false" class="px-4 py-2.5 text-sm font-medium rounded-xl border border-outline-variant/50 text-on-surface hover:bg-surface-container transition-colors cursor-pointer">Cancel</button>
                    <button @click="addEpic" :disabled="submitting" class="inline-flex items-center gap-2 bg-primary text-on-primary px-4 py-2.5 rounded-xl font-semibold text-sm hover:brightness-110 transition-all disabled:opacity-50 cursor-pointer">{{ submitting ? 'Adding...' : 'Add Epic' }}</button>
                </div>
            </div>
        </div>

        <!-- Add Backlog Modal -->
        <div v-if="showAddBacklog" class="fixed inset-0 z-50 flex items-center justify-center p-4" @click.self="showAddBacklog = false">
            <div class="fixed inset-0 bg-black/40 backdrop-blur-sm"></div>
            <div class="relative w-full max-w-[400px] bg-surface-container-lowest rounded-2xl shadow-2xl border border-outline-variant/20 p-6">
                <h3 class="text-lg font-semibold text-on-surface mb-4">Add Backlog Item</h3>
                <div class="space-y-4">
                    <div class="space-y-1.5">
                        <label class="text-sm font-medium text-on-surface">Title</label>
                        <input v-model="backlogForm.title" type="text" placeholder="e.g. User registration" class="w-full bg-surface-container-low border border-outline-variant/50 rounded-xl px-4 py-3 text-sm text-on-surface placeholder:text-on-surface-variant/40 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all" />
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-sm font-medium text-on-surface">Priority</label>
                        <select v-model="backlogForm.priority" class="w-full bg-surface-container-low border border-outline-variant/50 rounded-xl px-4 py-3 text-sm text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all">
                            <option value="high">High</option>
                            <option value="medium">Medium</option>
                            <option value="low">Low</option>
                        </select>
                    </div>
                </div>
                <div class="flex items-center justify-end gap-3 mt-6">
                    <button @click="showAddBacklog = false" class="px-4 py-2.5 text-sm font-medium rounded-xl border border-outline-variant/50 text-on-surface hover:bg-surface-container transition-colors cursor-pointer">Cancel</button>
                    <button @click="addBacklog" :disabled="submitting" class="inline-flex items-center gap-2 bg-primary text-on-primary px-4 py-2.5 rounded-xl font-semibold text-sm hover:brightness-110 transition-all disabled:opacity-50 cursor-pointer">{{ submitting ? 'Adding...' : 'Add Item' }}</button>
                </div>
            </div>
        </div>

        <!-- Add Sprint Modal -->
        <div v-if="showAddSprint" class="fixed inset-0 z-50 flex items-center justify-center p-4" @click.self="showAddSprint = false">
            <div class="fixed inset-0 bg-black/40 backdrop-blur-sm"></div>
            <div class="relative w-full max-w-[400px] bg-surface-container-lowest rounded-2xl shadow-2xl border border-outline-variant/20 p-6">
                <h3 class="text-lg font-semibold text-on-surface mb-4">Add Sprint</h3>
                <div class="space-y-4">
                    <div class="space-y-1.5">
                        <label class="text-sm font-medium text-on-surface">Name</label>
                        <input v-model="sprintForm.name" type="text" placeholder="e.g. Sprint 1" class="w-full bg-surface-container-low border border-outline-variant/50 rounded-xl px-4 py-3 text-sm text-on-surface placeholder:text-on-surface-variant/40 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all" />
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-sm font-medium text-on-surface">Goal</label>
                        <input v-model="sprintForm.goal" type="text" placeholder="Sprint goal" class="w-full bg-surface-container-low border border-outline-variant/50 rounded-xl px-4 py-3 text-sm text-on-surface placeholder:text-on-surface-variant/40 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all" />
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div class="space-y-1.5">
                            <label class="text-sm font-medium text-on-surface">Start Date</label>
                            <input v-model="sprintForm.start_date" type="date" class="w-full bg-surface-container-low border border-outline-variant/50 rounded-xl px-4 py-3 text-sm text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all" />
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-sm font-medium text-on-surface">End Date</label>
                            <input v-model="sprintForm.end_date" type="date" class="w-full bg-surface-container-low border border-outline-variant/50 rounded-xl px-4 py-3 text-sm text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all" />
                        </div>
                    </div>
                </div>
                <div class="flex items-center justify-end gap-3 mt-6">
                    <button @click="showAddSprint = false" class="px-4 py-2.5 text-sm font-medium rounded-xl border border-outline-variant/50 text-on-surface hover:bg-surface-container transition-colors cursor-pointer">Cancel</button>
                    <button @click="addSprint" :disabled="submitting" class="inline-flex items-center gap-2 bg-primary text-on-primary px-4 py-2.5 rounded-xl font-semibold text-sm hover:brightness-110 transition-all disabled:opacity-50 cursor-pointer">{{ submitting ? 'Adding...' : 'Add Sprint' }}</button>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { Head, Link } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/Authenticated.vue'

const props = defineProps({
    projectId: { type: [String, Number], required: true },
})

const project = ref(null)
const boardData = ref({})
const loading = ref(true)
const submitting = ref(false)

const showAddEpic = ref(false)
const showAddBacklog = ref(false)
const showAddSprint = ref(false)

const epicForm = ref({ title: '', description: '' })
const backlogForm = ref({ title: '', priority: 'medium' })
const sprintForm = ref({ name: '', goal: '', start_date: '', end_date: '' })

async function loadBoard() {
    loading.value = true
    try {
        const response = await fetch(`/api/projects/${props.projectId}/board`, {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        })
        const data = await response.json()
        if (data.success) {
            boardData.value = data.data
            project.value = data.data.project
        }
    } catch (e) {
        console.error(e)
    } finally {
        loading.value = false
    }
}

async function addEpic() {
    submitting.value = true
    try {
        await fetch(`/api/projects/${props.projectId}/epics`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            body: JSON.stringify(epicForm.value),
        })
        showAddEpic.value = false
        epicForm.value = { title: '', description: '' }
        loadBoard()
    } catch (e) {
        console.error(e)
    } finally {
        submitting.value = false
    }
}

async function addBacklog() {
    submitting.value = true
    try {
        await fetch(`/api/projects/${props.projectId}/backlog`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            body: JSON.stringify(backlogForm.value),
        })
        showAddBacklog.value = false
        backlogForm.value = { title: '', priority: 'medium' }
        loadBoard()
    } catch (e) {
        console.error(e)
    } finally {
        submitting.value = false
    }
}

async function addSprint() {
    submitting.value = true
    try {
        await fetch(`/api/projects/${props.projectId}/sprints`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            body: JSON.stringify(sprintForm.value),
        })
        showAddSprint.value = false
        sprintForm.value = { name: '', goal: '', start_date: '', end_date: '' }
        loadBoard()
    } catch (e) {
        console.error(e)
    } finally {
        submitting.value = false
    }
}

function priorityClass(priority) {
    const map = {
        high: 'text-red-600 bg-red-50 dark:bg-red-950 dark:text-red-400',
        medium: 'text-amber-600 bg-amber-50 dark:bg-amber-950 dark:text-amber-400',
        low: 'text-green-600 bg-green-50 dark:bg-green-950 dark:text-green-400',
    }
    return map[priority?.toLowerCase()] || 'text-on-surface-variant bg-surface-container-high'
}

function sprintStatusClass(status) {
    const map = {
        planned: 'text-blue-600 bg-blue-50 dark:bg-blue-950 dark:text-blue-400',
        active: 'text-green-600 bg-green-50 dark:bg-green-950 dark:text-green-400',
        completed: 'text-on-surface-variant bg-surface-container-high',
    }
    return map[status] || 'text-on-surface-variant bg-surface-container-high'
}

onMounted(loadBoard)
</script>
