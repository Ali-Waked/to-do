<template>
    <AuthenticatedLayout :page-title="team?.name || 'Team'">
        <Head :title="team?.name || 'Team'" />

        <div class="max-w-5xl mx-auto space-y-8">
            <div>
                <nav class="flex items-center gap-1 text-xs text-on-surface-variant/60 mb-2">
                    <Link :href="route('teams.index')" class="hover:text-primary transition-colors">Teams</Link>
                    <span class="material-symbols-outlined text-[12px]">chevron_right</span>
                    <span class="text-on-surface font-medium">{{ team?.name }}</span>
                </nav>
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                    <div>
                        <h1 class="text-2xl font-bold tracking-tight text-on-surface">{{ team?.name }}</h1>
                        <p v-if="team?.description" class="text-sm text-on-surface-variant/70 mt-1">{{ team.description }}</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <Link :href="route('projects.create')" class="inline-flex items-center gap-2 bg-primary text-on-primary px-4 py-2 rounded-xl font-semibold text-sm shadow-sm hover:brightness-110 active:brightness-90 transition-all cursor-pointer">
                            <span class="material-symbols-outlined text-[18px]">add</span>
                            New Project
                        </Link>
                    </div>
                </div>
            </div>

            <!-- Members -->
            <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 p-6">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-base font-semibold text-on-surface">Members ({{ team?.members?.length || 0 }})</h2>
                    <button
                        v-if="isAdmin"
                        @click="showAddMember = true"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium rounded-lg bg-surface-container-high text-on-surface hover:bg-surface-container-highest transition-colors cursor-pointer"
                    >
                        <span class="material-symbols-outlined text-[16px]">person_add</span>
                        Add Member
                    </button>
                </div>

                <div class="space-y-2">
                    <div
                        v-for="member in team?.members || []"
                        :key="member.id"
                        class="flex items-center justify-between p-3 rounded-xl hover:bg-surface-container transition-colors"
                    >
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-primary/15 flex items-center justify-center text-primary text-xs font-bold">
                                {{ member.name?.charAt(0) || '?' }}
                            </div>
                            <div>
                                <p class="text-sm font-medium text-on-surface">{{ member.name }}</p>
                                <p class="text-xs text-on-surface-variant/60">{{ member.email }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full uppercase tracking-wider bg-surface-container-high text-on-surface-variant/70">
                                {{ member.pivot?.role || 'member' }}
                            </span>
                            <button
                                v-if="isAdmin && member.id !== team?.owner_id"
                                @click="removeMember(member.id)"
                                class="p-1.5 hover:bg-error-container/20 rounded-lg transition-colors text-on-surface-variant/40 hover:text-error cursor-pointer"
                                title="Remove member"
                            >
                                <span class="material-symbols-outlined text-[16px]">close</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Projects -->
            <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 p-6">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-base font-semibold text-on-surface">Projects ({{ team?.projects?.length || 0 }})</h2>
                </div>

                <div v-if="!team?.projects?.length" class="text-center py-8">
                    <p class="text-sm text-on-surface-variant/60">No projects yet. Create one to get started.</p>
                </div>

                <div v-else class="space-y-2">
                    <div
                        v-for="project in team.projects"
                        :key="project.id"
                        class="flex items-center justify-between p-3 rounded-xl hover:bg-surface-container transition-colors cursor-pointer"
                        @click="router.visit(route('projects.show', project.id))"
                    >
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-tertiary/10 flex items-center justify-center text-tertiary">
                                <span class="material-symbols-outlined text-[18px]">folder</span>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-on-surface">{{ project.name }}</p>
                                <p class="text-xs text-on-surface-variant/60">{{ project.status }}</p>
                            </div>
                        </div>
                        <span class="material-symbols-outlined text-[18px] text-on-surface-variant/30">chevron_right</span>
                    </div>
                </div>
            </div>

            <!-- Add Member Modal -->
            <div v-if="showAddMember" class="fixed inset-0 z-50 flex items-center justify-center p-4" @click.self="showAddMember = false">
                <div class="fixed inset-0 bg-black/40 backdrop-blur-sm"></div>
                <div class="relative w-full max-w-[400px] bg-surface-container-lowest rounded-2xl shadow-2xl border border-outline-variant/20 p-6">
                    <h3 class="text-lg font-semibold text-on-surface mb-4">Add Team Member</h3>
                    <form @submit.prevent="addMember">
                        <div class="space-y-4">
                            <div class="space-y-1.5">
                                <label class="text-sm font-medium text-on-surface">Email Address</label>
                                <input
                                    v-model="addMemberForm.email"
                                    type="email"
                                    placeholder="Enter email address"
                                    class="w-full bg-surface-container-low border rounded-xl px-4 py-3 text-sm text-on-surface placeholder:text-on-surface-variant/40 outline-none transition-all"
                                    :class="addMemberForm.errors.email ? 'border-error focus:ring-2 focus:ring-error/20' : 'border-outline-variant/50 focus:border-primary focus:ring-2 focus:ring-primary/20'"
                                />
                                <p v-if="addMemberForm.errors.email" class="text-xs text-error flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[14px]">error</span>
                                    {{ addMemberForm.errors.email }}
                                </p>
                            </div>
                            <div class="space-y-1.5">
                                <label class="text-sm font-medium text-on-surface">Role</label>
                                <select
                                    v-model="addMemberForm.role"
                                    class="w-full bg-surface-container-low border rounded-xl px-4 py-3 text-sm text-on-surface outline-none transition-all"
                                    :class="addMemberForm.errors.role ? 'border-error focus:ring-2 focus:ring-error/20' : 'border-outline-variant/50 focus:border-primary focus:ring-2 focus:ring-primary/20'"
                                >
                                    <option value="developer">Developer</option>
                                    <option value="designer">Designer</option>
                                    <option value="tester">Tester</option>
                                    <option value="viewer">Viewer</option>
                                    <option value="admin">Admin</option>
                                </select>
                                <p v-if="addMemberForm.errors.role" class="text-xs text-error flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[14px]">error</span>
                                    {{ addMemberForm.errors.role }}
                                </p>
                            </div>
                        </div>
                        <div v-if="addMemberForm.hasErrors" class="mt-4 p-3 bg-error/10 rounded-xl">
                            <p class="text-sm text-error">Please fix the errors above before submitting.</p>
                        </div>
                        <div v-if="$page.props.flash?.success" class="mt-4 p-3 bg-success/10 rounded-xl">
                            <p class="text-sm text-success">{{ $page.props.flash.success }}</p>
                        </div>
                        <div class="flex items-center justify-end gap-3 mt-6">
                            <button type="button" @click="closeAddMemberModal" class="px-4 py-2.5 text-sm font-medium rounded-xl border border-outline-variant/50 text-on-surface hover:bg-surface-container transition-colors cursor-pointer">
                                Cancel
                            </button>
                            <button type="submit" :disabled="addMemberForm.processing" class="inline-flex items-center gap-2 bg-primary text-on-primary px-4 py-2.5 rounded-xl font-semibold text-sm hover:brightness-110 transition-all disabled:opacity-50 cursor-pointer">
                                <svg v-if="addMemberForm.processing" class="animate-spin h-4 w-4" viewBox="0 0 24 24" fill="none">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" />
                                </svg>
                                {{ addMemberForm.processing ? 'Adding...' : 'Add Member' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { ref, computed } from 'vue'
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/Authenticated.vue'

const props = defineProps({
    team: { type: Object, required: true },
})

const page = usePage()
const showAddMember = ref(false)

const addMemberForm = useForm({
    email: '',
    role: 'developer',
})

const isAdmin = computed(() => {
    const userId = page.props.auth?.user?.id
    if (props.team.owner_id === userId) return true
    const member = props.team.members?.find(m => m.id === userId)
    return member?.pivot?.role === 'admin'
})

function addMember() {
    addMemberForm.post(`/api/teams/${props.team.id}/members`, {
        preserveScroll: true,
        onSuccess: () => {
            addMemberForm.reset()
            router.reload({ only: ['team'] })
        },
    })
}

function closeAddMemberModal() {
    showAddMember.value = false
    addMemberForm.reset()
    addMemberForm.clearErrors()
}

async function removeMember(userId) {
    if (!confirm('Are you sure you want to remove this member?')) return

    try {
        await fetch(`/api/teams/${props.team.id}/members/${userId}`, {
            method: 'DELETE',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
        })
        router.reload({ only: ['team'] })
    } catch (e) {
        console.error(e)
    }
}
</script>
