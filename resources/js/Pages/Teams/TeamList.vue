<template>
    <AuthenticatedLayout page-title="Teams">
        <Head title="Teams" />
        <template #actions>
            <Link :href="route('teams.create')" class="inline-flex items-center gap-2 bg-primary text-on-primary px-5 py-2.5 rounded-xl font-semibold text-sm shadow-sm hover:brightness-110 active:brightness-90 transition-all cursor-pointer">
                <span class="material-symbols-outlined text-[18px]">add</span>
                New Team
            </Link>
        </template>

        <div class="max-w-5xl mx-auto space-y-6">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-on-surface">Teams</h2>
                <p class="text-sm text-on-surface-variant/70 mt-1">Manage your teams and collaborate on projects.</p>
            </div>

            <div v-if="teams.length === 0" class="flex flex-col items-center justify-center py-16 text-center">
                <div class="w-20 h-20 rounded-2xl bg-surface-container flex items-center justify-center mb-5">
                    <span class="material-symbols-outlined text-4xl text-on-surface-variant/40">group</span>
                </div>
                <h3 class="text-lg font-semibold text-on-surface mb-1">No teams yet</h3>
                <p class="text-sm text-on-surface-variant/70 mb-6">Create a team to start collaborating with others on projects.</p>
                <Link :href="route('teams.create')" class="inline-flex items-center gap-2 bg-primary text-on-primary px-5 py-2.5 rounded-xl font-semibold text-sm shadow-sm hover:brightness-110 transition-all cursor-pointer">
                    <span class="material-symbols-outlined text-[18px]">add</span>
                    Create Team
                </Link>
            </div>

            <div v-else class="space-y-3">
                <div
                    v-for="team in teams"
                    :key="team.id"
                    class="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 p-5 transition-all duration-200 hover:shadow-sm hover:border-outline-variant/60 cursor-pointer"
                    @click="router.visit(route('teams.show', team.id))"
                >
                    <div class="flex items-start justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-xl bg-primary/10 flex items-center justify-center text-primary">
                                <span class="material-symbols-outlined">group</span>
                            </div>
                            <div>
                                <h3 class="font-semibold text-on-surface">{{ team.name }}</h3>
                                <p class="text-xs text-on-surface-variant/60 mt-0.5">Owned by {{ team.owner?.name || 'Unknown' }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-medium px-2 py-0.5 rounded-full bg-surface-container-high text-on-surface-variant/70">
                                {{ team.members?.length || 0 }} members
                            </span>
                        </div>
                    </div>
                    <p v-if="team.description" class="text-sm text-on-surface-variant/70 mt-3 line-clamp-1">{{ team.description }}</p>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { Head, Link, router } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/Authenticated.vue'

defineProps({
    teams: { type: Array, default: () => [] },
})
</script>
