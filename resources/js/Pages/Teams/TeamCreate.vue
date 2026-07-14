<template>
    <AuthenticatedLayout page-title="Create Team">
        <Head title="Create Team" />

        <div class="max-w-2xl mx-auto space-y-6">
            <div>
                <nav class="flex items-center gap-1 text-xs text-on-surface-variant/60 mb-2">
                    <Link :href="route('teams.index')" class="hover:text-primary transition-colors">Teams</Link>
                    <span class="material-symbols-outlined text-[12px]">chevron_right</span>
                    <span class="text-on-surface font-medium">Create</span>
                </nav>
                <h2 class="text-2xl font-bold tracking-tight text-on-surface">Create a new team</h2>
                <p class="text-sm text-on-surface-variant/70 mt-1">Set up a team to collaborate on projects.</p>
            </div>

            <form @submit.prevent="submit" class="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 p-6 space-y-5">
                <div class="space-y-1.5">
                    <label class="text-sm font-medium text-on-surface">Team Name</label>
                    <input
                        v-model="form.name"
                        type="text"
                        placeholder="e.g. Frontend Team"
                        class="w-full bg-surface-container-low border border-outline-variant/50 rounded-xl px-4 py-3 text-sm text-on-surface placeholder:text-on-surface-variant/40 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all"
                    />
                    <p v-if="errors.name" class="text-xs text-error">{{ errors.name }}</p>
                </div>

                <div class="space-y-1.5">
                    <label class="text-sm font-medium text-on-surface">Description <span class="text-on-surface-variant/40">(optional)</span></label>
                    <textarea
                        v-model="form.description"
                        rows="3"
                        placeholder="What is this team about?"
                        class="w-full bg-surface-container-low border border-outline-variant/50 rounded-xl px-4 py-3 text-sm text-on-surface placeholder:text-on-surface-variant/40 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all resize-none"
                    />
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <Link :href="route('teams.index')" class="px-4 py-2.5 text-sm font-medium rounded-xl border border-outline-variant/50 text-on-surface hover:bg-surface-container transition-colors">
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
                        {{ processing ? 'Creating...' : 'Create Team' }}
                    </button>
                </div>
            </form>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { computed } from 'vue'
import { Head, Link, useForm } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/Authenticated.vue'

const form = useForm({
    name: '',
    description: '',
})

const errors = computed(() => form.errors)
const processing = computed(() => form.processing)

function submit() {
    form.post(route('teams.store'))
}
</script>
