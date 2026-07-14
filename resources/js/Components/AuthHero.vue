<template>
    <div class="relative flex flex-col items-center justify-center h-full w-full p-xl lg:p-2xl overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-primary/20 via-primary-fixed/10 to-surface-container-low"></div>
        <div class="absolute top-[-20%] right-[-10%] w-[60%] h-[60%] bg-tertiary/10 rounded-full blur-[120px]"></div>
        <div class="absolute bottom-[-10%] left-[-10%] w-[50%] h-[50%] bg-primary/10 rounded-full blur-[100px]"></div>

        <div class="relative z-10 text-center lg:text-left">
            <div class="hidden lg:flex items-center gap-3 mb-12">
                <div class="w-10 h-10 bg-primary flex items-center justify-center rounded-xl">
                    <svg class="w-6 h-6 text-on-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 11l3 3L22 4" />
                        <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" />
                    </svg>
                </div>
                <span class="text-xl font-bold text-on-surface">TaskFlow</span>
            </div>

            <div class="hidden lg:block">
                <div class="mb-10 inline-flex items-center gap-2 px-4 py-2 rounded-full bg-surface-container-low border border-outline-variant/50">
                    <span class="w-2 h-2 rounded-full bg-success animate-pulse"></span>
                    <span class="text-xs font-medium text-on-surface-variant">Used by 10,000+ teams</span>
                </div>

                <h2 class="text-4xl font-bold text-on-surface leading-tight mb-6">
                    Manage your<br />
                    <span class="text-primary">tasks</span> with ease
                </h2>

                <p class="text-on-surface-variant text-base leading-relaxed mb-10">
                    Organize, prioritize, and complete your tasks effortlessly. Collaborate with your team in real-time.
                </p>

                <div class="space-y-5 text-left mx-auto lg:mx-0">
                    <div v-for="feature in features" :key="feature.title" class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-xl bg-primary-container/50 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" v-html="feature.icon" />
                        </div>
                        <div>
                            <p class="font-semibold text-on-surface text-sm">{{ feature.title }}</p>
                            <p class="text-xs text-on-surface-variant mt-0.5">{{ feature.description }}</p>
                        </div>
                    </div>
                </div>

                <div class="mt-12 p-5 rounded-2xl bg-surface-container-low border border-outline-variant/50">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="flex -space-x-2">
                            <div v-for="avatar in avatars" :key="avatar" class="w-8 h-8 rounded-full border-2 border-surface-container-low bg-primary/20 flex items-center justify-center text-xs font-medium text-primary">{{ avatar }}</div>
                        </div>
                        <div class="flex">
                            <svg v-for="i in 5" :key="i" class="w-4 h-4 text-warning" viewBox="0 0 24 24" fill="currentColor">
                                <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                            </svg>
                        </div>
                    </div>
                    <p class="text-sm text-on-surface-variant italic">"The best task management tool we've ever used. Our productivity doubled!"</p>
                    <p class="text-xs text-on-surface-variant/70 mt-2">— Sarah Chen, Product Lead at TechCorp</p>
                </div>
            </div>

            <div class="lg:hidden flex flex-col items-center">
                <div class="w-12 h-12 bg-primary flex items-center justify-center rounded-xl mb-4">
                    <svg class="w-7 h-7 text-on-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 11l3 3L22 4" />
                        <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" />
                    </svg>
                </div>
                <h2 class="text-xl font-bold text-on-surface">TaskFlow</h2>
                <p class="text-sm text-on-surface-variant">Smart task management for productive teams</p>
            </div>
        </div>
    </div>
</template>

<script setup>
const features = [
    { icon: '<path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/>', title: "Smart Prioritization", description: "AI-powered prioritization that helps you focus on what matters most." },
    { icon: '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>', title: "Real-time Collaboration", description: "Work together seamlessly with live updates and team sync." },
    { icon: '<rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>', title: "Visual Workflows", description: "Kanban boards, timelines, and calendars to visualize your work." },
]
const avatars = ["JD", "MK", "AL", "RT"]
</script>
