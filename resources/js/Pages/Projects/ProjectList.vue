<template>
    <AuthenticatedLayout page-title="Projects">
        <Head title="Projects" />
        <template #actions>
            <Link :href="route('projects.create')" class="inline-flex items-center gap-2 bg-primary text-on-primary px-5 py-2.5 rounded-xl font-semibold text-sm shadow-sm hover:brightness-110 active:brightness-90 transition-all cursor-pointer">
                <span class="material-symbols-outlined text-[18px]">add</span>
                New Project
            </Link>
        </template>

        <div class="max-w-5xl mx-auto space-y-6">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-on-surface">Projects</h2>
                <p class="text-sm text-on-surface-variant/70 mt-1">Manage your collaborative projects.</p>
            </div>

            <div v-if="projects.length === 0" class="flex flex-col items-center justify-center py-16 text-center">
                <div class="w-20 h-20 rounded-2xl bg-surface-container flex items-center justify-center mb-5">
                    <span class="material-symbols-outlined text-4xl text-on-surface-variant/40">folder_off</span>
                </div>
                <h3 class="text-lg font-semibold text-on-surface mb-1">No projects yet</h3>
                <p class="text-sm text-on-surface-variant/70 mb-6">Create a project to start planning with your team.</p>
                <Link :href="route('projects.create')" class="inline-flex items-center gap-2 bg-primary text-on-primary px-5 py-2.5 rounded-xl font-semibold text-sm shadow-sm hover:brightness-110 transition-all cursor-pointer">
                    <span class="material-symbols-outlined text-[18px]">add</span>
                    Create Project
                </Link>
            </div>

            <div v-else class="space-y-3">
                <div
                    v-for="project in projects"
                    :key="project.id"
                    class="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 p-5 transition-all duration-200 hover:shadow-sm hover:border-outline-variant/60 cursor-pointer"
                    @click="router.visit(route('projects.show', project.id))"
                >
                    <div class="flex items-start justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-xl bg-tertiary/10 flex items-center justify-center text-tertiary">
                                <span class="material-symbols-outlined">folder</span>
                            </div>
                            <div>
                                <h3 class="font-semibold text-on-surface">{{ project.name }}</h3>
                                <p class="text-xs text-on-surface-variant/60 mt-0.5">{{ project.team?.name || 'Unknown Team' }}</p>
                            </div>
                        </div>
                        <span
                            class="text-[10px] font-semibold px-2 py-0.5 rounded-full uppercase tracking-wider"
                            :class="statusClass(project.status)"
                        >
                            {{ project.status }}
                        </span>
                    </div>
                    <p v-if="project.description" class="text-sm text-on-surface-variant/70 mt-3 line-clamp-1">{{ project.description }}</p>
                    <div class="flex items-center gap-3 mt-3 text-xs text-on-surface-variant/50">
                        <span class="flex items-center gap-1">
                            <span class="material-symbols-outlined text-[14px]">person</span>
                            {{ project.members?.length || 0 }} members
                        </span>
                        <span class="flex items-center gap-1">
                            <span class="material-symbols-outlined text-[14px]">layers</span>
                            {{ project.epics?.length || 0 }} epics
                        </span>
                        <span class="flex items-center gap-1">
                            <span class="material-symbols-outlined text-[14px]">sprint</span>
                            {{ project.sprints?.length || 0 }} sprints
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { Head, Link, router } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/Authenticated.vue'

defineProps({
    projects: { type: Array, default: () => [] },
})

function statusClass(status) {
    const map = {
        planning: 'text-blue-600 bg-blue-50 dark:bg-blue-950 dark:text-blue-400',
        active: 'text-green-600 bg-green-50 dark:bg-green-950 dark:text-green-400',
        completed: 'text-on-surface-variant bg-surface-container-high',
        archived: 'text-on-surface-variant/60 bg-surface-container',
    }
    return map[status] || 'text-on-surface-variant bg-surface-container-high'
}
</script>
