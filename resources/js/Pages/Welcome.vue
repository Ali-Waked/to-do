<template>
    <GuestLayout>
        <Head :title="appName" />

        <nav class="fixed top-0 left-0 right-0 z-50 bg-background/80 backdrop-blur-xl border-b border-outline/10">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="flex items-center justify-between h-16 lg:h-20">
                    <Link href="/" class="flex items-center gap-2.5 group">
                        <div class="w-9 h-9 bg-primary flex items-center justify-center rounded-lg shadow-sm group-hover:shadow-md transition-shadow">
                            <span class="material-symbols-outlined text-on-primary text-xl">checklist</span>
                        </div>
                        <span class="text-lg font-bold text-on-surface">{{ appName }}</span>
                    </Link>

                    <div class="flex items-center gap-3">
                        <button @click="toggleTheme" class="p-2.5 hover:bg-surface-container-high rounded-xl transition-colors text-on-surface-variant hover:text-on-surface cursor-pointer" :title="isDark ? 'Switch to light mode' : 'Switch to dark mode'">
                            <span class="material-symbols-outlined text-xl">{{ isDark ? 'light_mode' : 'dark_mode' }}</span>
                        </button>
                        <template v-if="page.props.auth?.user">
                            <Link href="/dashboard" class="inline-flex items-center px-5 py-2.5 text-sm font-medium text-on-surface bg-surface-container-high hover:bg-surface-container-highest rounded-xl transition-all duration-200">
                                Dashboard
                            </Link>
                        </template>
                        <template v-else>
                            <Link href="/login" class="inline-flex items-center px-5 py-2.5 text-sm font-medium text-on-surface-variant hover:text-on-surface transition-colors duration-200">
                                Log in
                            </Link>
                            <Link v-if="canRegister" href="/register" class="inline-flex items-center px-5 py-2.5 text-sm font-medium text-on-primary bg-primary hover:bg-primary/90 rounded-xl transition-all duration-200 shadow-sm hover:shadow-md">
                                Sign up
                            </Link>
                        </template>
                    </div>
                </div>
            </div>
        </nav>

        <section class="relative min-h-screen flex items-center pt-20 lg:pt-24 overflow-hidden">
            <div class="absolute inset-0 pointer-events-none">
                <div class="absolute top-1/4 right-0 w-[600px] h-[600px] bg-primary-fixed/10 rounded-full blur-[120px]"></div>
                <div class="absolute bottom-1/4 left-0 w-[400px] h-[400px] bg-primary-fixed/5 rounded-full blur-[100px]"></div>
            </div>

            <div class="relative w-full max-w-7xl mx-auto px-6 lg:px-8 py-16 lg:py-24">
                <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">
                    <div class="text-center lg:text-left">
                        <div class="inline-flex items-center gap-2 px-4 py-1.5 bg-primary-fixed/20 text-primary text-sm font-medium rounded-full mb-8 border border-primary/10">
                            <span class="material-symbols-outlined text-base">auto_awesome</span>
                            <span>Your productivity stack, reimagined</span>
                        </div>

                        <h1 class="text-4xl sm:text-5xl lg:text-6xl xl:text-7xl font-bold text-on-surface leading-[1.1] tracking-tight mb-6">
                            Manage your tasks with
                            <span class="text-primary">ease</span>
                        </h1>

                        <p class="text-lg lg:text-xl text-on-surface-variant leading-relaxed  mx-auto lg:mx-0 mb-10">
                            TaskFlow combines intelligent prioritization, seamless collaboration, and beautiful design to help your team ship faster and stress less.
                        </p>

                        <div class="flex flex-col sm:flex-row items-center gap-4 justify-center lg:justify-start">
                            <Link v-if="page.props.auth?.user" href="/tasks/create" class="inline-flex items-center gap-2 px-8 py-3.5 text-base font-semibold text-on-primary bg-primary hover:bg-primary/90 rounded-xl transition-all duration-200 shadow-lg shadow-primary/20 hover:shadow-xl hover:shadow-primary/25 hover:-translate-y-0.5">
                                Add Task
                                <span class="material-symbols-outlined text-xl">arrow_forward</span>
                            </Link>
                            <Link v-else href="/register" class="inline-flex items-center gap-2 px-8 py-3.5 text-base font-semibold text-on-primary bg-primary hover:bg-primary/90 rounded-xl transition-all duration-200 shadow-lg shadow-primary/20 hover:shadow-xl hover:shadow-primary/25 hover:-translate-y-0.5">
                                Get Started Free
                                <span class="material-symbols-outlined text-xl">arrow_forward</span>
                            </Link>
                            <a href="#features" class="inline-flex items-center gap-2 px-8 py-3.5 text-base font-semibold text-on-surface border-2 border-outline/30 hover:border-outline/60 rounded-xl transition-all duration-200 hover:-translate-y-0.5">
                                Learn More
                                <span class="material-symbols-outlined text-xl">chevron_right</span>
                            </a>
                        </div>

                        <div class="flex items-center gap-6 mt-10 justify-center lg:justify-start text-sm text-on-surface-variant">
                            <div class="flex -space-x-2">
                                <div class="w-8 h-8 rounded-full bg-primary/20 border-2 border-surface flex items-center justify-center text-xs font-semibold text-primary">A</div>
                                <div class="w-8 h-8 rounded-full bg-secondary/20 border-2 border-surface flex items-center justify-center text-xs font-semibold text-secondary">B</div>
                                <div class="w-8 h-8 rounded-full bg-tertiary/20 border-2 border-surface flex items-center justify-center text-xs font-semibold text-tertiary">C</div>
                                <div class="w-8 h-8 rounded-full bg-surface-container-high border-2 border-surface flex items-center justify-center text-xs font-semibold text-on-surface-variant">+2k</div>
                            </div>
                            <span>Trusted by <strong class="text-on-surface">2,000+</strong> teams</span>
                        </div>
                    </div>

                    <div class="relative hidden lg:block">
                        <div class="relative bg-gradient-to-br from-surface-container via-surface-container-high to-surface-container-highest rounded-2xl border border-outline/10 shadow-2xl overflow-hidden">
                            <div class="flex items-center gap-1.5 px-4 pt-4 pb-3">
                                <div class="w-3 h-3 rounded-full bg-red-400/80"></div>
                                <div class="w-3 h-3 rounded-full bg-yellow-400/80"></div>
                                <div class="w-3 h-3 rounded-full bg-green-400/80"></div>
                            </div>
                            <div class="px-4 pb-4">
                                <div class="flex items-center gap-3 mb-4">
                                    <div class="w-10 h-10 bg-primary/20 rounded-lg flex items-center justify-center">
                                        <span class="material-symbols-outlined text-primary text-2xl">checklist</span>
                                    </div>
                                    <div>
                                        <div class="text-sm font-semibold text-on-surface">TaskFlow</div>
                                        <div class="text-xs text-on-surface-variant">4 active projects</div>
                                    </div>
                                </div>
                                <div class="space-y-2 mb-4">
                                    <div class="flex items-center gap-3 p-3 bg-surface-container-low rounded-xl border border-outline/5">
                                        <div class="w-5 h-5 rounded-full border-2 border-primary flex items-center justify-center">
                                            <div class="w-2.5 h-2.5 rounded-full bg-primary"></div>
                                        </div>
                                        <div class="flex-1">
                                            <div class="text-sm font-medium text-on-surface">Design system refresh</div>
                                            <div class="text-xs text-on-surface-variant">Due tomorrow</div>
                                        </div>
                                        <div class="px-2.5 py-1 bg-primary-fixed/30 text-primary text-xs font-medium rounded-full">High</div>
                                    </div>
                                    <div class="flex items-center gap-3 p-3 bg-surface-container-low rounded-xl border border-outline/5">
                                        <div class="w-5 h-5 rounded-full border-2 border-outline/30"></div>
                                        <div class="flex-1">
                                            <div class="text-sm font-medium text-on-surface">Q3 roadmap planning</div>
                                            <div class="text-xs text-on-surface-variant">5 tasks remaining</div>
                                        </div>
                                        <div class="px-2.5 py-1 bg-tertiary-fixed/30 text-tertiary text-xs font-medium rounded-full">Medium</div>
                                    </div>
                                    <div class="flex items-center gap-3 p-3 bg-surface-container-low rounded-xl border border-outline/5">
                                        <div class="w-5 h-5 rounded-full border-2 border-primary flex items-center justify-center">
                                            <div class="w-2.5 h-2.5 rounded-full bg-primary"></div>
                                        </div>
                                        <div class="flex-1">
                                            <div class="text-sm font-medium text-on-surface">User research synthesis</div>
                                            <div class="text-xs text-on-surface-variant">In progress</div>
                                        </div>
                                        <div class="px-2.5 py-1 bg-secondary-fixed/30 text-secondary text-xs font-medium rounded-full">Low</div>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between p-3 bg-primary/5 rounded-xl border border-primary/10">
                                    <div class="text-sm font-medium text-primary">78% completed this week</div>
                                    <div class="w-32 h-2 bg-surface-container-high rounded-full overflow-hidden">
                                        <div class="h-full bg-primary rounded-full" style="width: 78%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="absolute -bottom-4 -right-4 w-64 h-40 bg-gradient-to-br from-primary/5 to-primary-fixed/10 rounded-2xl border border-outline/5 shadow-lg p-4 backdrop-blur-xl">
                            <div class="flex items-center gap-2 mb-3">
                                <span class="material-symbols-outlined text-primary text-lg">trending_up</span>
                                <span class="text-sm font-semibold text-on-surface">Productivity +24%</span>
                            </div>
                            <div class="flex items-end gap-2">
                                <div class="w-6 h-12 bg-primary/30 rounded-lg"></div>
                                <div class="w-6 h-16 bg-primary/40 rounded-lg"></div>
                                <div class="w-6 h-10 bg-primary/30 rounded-lg"></div>
                                <div class="w-6 h-20 bg-primary rounded-lg"></div>
                                <div class="w-6 h-14 bg-primary/50 rounded-lg"></div>
                                <div class="w-6 h-18 bg-primary/60 rounded-lg"></div>
                            </div>
                        </div>
                    </div>

                    <div class="lg:hidden">
                        <div class="bg-gradient-to-br from-surface-container via-surface-container-high to-surface-container-highest rounded-2xl border border-outline/10 shadow-xl p-6">
                            <div class="flex items-center gap-3 mb-4">
                                <div class="w-10 h-10 bg-primary/20 rounded-lg flex items-center justify-center">
                                    <span class="material-symbols-outlined text-primary text-2xl">checklist</span>
                                </div>
                                <div>
                                    <div class="text-sm font-semibold text-on-surface">TaskFlow Dashboard</div>
                                    <div class="text-xs text-on-surface-variant">Your tasks at a glance</div>
                                </div>
                            </div>
                            <div class="space-y-2">
                                <div class="flex items-center gap-3 p-3 bg-surface-container-low rounded-xl">
                                    <div class="w-4 h-4 rounded-full border-2 border-primary"></div>
                                    <div class="flex-1 text-sm text-on-surface">Design system refresh</div>
                                    <div class="px-2 py-0.5 bg-primary-fixed/30 text-primary text-xs font-medium rounded-full">High</div>
                                </div>
                                <div class="flex items-center gap-3 p-3 bg-surface-container-low rounded-xl">
                                    <div class="w-4 h-4 rounded-full border-2 border-outline/30"></div>
                                    <div class="flex-1 text-sm text-on-surface">Q3 roadmap planning</div>
                                    <div class="px-2 py-0.5 bg-tertiary-fixed/30 text-tertiary text-xs font-medium rounded-full">Medium</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="features" class="py-20 lg:py-28 bg-surface-container/50">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto mb-16">
                    <div class="inline-flex items-center gap-2 px-4 py-1.5 bg-primary-fixed/20 text-primary text-sm font-medium rounded-full mb-6 border border-primary/10">
                        <span class="material-symbols-outlined text-base">stars</span>
                        <span>Features</span>
                    </div>
                    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-on-surface leading-tight tracking-tight mb-4">
                        Everything you need to stay in flow
                    </h2>
                    <p class="text-lg text-on-surface-variant leading-relaxed">
                        Powerful tools that adapt to the way you work, not the other way around.
                    </p>
                </div>

                <div class="grid md:grid-cols-3 gap-6 lg:gap-8">
                    <div class="group p-8 lg:p-10 bg-surface border border-outline/10 rounded-2xl hover:border-primary/20 hover:shadow-lg hover:shadow-primary/5 transition-all duration-300 hover:-translate-y-1">
                        <div class="w-14 h-14 bg-primary-fixed/20 text-primary rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 group-hover:bg-primary-fixed/30 transition-all duration-300">
                            <span class="material-symbols-outlined text-3xl">psychology</span>
                        </div>
                        <h3 class="text-xl font-bold text-on-surface mb-3">Smart Prioritization</h3>
                        <p class="text-on-surface-variant leading-relaxed">
                            AI-powered urgency scoring helps you focus on what matters most. Never waste time deciding what to do next.
                        </p>
                    </div>

                    <div class="group p-8 lg:p-10 bg-surface border border-outline/10 rounded-2xl hover:border-primary/20 hover:shadow-lg hover:shadow-primary/5 transition-all duration-300 hover:-translate-y-1">
                        <div class="w-14 h-14 bg-primary-fixed/20 text-primary rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 group-hover:bg-primary-fixed/30 transition-all duration-300">
                            <span class="material-symbols-outlined text-3xl">sync</span>
                        </div>
                        <h3 class="text-xl font-bold text-on-surface mb-3">Real-time Sync</h3>
                        <p class="text-on-surface-variant leading-relaxed">
                            Collaborate with your team in real time. Every change syncs instantly across all devices with zero latency.
                        </p>
                    </div>

                    <div class="group p-8 lg:p-10 bg-surface border border-outline/10 rounded-2xl hover:border-primary/20 hover:shadow-lg hover:shadow-primary/5 transition-all duration-300 hover:-translate-y-1">
                        <div class="w-14 h-14 bg-primary-fixed/20 text-primary rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 group-hover:bg-primary-fixed/30 transition-all duration-300">
                            <span class="material-symbols-outlined text-3xl">dashboard_customize</span>
                        </div>
                        <h3 class="text-xl font-bold text-on-surface mb-3">Visual Workflows</h3>
                        <p class="text-on-surface-variant leading-relaxed">
                            Build custom views — Kanban, timeline, list, or calendar. Tailor your workflow to match your team's process.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-20 lg:py-24">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="text-center mb-12">
                    <p class="text-lg text-on-surface-variant font-medium mb-8">Trusted by {{ stats.teams }}+ teams worldwide</p>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-8 lg:gap-12">
                    <div class="text-center">
                        <div class="text-4xl lg:text-5xl font-bold text-primary mb-1">99.9%</div>
                        <div class="text-sm text-on-surface-variant">Uptime SLA</div>
                    </div>
                    <div class="text-center">
                        <div class="text-4xl lg:text-5xl font-bold text-primary mb-1">{{ stats.tasksCompleted }}+</div>
                        <div class="text-sm text-on-surface-variant">Tasks completed</div>
                    </div>
                    <div class="text-center">
                        <div class="text-4xl lg:text-5xl font-bold text-primary mb-1">150+</div>
                        <div class="text-sm text-on-surface-variant">Countries served</div>
                    </div>
                    <div class="text-center">
                        <div class="text-4xl lg:text-5xl font-bold text-primary mb-1">{{ stats.avgRating }}</div>
                        <div class="text-sm text-on-surface-variant">Average rating</div>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-20 lg:py-28 bg-surface-container/50">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto mb-16">
                    <div class="inline-flex items-center gap-2 px-4 py-1.5 bg-primary-fixed/20 text-primary text-sm font-medium rounded-full mb-6 border border-primary/10">
                        <span class="material-symbols-outlined text-base">dashboard</span>
                        <span>Dashboard</span>
                    </div>
                    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-on-surface leading-tight tracking-tight mb-4">
                        A clean, powerful interface
                    </h2>
                    <p class="text-lg text-on-surface-variant leading-relaxed">
                        Everything you need, thoughtfully organized and beautifully presented.
                    </p>
                </div>

                <div class="relative bg-gradient-to-br from-surface-container via-surface-container-high to-surface-container-highest rounded-2xl border border-outline/10 shadow-2xl overflow-hidden">
                    <div class="flex items-center justify-between px-6 pt-5 pb-4 border-b border-outline/10">
                        <div class="flex items-center gap-2">
                            <div class="w-3 h-3 rounded-full bg-red-400/80"></div>
                            <div class="w-3 h-3 rounded-full bg-yellow-400/80"></div>
                            <div class="w-3 h-3 rounded-full bg-green-400/80"></div>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="px-4 py-1.5 bg-surface-container-low text-on-surface-variant text-sm rounded-lg border border-outline/10 flex items-center gap-2">
                                <span class="material-symbols-outlined text-base">search</span>
                                <span class="text-on-surface-variant/60">Search tasks...</span>
                            </div>
                            <div class="w-8 h-8 bg-primary-fixed/20 rounded-lg flex items-center justify-center">
                                <span class="material-symbols-outlined text-primary text-lg">add</span>
                            </div>
                        </div>
                    </div>

                    <div class="p-6">
                        <div class="grid lg:grid-cols-3 gap-4 mb-6">
                            <div class="p-4 bg-surface border border-outline/5 rounded-xl">
                                <div class="flex items-center gap-2 text-sm text-on-surface-variant mb-3">
                                    <span class="material-symbols-outlined text-lg">pending_actions</span>
                                    <span>Todo</span>
                                    <span class="ml-auto text-on-surface font-semibold">8</span>
                                </div>
                                <div class="space-y-2">
                                    <div class="p-3 bg-surface-container-low rounded-lg border border-outline/5 text-sm text-on-surface">Write API documentation</div>
                                    <div class="p-3 bg-surface-container-low rounded-lg border border-outline/5 text-sm text-on-surface">Design mobile mockups</div>
                                    <div class="p-3 bg-surface-container-low rounded-lg border border-outline/5 text-sm text-on-surface">Set up CI/CD pipeline</div>
                                </div>
                            </div>
                            <div class="p-4 bg-surface border border-outline/5 rounded-xl">
                                <div class="flex items-center gap-2 text-sm text-on-surface-variant mb-3">
                                    <span class="material-symbols-outlined text-lg">progress_activity</span>
                                    <span>In Progress</span>
                                    <span class="ml-auto text-on-surface font-semibold">5</span>
                                </div>
                                <div class="space-y-2">
                                    <div class="p-3 bg-primary/5 border border-primary/10 rounded-lg text-sm text-primary font-medium">User authentication flow</div>
                                    <div class="p-3 bg-surface-container-low rounded-lg border border-outline/5 text-sm text-on-surface">Dashboard widgets</div>
                                    <div class="p-3 bg-surface-container-low rounded-lg border border-outline/5 text-sm text-on-surface">Email notification system</div>
                                </div>
                            </div>
                            <div class="p-4 bg-surface border border-outline/5 rounded-xl">
                                <div class="flex items-center gap-2 text-sm text-on-surface-variant mb-3">
                                    <span class="material-symbols-outlined text-lg">check_circle</span>
                                    <span>Done</span>
                                    <span class="ml-auto text-on-surface font-semibold">12</span>
                                </div>
                                <div class="space-y-2">
                                    <div class="p-3 bg-surface-container-low rounded-lg border border-outline/5 text-sm text-on-surface line-through opacity-60">Project setup</div>
                                    <div class="p-3 bg-surface-container-low rounded-lg border border-outline/5 text-sm text-on-surface line-through opacity-60">Database design</div>
                                    <div class="p-3 bg-surface-container-low rounded-lg border border-outline/5 text-sm text-on-surface line-through opacity-60">API endpoints</div>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between p-4 bg-primary/5 rounded-xl border border-primary/10">
                            <div class="flex items-center gap-3">
                                <span class="material-symbols-outlined text-primary">speed</span>
                                <div>
                                    <div class="text-sm font-semibold text-primary">Team velocity</div>
                                    <div class="text-xs text-primary/70">24 tasks completed this week</div>
                                </div>
                            </div>
                            <div class="flex items-center gap-6">
                                <div class="text-right">
                                    <div class="text-sm font-bold text-primary">+32%</div>
                                    <div class="text-xs text-primary/70">vs last week</div>
                                </div>
                                <div class="w-24 h-2 bg-surface-container-high rounded-full overflow-hidden">
                                    <div class="h-full bg-primary rounded-full" style="width: 72%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-20 lg:py-28">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto mb-16">
                    <div class="inline-flex items-center gap-2 px-4 py-1.5 bg-primary-fixed/20 text-primary text-sm font-medium rounded-full mb-6 border border-primary/10">
                        <span class="material-symbols-outlined text-base">format_quote</span>
                        <span>Testimonials</span>
                    </div>
                    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-on-surface leading-tight tracking-tight mb-4">
                        Loved by teams everywhere
                    </h2>
                    <p class="text-lg text-on-surface-variant leading-relaxed">
                        See what our customers have to say about TaskFlow.
                    </p>
                </div>

                <div v-if="testimonials.length > 0" class="grid md:grid-cols-3 gap-6 lg:gap-8">
                    <div v-for="(testimonial, index) in testimonials" :key="index" class="p-8 bg-surface border border-outline/10 rounded-2xl hover:border-primary/10 hover:shadow-lg transition-all duration-300">
                        <div class="flex gap-1 mb-5">
                            <span v-for="i in testimonial.rating" :key="i" class="material-symbols-outlined text-primary text-lg">star</span>
                        </div>
                        <p class="text-on-surface leading-relaxed mb-6">
                            "{{ testimonial.content }}"
                        </p>
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-primary-fixed/30 rounded-full flex items-center justify-center text-sm font-bold text-primary">
                                {{ testimonial.author_name?.charAt(0) }}
                            </div>
                            <div>
                                <div class="text-sm font-semibold text-on-surface">{{ testimonial.author_name }}</div>
                                <div class="text-xs text-on-surface-variant">{{ testimonial.author_role }}{{ testimonial.author_role && testimonial.author_company ? ', ' : '' }}{{ testimonial.author_company }}</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div v-else class="text-center py-12">
                    <div class="w-16 h-16 rounded-2xl bg-surface-container-high flex items-center justify-center mb-5 mx-auto">
                        <span class="material-symbols-outlined text-3xl text-on-surface-variant/60">format_quote</span>
                    </div>
                    <h3 class="text-lg font-semibold text-on-surface mb-1">No testimonials yet</h3>
                    <p class="text-sm text-on-surface-variant">Add testimonials from your customers to build trust on your landing page.</p>
                </div>
            </div>
        </section>

        <section class="py-20 lg:py-28 bg-surface-container/50">
            <div class="max-w-3xl mx-auto px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto mb-16">
                    <div class="inline-flex items-center gap-2 px-4 py-1.5 bg-primary-fixed/20 text-primary text-sm font-medium rounded-full mb-6 border border-primary/10">
                        <span class="material-symbols-outlined text-base">help</span>
                        <span>FAQ</span>
                    </div>
                    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-on-surface leading-tight tracking-tight">
                        Frequently asked questions
                    </h2>
                </div>

                <div class="space-y-3">
                    <div v-for="(item, index) in faqItems" :key="index" class="bg-surface border border-outline/10 rounded-2xl overflow-hidden transition-all duration-200" :class="{ 'border-primary/20 shadow-md': item.open }">
                        <button @click="toggleFaq(index)" class="w-full flex items-center justify-between p-6 text-left" :class="{ 'pb-4': item.open }">
                            <span class="text-base font-semibold text-on-surface pr-4">{{ item.question }}</span>
                            <span class="material-symbols-outlined text-on-surface-variant transition-transform duration-200 shrink-0" :class="{ 'rotate-180': item.open }">
                                expand_more
                            </span>
                        </button>
                        <div v-show="item.open" class="px-6 pb-6">
                            <p class="text-on-surface-variant leading-relaxed">{{ item.answer }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <footer class="border-t border-outline/10 py-10">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 bg-primary/20 rounded-lg flex items-center justify-center">
                            <span class="material-symbols-outlined text-primary text-base">checklist</span>
                        </div>
                        <span class="text-sm font-semibold text-on-surface">{{ appName }}</span>
                    </div>
                    <div class="flex items-center gap-6 text-sm text-on-surface-variant">
                        <a href="#" class="hover:text-on-surface transition-colors">Privacy</a>
                        <a href="#" class="hover:text-on-surface transition-colors">Terms</a>
                        <a href="#" class="hover:text-on-surface transition-colors">Contact</a>
                        <span>&copy; {{ new Date().getFullYear() }} {{ appName }}. All rights reserved.</span>
                    </div>
                </div>
            </div>
        </footer>
    </GuestLayout>
</template>

<script setup>
import { ref } from 'vue'
import { Head, Link, usePage } from '@inertiajs/vue3'
import GuestLayout from '@/Layouts/Guest.vue'
import { useDarkMode } from '@/Composables/useDarkMode'

const page = usePage()
const { isDark, toggle: toggleTheme } = useDarkMode()

defineProps({
    canLogin: { type: Boolean, default: true },
    canRegister: { type: Boolean, default: true },
    laravelVersion: { type: String, default: '' },
    appName: { type: String, default: 'TaskFlow' },
    testimonials: { type: Array, default: () => [] },
    stats: { type: Object, default: () => ({ teams: '0', tasksCompleted: '0', avgRating: '0' }) },
})

const faqItems = ref([
    {
        question: 'What is TaskFlow and how does it work?',
        answer: 'TaskFlow is a modern task management platform that combines smart prioritization, real-time collaboration, and customizable workflows. You can create projects, assign tasks, set priorities, and track progress across your team using Kanban boards, timelines, lists, or calendar views.',
        open: false,
    },
    {
        question: 'Is there a free plan available?',
        answer: 'Yes! TaskFlow offers a generous free forever plan that includes up to 10 team members, unlimited tasks, and basic integrations. Upgrade to a paid plan for advanced features like AI prioritization, custom fields, priority support, and more.',
        open: false,
    },
    {
        question: 'Can I integrate TaskFlow with other tools?',
        answer: 'Absolutely. TaskFlow integrates with Slack, GitHub, GitLab, Jira, Figma, Google Calendar, and over 50 other tools. Our open API also allows you to build custom integrations tailored to your workflow.',
        open: false,
    },
    {
        question: 'How does the smart prioritization feature work?',
        answer: 'Our AI engine analyzes task deadlines, dependencies, team workload, and historical velocity to automatically score and rank tasks by urgency. This helps your team focus on the most impactful work without manual triage.',
        open: false,
    },
    {
        question: 'What kind of support do you offer?',
        answer: 'All plans include access to our knowledge base and community forum. Paid plans include email support with a 4-hour response time, and enterprise plans include a dedicated account manager and 24/7 phone support.',
        open: false,
    },
])

function toggleFaq(index) {
    faqItems.value[index].open = !faqItems.value[index].open
}
</script>
