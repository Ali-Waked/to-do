<template>
    <div class="flex min-h-screen bg-background">
        <!-- Desktop Sidebar -->
        <aside class="hidden md:flex flex-col fixed left-0 top-0 w-64 h-screen bg-surface-container-low border-r border-outline-variant/40 z-40">
            <!-- Logo -->
            <div class="flex items-center gap-3 px-5 pt-6 pb-5">
                <div class="w-9 h-9 rounded-xl bg-primary flex items-center justify-center text-on-primary shadow-sm">
                    <span class="material-symbols-outlined text-xl">checklist</span>
                </div>
                <span class="text-lg font-bold tracking-tight text-on-surface">TaskFlow</span>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 px-3 space-y-1">
                <NavItem :href="route('dashboard')" icon="dashboard" :active="page.url === '/dashboard'">
                    Dashboard
                </NavItem>
                <NavItem :href="route('tasks.index')" icon="checklist" :active="page.url.startsWith('/tasks')">
                    Tasks
                </NavItem>
                <NavItem :href="route('categories.index')" icon="category" :active="page.url.startsWith('/categories')">
                    Categories
                </NavItem>
                <div class="pt-4 mt-4 border-t border-outline-variant/30">
                    <p class="px-3 pb-2 text-[10px] font-semibold text-on-surface-variant/40 uppercase tracking-widest">Collaboration</p>
                    <NavItem :href="route('teams.index')" icon="group" :active="page.url.startsWith('/teams')">
                        Teams
                    </NavItem>
                    <NavItem :href="route('projects.index')" icon="folder" :active="page.url.startsWith('/projects')">
                        Projects
                    </NavItem>
                </div>
                <div class="pt-4 mt-4 border-t border-outline-variant/30">
                    <p class="px-3 pb-2 text-[10px] font-semibold text-on-surface-variant/40 uppercase tracking-widest">AI Tools</p>
                    <NavItem :href="route('ai.generator')" icon="auto_awesome" :active="page.url.startsWith('/ai/generator')">
                        Task Generator
                    </NavItem>
                    <NavItem :href="route('ai.backlog')" icon="sprint" :active="page.url.startsWith('/ai/backlog')">
                        Sprint Planner
                    </NavItem>
                </div>
            </nav>

            <!-- Bottom User Section -->
            <div class="px-3 pb-4">
                <div class="bg-surface-container rounded-xl p-3">
                    <div class="flex items-center gap-2.5">
                        <div class="relative">
                            <div class="w-8 h-8 rounded-full bg-primary/15 flex items-center justify-center text-primary text-xs font-bold">
                                {{ userInitial }}
                            </div>
                            <div class="absolute -bottom-0.5 -right-0.5 w-2.5 h-2.5 bg-success rounded-full border-2 border-surface-container"></div>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-on-surface truncate">{{ page.props.auth?.user?.name }}</p>
                            <p class="text-[11px] text-on-surface-variant/60 truncate">{{ page.props.auth?.user?.email }}</p>
                        </div>
                        <div class="flex items-center gap-1">
                            <ThemeToggle />
                            <Link :href="route('logout')" method="post" as="button" class="p-1.5 hover:bg-surface-container-high rounded-lg transition-colors text-on-surface-variant hover:text-error cursor-pointer" title="Log out">
                                <span class="material-symbols-outlined text-[18px]">logout</span>
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 md:ml-64 flex flex-col min-h-screen">
            <!-- Header -->
            <header class="sticky top-0 z-30 bg-background/80 backdrop-blur-xl border-b border-outline-variant/30">
                <div class="flex items-center justify-between h-16 px-6">
                    <div class="flex items-center gap-4 flex-1 min-w-0">
                        <slot name="header">
                            <h1 class="text-xl font-bold text-on-surface tracking-tight">{{ pageTitle }}</h1>
                        </slot>
                        <slot name="search" />
                    </div>
                    <div class="flex items-center gap-3">
                        <slot name="actions" />
                        <div class="relative" ref="dropdownRef">
                            <button @click="showDropdown = !showDropdown" class="flex items-center gap-2 p-1.5 hover:bg-surface-container rounded-xl transition-colors cursor-pointer">
                                <div class="w-8 h-8 rounded-full bg-primary/15 flex items-center justify-center text-primary text-xs font-bold">
                                    {{ userInitial }}
                                </div>
                                <span class="material-symbols-outlined text-lg text-on-surface-variant transition-transform duration-200" :class="{ 'rotate-180': showDropdown }">expand_more</span>
                            </button>
                            <transition
                                enter-active-class="transition ease-out duration-150"
                                enter-from-class="transform opacity-0 scale-95 -translate-y-1"
                                enter-to-class="transform opacity-100 scale-100 translate-y-0"
                                leave-active-class="transition ease-in duration-100"
                                leave-from-class="transform opacity-100 scale-100 translate-y-0"
                                leave-to-class="transform opacity-0 scale-95 -translate-y-1"
                            >
                                <div v-if="showDropdown" class="absolute right-0 top-full mt-2 w-60 bg-surface-container-lowest rounded-2xl border border-outline-variant/30 shadow-xl z-50 py-1.5 overflow-hidden">
                                    <div class="px-4 py-3 border-b border-outline-variant/20">
                                        <p class="text-sm font-semibold text-on-surface">{{ page.props.auth?.user?.name }}</p>
                                        <p class="text-xs text-on-surface-variant/60 mt-0.5">{{ page.props.auth?.user?.email }}</p>
                                    </div>
                                    <div class="p-1.5">
                                        <Link :href="route('dashboard')" @click="showDropdown = false" class="flex items-center gap-3 px-3 py-2.5 text-sm text-on-surface hover:bg-surface-container rounded-xl transition-colors">
                                            <span class="material-symbols-outlined text-[18px]">dashboard</span>
                                            Dashboard
                                        </Link>
                                        <Link :href="route('tasks.index')" @click="showDropdown = false" class="flex items-center gap-3 px-3 py-2.5 text-sm text-on-surface hover:bg-surface-container rounded-xl transition-colors">
                                            <span class="material-symbols-outlined text-[18px]">checklist</span>
                                            My Tasks
                                        </Link>
                                        <Link :href="route('categories.index')" @click="showDropdown = false" class="flex items-center gap-3 px-3 py-2.5 text-sm text-on-surface hover:bg-surface-container rounded-xl transition-colors">
                                            <span class="material-symbols-outlined text-[18px]">category</span>
                                            Categories
                                        </Link>
                                        <Link :href="route('teams.index')" @click="showDropdown = false" class="flex items-center gap-3 px-3 py-2.5 text-sm text-on-surface hover:bg-surface-container rounded-xl transition-colors">
                                            <span class="material-symbols-outlined text-[18px]">group</span>
                                            Teams
                                        </Link>
                                        <Link :href="route('projects.index')" @click="showDropdown = false" class="flex items-center gap-3 px-3 py-2.5 text-sm text-on-surface hover:bg-surface-container rounded-xl transition-colors">
                                            <span class="material-symbols-outlined text-[18px]">folder</span>
                                            Projects
                                        </Link>
                                    </div>
                                    <div class="border-t border-outline-variant/20 p-1.5">
                                        <Link :href="route('logout')" method="post" as="button" @click="showDropdown = false" class="w-full flex items-center gap-3 px-3 py-2.5 text-sm text-error hover:bg-error-container/20 rounded-xl transition-colors cursor-pointer">
                                            <span class="material-symbols-outlined text-[18px]">logout</span>
                                            Log Out
                                        </Link>
                                    </div>
                                </div>
                            </transition>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <div class="flex-1 px-6 py-6">
                <FlashMessages />
                <slot />
            </div>
        </main>

        <!-- Mobile Bottom Navigation -->
        <nav class="fixed bottom-4 left-4 right-4 z-50 md:hidden bg-surface-container-high/90 backdrop-blur-xl rounded-2xl shadow-xl border border-outline-variant/30 px-2 py-2 flex items-center justify-around">
            <Link :href="route('dashboard')" class="flex flex-col items-center justify-center gap-1 px-3 py-2 rounded-xl transition-all duration-200 min-w-[56px]" :class="page.url === '/dashboard' ? 'text-primary bg-primary/10' : 'text-on-surface-variant'">
                <span class="material-symbols-outlined text-[22px]">dashboard</span>
                <span class="text-[10px] font-medium">Dashboard</span>
            </Link>
            <Link :href="route('tasks.index')" class="flex flex-col items-center justify-center gap-1 px-3 py-2 rounded-xl transition-all duration-200 min-w-[56px]" :class="page.url.startsWith('/tasks') ? 'text-primary bg-primary/10' : 'text-on-surface-variant'">
                <span class="material-symbols-outlined text-[22px]">checklist</span>
                <span class="text-[10px] font-medium">Tasks</span>
            </Link>
            <Link :href="route('categories.index')" class="flex flex-col items-center justify-center gap-1 px-3 py-2 rounded-xl transition-all duration-200 min-w-[56px]" :class="page.url.startsWith('/categories') ? 'text-primary bg-primary/10' : 'text-on-surface-variant'">
                <span class="material-symbols-outlined text-[22px]">category</span>
                <span class="text-[10px] font-medium">Categories</span>
            </Link>
            <Link :href="route('ai.generator')" class="flex flex-col items-center justify-center gap-1 px-3 py-2 rounded-xl transition-all duration-200 min-w-[56px]" :class="page.url.startsWith('/ai/generator') ? 'text-primary bg-primary/10' : 'text-on-surface-variant'">
                <span class="material-symbols-outlined text-[22px]">auto_awesome</span>
                <span class="text-[10px] font-medium">AI Tasks</span>
            </Link>
            <Link :href="route('ai.backlog')" class="flex flex-col items-center justify-center gap-1 px-3 py-2 rounded-xl transition-all duration-200 min-w-[56px]" :class="page.url.startsWith('/ai/backlog') ? 'text-primary bg-primary/10' : 'text-on-surface-variant'">
                <span class="material-symbols-outlined text-[22px]">sprint</span>
                <span class="text-[10px] font-medium">Sprints</span>
            </Link>
        </nav>
    </div>
</template>

<script setup>
import { computed, ref, onMounted, onUnmounted } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'
import NavItem from '@/Components/NavItem.vue'
import ThemeToggle from '@/Components/ThemeToggle.vue'
import FlashMessages from '@/Components/FlashMessages.vue'

const page = usePage()
const showDropdown = ref(false)
const dropdownRef = ref(null)

defineProps({
    pageTitle: {
        type: String,
        default: 'Dashboard',
    },
})

const userInitial = computed(() => {
    const user = page.props.auth?.user
    return user?.name ? user.name.charAt(0).toUpperCase() : '?'
})

function handleClickOutside(e) {
    if (dropdownRef.value && !dropdownRef.value.contains(e.target)) {
        showDropdown.value = false
    }
}

onMounted(() => document.addEventListener('click', handleClickOutside))
onUnmounted(() => document.removeEventListener('click', handleClickOutside))
</script>
