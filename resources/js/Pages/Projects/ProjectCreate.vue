<template>
    <AuthenticatedLayout page-title="Create Project">
        <Head title="Create Project" />

        <div class="max-w-2xl mx-auto space-y-6">
            <div>
                <nav class="flex items-center gap-1 text-xs text-on-surface-variant/60 mb-2">
                    <Link :href="route('projects.index')" class="hover:text-primary transition-colors">Projects</Link>
                    <span class="material-symbols-outlined text-[12px]">chevron_right</span>
                    <span class="text-on-surface font-medium">Create</span>
                </nav>
                <h2 class="text-2xl font-bold tracking-tight text-on-surface">Create a new project</h2>
                <p class="text-sm text-on-surface-variant/70 mt-1">Set up a project for your team.</p>
            </div>

            <form @submit.prevent="submit" class="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 p-6 space-y-5">
                <div class="space-y-1.5">
                    <label class="text-sm font-medium text-on-surface">Project Name</label>
                    <input
                        v-model="form.name"
                        type="text"
                        placeholder="e.g. Hospital Management System"
                        class="w-full bg-surface-container-low border border-outline-variant/50 rounded-xl px-4 py-3 text-sm text-on-surface placeholder:text-on-surface-variant/40 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all"
                    />
                    <p v-if="errors.name" class="text-xs text-error">{{ errors.name }}</p>
                </div>

                <div class="space-y-1.5">
                    <label class="text-sm font-medium text-on-surface">Description <span class="text-on-surface-variant/40">(optional)</span></label>
                    <textarea
                        v-model="form.description"
                        rows="3"
                        placeholder="What is this project about?"
                        class="w-full bg-surface-container-low border border-outline-variant/50 rounded-xl px-4 py-3 text-sm text-on-surface placeholder:text-on-surface-variant/40 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all resize-none"
                    />
                </div>

                <div class="space-y-1.5">
                    <label class="text-sm font-medium text-on-surface">Team</label>
                    <select
                        v-model="form.team_id"
                        class="w-full bg-surface-container-low border border-outline-variant/50 rounded-xl px-4 py-3 text-sm text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all"
                    >
                        <option value="" disabled>Select a team</option>
                        <option v-for="team in teams" :key="team.id" :value="team.id">{{ team.name }}</option>
                    </select>
                    <p v-if="errors.team_id" class="text-xs text-error">{{ errors.team_id }}</p>
                </div>

                <div class="space-y-1.5">
                    <label class="text-sm font-medium text-on-surface">Status</label>
                    <select
                        v-model="form.status"
                        class="w-full bg-surface-container-low border border-outline-variant/50 rounded-xl px-4 py-3 text-sm text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all"
                    >
                        <option value="planning">Planning</option>
                        <option value="active">Active</option>
                    </select>
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <Link :href="route('projects.index')" class="px-4 py-2.5 text-sm font-medium rounded-xl border border-outline-variant/50 text-on-surface hover:bg-surface-container transition-colors">
                        Cancel
                    </Link>
                    <button
                        type="submit"
                        :disabled="processing"
                        class="inline-flex items-center gap-2 bg-primary text-on-primary px-5 py-2.5 rounded-xl font-semibold text-sm shadow-sm hover:brightness-110 active:brightness-90 transition-all disabled:opacity-50 cursor-pointer"
                    >
                        <svg v-if="processing" class="animate-spin h-4 w-4" viewBox="0 0 24 24" fill="none">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" />
                        </svg>
                        {{ processing ? 'Creating...' : 'Create Project' }}
                    </button>
                </div>
            </form>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { reactive, ref, onMounted } from 'vue'
import { Head, Link, router } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/Authenticated.vue'

const props = defineProps({
    teams: { type: Array, default: () => [] },
})

const form = reactive({
    name: '',
    description: '',
    team_id: '',
    status: 'planning',
})

const errors = reactive({})
const processing = ref(false)

async function submit() {
    processing.value = true
    Object.keys(errors).forEach(k => delete errors[k])

    try {
        const response = await fetch('/api/projects', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify(form),
        })

        const data = await response.json()

        if (data.success) {
            router.visit(route('projects.show', data.data.id))
        } else {
            if (data.errors) {
                Object.assign(errors, data.errors)
            }
        }
    } catch (e) {
        console.error(e)
    } finally {
        processing.value = false
    }
}
</script>
