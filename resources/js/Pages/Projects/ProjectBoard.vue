<template>
    <AuthenticatedLayout :page-title="project?.name || 'Project Board'">
        <Head :title="project?.name || 'Project Board'" />

        <div class="max-w-7xl mx-auto space-y-6">
            <!-- Success Flash -->
            <div v-if="$page.props.flash?.success" class="flex items-center gap-3 bg-green-50 dark:bg-green-950/30 border border-green-200 dark:border-green-800/50 rounded-xl px-4 py-3">
                <span class="material-symbols-outlined text-green-600 dark:text-green-400 text-[20px]">check_circle</span>
                <p class="text-sm text-green-700 dark:text-green-300 flex-1">{{ $page.props.flash.success }}</p>
                <button @click="$page.props.flash.success = null" class="text-green-600/60 hover:text-green-600 transition-colors cursor-pointer">
                    <span class="material-symbols-outlined text-[18px]">close</span>
                </button>
            </div>

            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div>
                    <nav class="flex items-center gap-1 text-xs text-on-surface-variant/60 mb-2">
                        <Link :href="route('projects.index')" class="hover:text-primary transition-colors">Projects</Link>
                        <span class="material-symbols-outlined text-[12px]">chevron_right</span>
                        <span class="text-on-surface font-medium">{{ project?.name }}</span>
                    </nav>
                    <div class="flex items-center gap-3">
                        <h1 class="text-2xl font-bold tracking-tight text-on-surface">{{ project?.name }}</h1>
                        <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full uppercase tracking-wider" :class="statusClass(project?.status)">
                            {{ project?.status || 'planning' }}
                        </span>
                    </div>
                    <p v-if="project?.description" class="text-sm text-on-surface-variant/70 mt-1">{{ project.description }}</p>
                    <div class="flex items-center gap-4 mt-2 text-xs text-on-surface-variant/60">
                        <span v-if="project?.team" class="flex items-center gap-1">
                            <span class="material-symbols-outlined text-[14px]">group</span>
                            {{ project.team.name }}
                        </span>
                        <span v-if="project?.creator" class="flex items-center gap-1">
                            <span class="material-symbols-outlined text-[14px]">person</span>
                            {{ project.creator.name }}
                        </span>
                        <span v-if="project?.members?.length" class="flex items-center gap-1">
                            <span class="material-symbols-outlined text-[14px]">people</span>
                            {{ project.members.length }} member{{ project.members.length !== 1 ? 's' : '' }}
                        </span>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <button @click="showAddEpic = true" class="inline-flex items-center gap-2 bg-surface-container-high text-on-surface px-4 py-2 rounded-xl font-semibold text-sm border border-outline-variant/50 hover:bg-surface-container-highest transition-all cursor-pointer">
                        <span class="material-symbols-outlined text-[18px]">add</span>
                        Epic
                    </button>
                    <button @click="showAddStory = true" class="inline-flex items-center gap-2 bg-surface-container-high text-on-surface px-4 py-2 rounded-xl font-semibold text-sm border border-outline-variant/50 hover:bg-surface-container-highest transition-all cursor-pointer">
                        <span class="material-symbols-outlined text-[18px]">add</span>
                        Story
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

            <!-- Stats Cards -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                <div class="bg-surface-container-lowest border border-outline-variant/30 rounded-2xl p-4 transition-all duration-200 hover:shadow-sm">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl flex items-center justify-center" style="background-color: color-mix(in srgb, var(--color-primary) 12%, transparent)">
                            <span class="material-symbols-outlined text-[20px]" style="color: var(--color-primary)">layers</span>
                        </div>
                        <div>
                            <p class="text-xl font-bold tracking-tight text-on-surface">{{ project?.epics?.length || 0 }}</p>
                            <p class="text-[10px] font-medium text-on-surface-variant/60 uppercase tracking-wide">Epics</p>
                        </div>
                    </div>
                </div>
                <div class="bg-surface-container-lowest border border-outline-variant/30 rounded-2xl p-4 transition-all duration-200 hover:shadow-sm">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl flex items-center justify-center" style="background-color: color-mix(in srgb, var(--color-tertiary) 12%, transparent)">
                            <span class="material-symbols-outlined text-[20px]" style="color: var(--color-tertiary)">list_alt</span>
                        </div>
                        <div>
                            <p class="text-xl font-bold tracking-tight text-on-surface">{{ project?.backlogs?.length || 0 }}</p>
                            <p class="text-[10px] font-medium text-on-surface-variant/60 uppercase tracking-wide">Backlog</p>
                        </div>
                    </div>
                </div>
                <div class="bg-surface-container-lowest border border-outline-variant/30 rounded-2xl p-4 transition-all duration-200 hover:shadow-sm">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl flex items-center justify-center" style="background-color: color-mix(in srgb, var(--color-success) 12%, transparent)">
                            <span class="material-symbols-outlined text-[20px]" style="color: var(--color-success)">timer</span>
                        </div>
                        <div>
                            <p class="text-xl font-bold tracking-tight text-on-surface">{{ project?.sprints?.length || 0 }}</p>
                            <p class="text-[10px] font-medium text-on-surface-variant/60 uppercase tracking-wide">Sprints</p>
                        </div>
                    </div>
                </div>
                <div class="bg-surface-container-lowest border border-outline-variant/30 rounded-2xl p-4 transition-all duration-200 hover:shadow-sm">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl flex items-center justify-center" style="background-color: color-mix(in srgb, var(--color-warning) 12%, transparent)">
                            <span class="material-symbols-outlined text-[20px]" style="color: var(--color-warning)">auto_stories</span>
                        </div>
                        <div>
                            <p class="text-xl font-bold tracking-tight text-on-surface">{{ totalStories }}</p>
                            <p class="text-[10px] font-medium text-on-surface-variant/60 uppercase tracking-wide">Stories</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabs -->
            <div class="border-b border-outline-variant/30">
                <div class="flex gap-1 -mb-px">
                    <button
                        v-for="tab in tabs"
                        :key="tab.key"
                        @click="activeTab = tab.key"
                        class="px-4 py-3 text-sm font-medium border-b-2 transition-all cursor-pointer"
                        :class="activeTab === tab.key
                            ? 'border-primary text-primary'
                            : 'border-transparent text-on-surface-variant/60 hover:text-on-surface hover:border-outline-variant/50'"
                    >
                        <span class="material-symbols-outlined text-[16px] align-text-bottom mr-1.5">{{ tab.icon }}</span>
                        {{ tab.label }}
                        <span v-if="tab.count" class="ml-1.5 text-[10px] font-semibold px-1.5 py-0.5 rounded-full bg-surface-container-high">{{ tab.count }}</span>
                    </button>
                </div>
            </div>

            <!-- Board Tab -->
            <div v-if="activeTab === 'board'" class="overflow-hidden">
                <div class="overflow-x-auto pb-4">
                    <div class="flex gap-4 min-w-max">
                <!-- Backlog Column -->
                <div
                    class="flex-shrink-0 w-80 bg-surface-container-low rounded-2xl border border-outline-variant/30 p-4 min-h-[400px] transition-colors duration-200"
                    :class="{ 'ring-2 ring-primary/50 bg-primary/5': dragOverColumn === 'backlog' }"
                    @dragover.prevent="onDragOver('backlog')"
                    @dragleave="onDragLeave"
                    @drop.prevent="onDrop('backlog', null)"
                >
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-sm font-semibold text-on-surface flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-on-surface-variant/30"></span>
                            Backlog
                        </h3>
                        <span class="text-xs font-medium text-on-surface-variant/50 bg-surface-container-high px-2 py-0.5 rounded-full">{{ boardBacklog.length }}</span>
                    </div>
                    <div class="space-y-2">
                        <div
                            v-for="item in boardBacklog"
                            :key="item.id"
                            draggable="true"
                            @dragstart="onDragStart(item, 'backlog')"
                            @dragend="onDragEnd"
                            class="group bg-surface-container-lowest rounded-xl border border-outline-variant/30 p-3.5 hover:border-outline-variant/60 hover:shadow-sm transition-all cursor-grab active:cursor-grabbing"
                            :class="{ 'opacity-50 ring-2 ring-primary': draggingItem?.id === item.id && draggingFrom === 'backlog' }"
                        >
                            <div class="flex items-start justify-between gap-2 mb-2">
                                <p class="text-sm font-medium text-on-surface line-clamp-2">{{ item.title }}</p>
                                <span class="text-[10px] font-semibold px-1.5 py-0.5 rounded-full uppercase shrink-0" :class="priorityClass(item.priority)">
                                    {{ item.priority }}
                                </span>
                            </div>
                            <p v-if="item.description" class="text-xs text-on-surface-variant/50 line-clamp-2 mb-2">{{ item.description }}</p>
                            <div class="flex items-center gap-2">
                                <span v-if="item.user_story" class="text-[10px] text-on-surface-variant/50 flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[11px]">description</span>
                                    {{ item.user_story.title }}
                                </span>
                                <span v-if="item.user_story?.story_points" class="text-[10px] text-on-surface-variant/40 ml-auto">{{ item.user_story.story_points }} pts</span>
                            </div>
                        </div>
                        <div v-if="!boardBacklog.length" class="text-center py-8">
                            <span class="material-symbols-outlined text-3xl text-on-surface-variant/20 mb-2">inbox</span>
                            <p class="text-xs text-on-surface-variant/50">No backlog items</p>
                        </div>
                    </div>
                </div>

                <!-- Sprint Columns -->
                <div
                    v-for="sprint in project?.sprints || []"
                    :key="sprint.id"
                    class="flex-shrink-0 w-80 bg-surface-container-low rounded-2xl border border-outline-variant/30 p-4 min-h-[400px] transition-colors duration-200"
                    :class="{ 'ring-2 ring-primary/50 bg-primary/5': dragOverColumn === 'sprint-' + sprint.id }"
                    @dragover.prevent="onDragOver('sprint-' + sprint.id)"
                    @dragleave="onDragLeave"
                    @drop.prevent="onDrop('sprint-' + sprint.id, sprint.id)"
                >
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-sm font-semibold text-on-surface flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full" :class="sprint.status === 'active' ? 'bg-green-500' : sprint.status === 'completed' ? 'bg-on-surface-variant/30' : 'bg-blue-400'"></span>
                            {{ sprint.name }}
                        </h3>
                        <span class="text-[10px] font-semibold px-1.5 py-0.5 rounded-full uppercase" :class="sprintStatusClass(sprint.status)">
                            {{ sprint.status }}
                        </span>
                    </div>
                    <p v-if="sprint.goal" class="text-xs text-primary font-medium mb-3 flex items-center gap-1.5 bg-primary/5 rounded-lg px-2.5 py-1.5">
                        <span class="material-symbols-outlined text-[12px]">flag</span>
                        {{ sprint.goal }}
                    </p>
                    <p v-if="sprint.start_date && sprint.end_date" class="text-[10px] text-on-surface-variant/50 mb-3 flex items-center gap-1">
                        <span class="material-symbols-outlined text-[11px]">date_range</span>
                        {{ formatDate(sprint.start_date) }} - {{ formatDate(sprint.end_date) }}
                    </p>
                    <div class="space-y-2">
                        <div
                            v-for="item in sprint.backlogItems || []"
                            :key="item.id"
                            draggable="true"
                            @dragstart="onDragStart(item, 'sprint', sprint.id)"
                            @dragend="onDragEnd"
                            class="group bg-surface-container-lowest rounded-xl border border-outline-variant/30 p-3.5 hover:border-outline-variant/60 hover:shadow-sm transition-all cursor-grab active:cursor-grabbing"
                            :class="{ 'opacity-50 ring-2 ring-primary': draggingItem?.id === item.id }"
                        >
                            <div class="flex items-start justify-between gap-2 mb-2">
                                <p class="text-sm font-medium text-on-surface line-clamp-2">{{ item.title }}</p>
                                <span class="text-[10px] font-semibold px-1.5 py-0.5 rounded-full uppercase shrink-0" :class="priorityClass(item.priority)">
                                    {{ item.priority }}
                                </span>
                            </div>
                            <p v-if="item.description" class="text-xs text-on-surface-variant/50 line-clamp-2 mb-2">{{ item.description }}</p>
                            <div class="flex items-center gap-2">
                                <span v-if="item.user_story" class="text-[10px] text-on-surface-variant/50 flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[11px]">description</span>
                                    {{ item.user_story.title }}
                                </span>
                                <button @click.stop="removeFromSprint(item.id, sprint.id)" class="ml-auto opacity-0 group-hover:opacity-100 text-[10px] font-medium text-error hover:text-error/80 transition-all cursor-pointer">
                                    Remove
                                </button>
                            </div>
                        </div>
                        <div v-if="!(sprint.backlogItems?.length)" class="text-center py-8 border-2 border-dashed border-outline-variant/30 rounded-xl">
                            <span class="material-symbols-outlined text-3xl text-on-surface-variant/20 mb-2">drag_indicator</span>
                            <p class="text-xs text-on-surface-variant/50">Drop items here</p>
                        </div>
                    </div>
                </div>

                <div v-if="!(project?.sprints?.length) && !boardBacklog.length" class="flex-1 flex flex-col items-center justify-center py-16 text-center">
                    <div class="w-16 h-16 bg-surface-container-high rounded-full flex items-center justify-center mb-4">
                        <span class="material-symbols-outlined text-3xl text-on-surface-variant/30">view_kanban</span>
                    </div>
                    <h3 class="text-lg font-semibold text-on-surface mb-1">Your board is empty</h3>
                    <p class="text-sm text-on-surface-variant/60 mb-4">Add backlog items and create sprints to start planning.</p>
                    <div class="flex items-center gap-2">
                        <button @click="showAddBacklog = true" class="inline-flex items-center gap-2 text-sm font-medium text-primary hover:text-primary/80 cursor-pointer">
                            <span class="material-symbols-outlined text-[16px]">add</span>
                            Add Backlog Item
                        </button>
                    </div>
                </div>
                    </div>
                </div>
            </div>

            <!-- Backlog Tab -->
            <div v-if="activeTab === 'backlog'">
                <div v-if="boardBacklog.length" class="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-outline-variant/30">
                                    <th class="text-left text-[10px] font-semibold text-on-surface-variant/60 uppercase tracking-wider px-5 py-3">Title</th>
                                    <th class="text-left text-[10px] font-semibold text-on-surface-variant/60 uppercase tracking-wider px-5 py-3">Priority</th>
                                    <th class="text-left text-[10px] font-semibold text-on-surface-variant/60 uppercase tracking-wider px-5 py-3">Status</th>
                                    <th class="text-left text-[10px] font-semibold text-on-surface-variant/60 uppercase tracking-wider px-5 py-3">User Story</th>
                                    <th class="text-left text-[10px] font-semibold text-on-surface-variant/60 uppercase tracking-wider px-5 py-3">Points</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-outline-variant/20">
                                <tr v-for="item in boardBacklog" :key="item.id" class="hover:bg-surface-container/50 transition-colors">
                                    <td class="px-5 py-3.5">
                                        <p class="text-sm font-medium text-on-surface">{{ item.title }}</p>
                                        <p v-if="item.description" class="text-xs text-on-surface-variant/50 mt-0.5 line-clamp-1">{{ item.description }}</p>
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full uppercase" :class="priorityClass(item.priority)">
                                            {{ item.priority }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full uppercase" :class="backlogStatusClass(item.status)">
                                            {{ item.status || 'backlog' }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <span v-if="item.user_story" class="text-xs text-on-surface-variant">{{ item.user_story.title }}</span>
                                        <span v-else class="text-xs text-on-surface-variant/30">-</span>
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <span v-if="item.user_story?.story_points" class="text-xs text-on-surface-variant/60">{{ item.user_story.story_points }}</span>
                                        <span v-else class="text-xs text-on-surface-variant/30">-</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div v-else class="text-center py-16">
                    <span class="material-symbols-outlined text-4xl text-on-surface-variant/20 mb-3">list_alt</span>
                    <h3 class="text-base font-semibold text-on-surface mb-1">No backlog items</h3>
                    <p class="text-sm text-on-surface-variant/60 mb-4">Add items to your product backlog to start planning.</p>
                    <button @click="showAddBacklog = true" class="inline-flex items-center gap-2 bg-primary text-on-primary px-4 py-2 rounded-xl font-semibold text-sm shadow-sm hover:brightness-110 transition-all cursor-pointer">
                        <span class="material-symbols-outlined text-[18px]">add</span>
                        Add Backlog Item
                    </button>
                </div>
            </div>

            <!-- Stories Tab -->
            <div v-if="activeTab === 'stories'">
                <div v-if="totalStories > 0" class="space-y-3">
                    <div v-for="epic in project?.epics || []" :key="epic.id">
                        <div v-if="epic.user_stories?.length" class="mb-4">
                            <h3 class="text-sm font-semibold text-on-surface mb-3 flex items-center gap-2">
                                <span class="material-symbols-outlined text-[16px] text-primary">hub</span>
                                {{ epic.title }}
                            </h3>
                            <div class="space-y-2">
                                <div
                                    v-for="story in epic.user_stories"
                                    :key="story.id"
                                    class="bg-surface-container-lowest rounded-xl border border-outline-variant/30 p-4 hover:shadow-sm transition-all"
                                >
                                    <div class="flex items-start justify-between gap-3 mb-2">
                                        <h4 class="text-sm font-medium text-on-surface">{{ story.title }}</h4>
                                        <span class="text-[10px] font-semibold px-1.5 py-0.5 rounded-full uppercase shrink-0" :class="priorityClass(story.priority)">
                                            {{ story.priority || 'medium' }}
                                        </span>
                                    </div>
                                    <p v-if="story.description" class="text-xs text-on-surface-variant/60 line-clamp-2 mb-2">{{ story.description }}</p>
                                    <div class="flex items-center gap-3 text-[10px] text-on-surface-variant/50">
                                        <span v-if="story.story_points" class="flex items-center gap-1">
                                            <span class="material-symbols-outlined text-[11px]">tag</span>
                                            {{ story.story_points }} pts
                                        </span>
                                        <span v-if="story.acceptance_criteria?.length" class="flex items-center gap-1">
                                            <span class="material-symbols-outlined text-[11px]">checklist</span>
                                            {{ story.acceptance_criteria.length }} criteria
                                        </span>
                                        <span class="flex items-center gap-1">
                                            <span class="material-symbols-outlined text-[11px]">flag</span>
                                            {{ story.status || 'backlog' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div v-else class="text-center py-16">
                    <span class="material-symbols-outlined text-4xl text-on-surface-variant/20 mb-3">auto_stories</span>
                    <h3 class="text-base font-semibold text-on-surface mb-1">No user stories yet</h3>
                    <p class="text-sm text-on-surface-variant/60 mb-4">Create user stories to describe requirements within your epics.</p>
                    <button @click="showAddStory = true" class="inline-flex items-center gap-2 bg-primary text-on-primary px-4 py-2 rounded-xl font-semibold text-sm shadow-sm hover:brightness-110 transition-all cursor-pointer">
                        <span class="material-symbols-outlined text-[18px]">add</span>
                        Create Story
                    </button>
                </div>
            </div>

            <!-- Epics Tab -->
            <div v-if="activeTab === 'epics'">
                <div v-if="project?.epics?.length" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div
                        v-for="epic in project.epics"
                        :key="epic.id"
                        class="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 p-5 hover:shadow-sm transition-all"
                    >
                        <div class="flex items-start justify-between gap-3 mb-3">
                            <div class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0" style="background-color: color-mix(in srgb, var(--color-primary) 12%, transparent)">
                                <span class="material-symbols-outlined text-[18px]" style="color: var(--color-primary)">hub</span>
                            </div>
                            <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full uppercase" :class="priorityClass(epic.priority)">
                                {{ epic.priority || 'medium' }}
                            </span>
                        </div>
                        <h4 class="text-sm font-semibold text-on-surface mb-1">{{ epic.title }}</h4>
                        <p v-if="epic.description" class="text-xs text-on-surface-variant/60 line-clamp-2 mb-3">{{ epic.description }}</p>
                        <div class="flex items-center justify-between pt-3 border-t border-outline-variant/20">
                            <span class="text-[10px] text-on-surface-variant/50 flex items-center gap-1">
                                <span class="material-symbols-outlined text-[12px]">description</span>
                                {{ epic.user_stories?.length || 0 }} stories
                            </span>
                            <span class="text-[10px] font-semibold px-1.5 py-0.5 rounded-full" :class="epicStatusClass(epic.status)">
                                {{ epic.status || 'planning' }}
                            </span>
                        </div>
                    </div>
                </div>
                <div v-else class="text-center py-16">
                    <span class="material-symbols-outlined text-4xl text-on-surface-variant/20 mb-3">layers</span>
                    <h3 class="text-base font-semibold text-on-surface mb-1">No epics yet</h3>
                    <p class="text-sm text-on-surface-variant/60 mb-4">Create epics to organize your work into major feature areas.</p>
                    <button @click="showAddEpic = true" class="inline-flex items-center gap-2 bg-primary text-on-primary px-4 py-2 rounded-xl font-semibold text-sm shadow-sm hover:brightness-110 transition-all cursor-pointer">
                        <span class="material-symbols-outlined text-[18px]">add</span>
                        Create Epic
                    </button>
                </div>
            </div>

            <!-- Sprints Tab -->
            <div v-if="activeTab === 'sprints'">
                <div v-if="project?.sprints?.length" class="space-y-4">
                    <div
                        v-for="sprint in project.sprints"
                        :key="sprint.id"
                        class="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 p-5 hover:shadow-sm transition-all"
                    >
                        <div class="flex items-start justify-between gap-4 mb-3">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl flex items-center justify-center" :class="sprint.status === 'active' ? 'bg-green-100 dark:bg-green-900/30' : 'bg-surface-container-high'">
                                    <span class="material-symbols-outlined text-[18px]" :class="sprint.status === 'active' ? 'text-green-600' : 'text-on-surface-variant'">timer</span>
                                </div>
                                <div>
                                    <h4 class="text-sm font-semibold text-on-surface">{{ sprint.name }}</h4>
                                    <p v-if="sprint.start_date && sprint.end_date" class="text-[10px] text-on-surface-variant/50 mt-0.5">
                                        {{ formatDate(sprint.start_date) }} - {{ formatDate(sprint.end_date) }}
                                    </p>
                                </div>
                            </div>
                            <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full uppercase" :class="sprintStatusClass(sprint.status)">
                                {{ sprint.status }}
                            </span>
                        </div>
                        <p v-if="sprint.goal" class="text-xs text-primary font-medium mb-3 flex items-center gap-1.5 bg-primary/5 rounded-lg px-3 py-2">
                            <span class="material-symbols-outlined text-[13px]">flag</span>
                            {{ sprint.goal }}
                        </p>
                        <div class="flex items-center gap-4 text-xs text-on-surface-variant/60">
                            <span class="flex items-center gap-1">
                                <span class="material-symbols-outlined text-[13px]">list_alt</span>
                                {{ sprint.backlogItems?.length || 0 }} items
                            </span>
                            <span v-if="sprint.start_date && sprint.end_date" class="flex items-center gap-1">
                                <span class="material-symbols-outlined text-[13px]">schedule</span>
                                {{ sprintDuration(sprint) }}
                            </span>
                        </div>
                        <div v-if="sprint.backlogItems?.length" class="mt-3 pt-3 border-t border-outline-variant/20 space-y-1.5">
                            <div v-for="item in sprint.backlogItems.slice(0, 5)" :key="item.id" class="flex items-center gap-2 text-xs text-on-surface-variant">
                                <span class="w-1.5 h-1.5 rounded-full bg-primary/50 shrink-0"></span>
                                <span class="truncate">{{ item.title }}</span>
                                <span class="text-[10px] font-semibold px-1.5 py-0.5 rounded-full uppercase shrink-0" :class="priorityClass(item.priority)">{{ item.priority }}</span>
                            </div>
                            <p v-if="sprint.backlogItems.length > 5" class="text-[10px] text-on-surface-variant/40 pl-3.5">+{{ sprint.backlogItems.length - 5 }} more items</p>
                        </div>
                    </div>
                </div>
                <div v-else class="text-center py-16">
                    <span class="material-symbols-outlined text-4xl text-on-surface-variant/20 mb-3">timer</span>
                    <h3 class="text-base font-semibold text-on-surface mb-1">No sprints yet</h3>
                    <p class="text-sm text-on-surface-variant/60 mb-4">Create sprints to plan your work in time-boxed iterations.</p>
                    <button @click="showAddSprint = true" class="inline-flex items-center gap-2 bg-primary text-on-primary px-4 py-2 rounded-xl font-semibold text-sm shadow-sm hover:brightness-110 transition-all cursor-pointer">
                        <span class="material-symbols-outlined text-[18px]">add</span>
                        Create Sprint
                    </button>
                </div>
            </div>
        </div>

        <!-- Add Epic Modal -->
        <div v-if="showAddEpic" class="fixed inset-0 z-50 flex items-center justify-center p-4" @click.self="showAddEpic = false">
            <div class="fixed inset-0 bg-black/40 backdrop-blur-sm"></div>
            <div class="relative w-full max-w-[440px] bg-surface-container-lowest rounded-2xl shadow-2xl border border-outline-variant/20 p-6">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background-color: color-mix(in srgb, var(--color-primary) 12%, transparent)">
                        <span class="material-symbols-outlined text-[20px]" style="color: var(--color-primary)">hub</span>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-on-surface">Add Epic</h3>
                        <p class="text-xs text-on-surface-variant/60">Group related user stories together</p>
                    </div>
                </div>
                <div class="space-y-4">
                    <div class="space-y-1.5">
                        <label class="text-sm font-medium text-on-surface">Title <span class="text-error">*</span></label>
                        <input v-model="epicForm.title" type="text" placeholder="e.g. Authentication System" class="w-full bg-surface-container-low border border-outline-variant/50 rounded-xl px-4 py-3 text-sm text-on-surface placeholder:text-on-surface-variant/40 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all" />
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-sm font-medium text-on-surface">Description</label>
                        <textarea v-model="epicForm.description" rows="3" placeholder="What does this epic cover?" class="w-full bg-surface-container-low border border-outline-variant/50 rounded-xl px-4 py-3 text-sm text-on-surface placeholder:text-on-surface-variant/40 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all resize-none" />
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div class="space-y-1.5">
                            <label class="text-sm font-medium text-on-surface">Priority</label>
                            <select v-model="epicForm.priority" class="w-full bg-surface-container-low border border-outline-variant/50 rounded-xl px-4 py-3 text-sm text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all cursor-pointer">
                                <option value="low">Low</option>
                                <option value="medium" selected>Medium</option>
                                <option value="high">High</option>
                            </select>
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-sm font-medium text-on-surface">Status</label>
                            <select v-model="epicForm.status" class="w-full bg-surface-container-low border border-outline-variant/50 rounded-xl px-4 py-3 text-sm text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all cursor-pointer">
                                <option value="planning">Planning</option>
                                <option value="in_progress">In Progress</option>
                                <option value="completed">Completed</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div v-if="epicForm.errors?.title" class="mt-2 text-sm text-error">{{ epicForm.errors.title }}</div>
                <div class="flex items-center justify-end gap-3 mt-6">
                    <button @click="showAddEpic = false" class="px-4 py-2.5 text-sm font-medium rounded-xl border border-outline-variant/50 text-on-surface hover:bg-surface-container transition-colors cursor-pointer">Cancel</button>
                    <button @click="addEpic" :disabled="submitting || !epicForm.title" class="inline-flex items-center gap-2 bg-primary text-on-primary px-5 py-2.5 rounded-xl font-semibold text-sm hover:brightness-110 transition-all disabled:opacity-50 cursor-pointer">
                        <svg v-if="submitting" class="animate-spin h-4 w-4" viewBox="0 0 24 24" fill="none"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" /><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" /></svg>
                        {{ submitting ? 'Adding...' : 'Add Epic' }}
                    </button>
                </div>
            </div>
        </div>

        <!-- Add Backlog Modal -->
        <div v-if="showAddBacklog" class="fixed inset-0 z-50 flex items-center justify-center p-4" @click.self="showAddBacklog = false">
            <div class="fixed inset-0 bg-black/40 backdrop-blur-sm"></div>
            <div class="relative w-full max-w-[440px] bg-surface-container-lowest rounded-2xl shadow-2xl border border-outline-variant/20 p-6">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background-color: color-mix(in srgb, var(--color-tertiary) 12%, transparent)">
                        <span class="material-symbols-outlined text-[20px]" style="color: var(--color-tertiary)">list_alt</span>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-on-surface">Add Backlog Item</h3>
                        <p class="text-xs text-on-surface-variant/60">Add an item to the product backlog</p>
                    </div>
                </div>
                <div class="space-y-4">
                    <div class="space-y-1.5">
                        <label class="text-sm font-medium text-on-surface">Title <span class="text-error">*</span></label>
                        <input v-model="backlogForm.title" type="text" placeholder="e.g. User registration flow" class="w-full bg-surface-container-low border border-outline-variant/50 rounded-xl px-4 py-3 text-sm text-on-surface placeholder:text-on-surface-variant/40 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all" />
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-sm font-medium text-on-surface">Description</label>
                        <textarea v-model="backlogForm.description" rows="2" placeholder="Brief description of this item" class="w-full bg-surface-container-low border border-outline-variant/50 rounded-xl px-4 py-3 text-sm text-on-surface placeholder:text-on-surface-variant/40 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all resize-none" />
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-sm font-medium text-on-surface">Priority</label>
                        <select v-model="backlogForm.priority" class="w-full bg-surface-container-low border border-outline-variant/50 rounded-xl px-4 py-3 text-sm text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all cursor-pointer">
                            <option value="low">Low</option>
                            <option value="medium" selected>Medium</option>
                            <option value="high">High</option>
                        </select>
                    </div>
                </div>
                <div v-if="backlogForm.errors?.title" class="mt-2 text-sm text-error">{{ backlogForm.errors.title }}</div>
                <div class="flex items-center justify-end gap-3 mt-6">
                    <button @click="showAddBacklog = false" class="px-4 py-2.5 text-sm font-medium rounded-xl border border-outline-variant/50 text-on-surface hover:bg-surface-container transition-colors cursor-pointer">Cancel</button>
                    <button @click="addBacklog" :disabled="submitting || !backlogForm.title" class="inline-flex items-center gap-2 bg-primary text-on-primary px-5 py-2.5 rounded-xl font-semibold text-sm hover:brightness-110 transition-all disabled:opacity-50 cursor-pointer">
                        <svg v-if="submitting" class="animate-spin h-4 w-4" viewBox="0 0 24 24" fill="none"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" /><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" /></svg>
                        {{ submitting ? 'Adding...' : 'Add Item' }}
                    </button>
                </div>
            </div>
        </div>

        <!-- Add Sprint Modal -->
        <div v-if="showAddSprint" class="fixed inset-0 z-50 flex items-center justify-center p-4" @click.self="showAddSprint = false">
            <div class="fixed inset-0 bg-black/40 backdrop-blur-sm"></div>
            <div class="relative w-full max-w-[440px] bg-surface-container-lowest rounded-2xl shadow-2xl border border-outline-variant/20 p-6">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background-color: color-mix(in srgb, var(--color-success) 12%, transparent)">
                        <span class="material-symbols-outlined text-[20px]" style="color: var(--color-success)">timer</span>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-on-surface">Add Sprint</h3>
                        <p class="text-xs text-on-surface-variant/60">Create a time-boxed iteration</p>
                    </div>
                </div>
                <div class="space-y-4">
                    <div class="space-y-1.5">
                        <label class="text-sm font-medium text-on-sprint">Name <span class="text-error">*</span></label>
                        <input v-model="sprintForm.name" type="text" placeholder="e.g. Sprint 1" class="w-full bg-surface-container-low border border-outline-variant/50 rounded-xl px-4 py-3 text-sm text-on-surface placeholder:text-on-surface-variant/40 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all" />
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-sm font-medium text-on-surface">Goal</label>
                        <input v-model="sprintForm.goal" type="text" placeholder="What should this sprint achieve?" class="w-full bg-surface-container-low border border-outline-variant/50 rounded-xl px-4 py-3 text-sm text-on-surface placeholder:text-on-surface-variant/40 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all" />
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
                <div v-if="sprintForm.errors?.name" class="mt-2 text-sm text-error">{{ sprintForm.errors.name }}</div>
                <div class="flex items-center justify-end gap-3 mt-6">
                    <button @click="showAddSprint = false" class="px-4 py-2.5 text-sm font-medium rounded-xl border border-outline-variant/50 text-on-surface hover:bg-surface-container transition-colors cursor-pointer">Cancel</button>
                    <button @click="addSprint" :disabled="submitting || !sprintForm.name" class="inline-flex items-center gap-2 bg-primary text-on-primary px-5 py-2.5 rounded-xl font-semibold text-sm hover:brightness-110 transition-all disabled:opacity-50 cursor-pointer">
                        <svg v-if="submitting" class="animate-spin h-4 w-4" viewBox="0 0 24 24" fill="none"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" /><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" /></svg>
                        {{ submitting ? 'Adding...' : 'Add Sprint' }}
                    </button>
                </div>
            </div>
        </div>

        <!-- Add Story Modal -->
        <div v-if="showAddStory" class="fixed inset-0 z-50 flex items-center justify-center p-4" @click.self="showAddStory = false">
            <div class="fixed inset-0 bg-black/40 backdrop-blur-sm"></div>
            <div class="relative w-full max-w-[500px] bg-surface-container-lowest rounded-2xl shadow-2xl border border-outline-variant/20 max-h-[90vh] overflow-y-auto">
                <div class="p-6">
                    <div class="flex items-center gap-3 mb-5">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background-color: color-mix(in srgb, var(--color-warning) 12%, transparent)">
                            <span class="material-symbols-outlined text-[20px]" style="color: var(--color-warning)">auto_stories</span>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-on-surface">Add User Story</h3>
                            <p class="text-xs text-on-surface-variant/60">Describe a user requirement</p>
                        </div>
                    </div>
                    <div class="space-y-4">
                        <div class="space-y-1.5">
                            <label class="text-sm font-medium text-on-surface">Epic <span class="text-error">*</span></label>
                            <select v-model="storyForm.epic_id" class="w-full bg-surface-container-low border border-outline-variant/50 rounded-xl px-4 py-3 text-sm text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all">
                                <option value="">Select an epic</option>
                                <option v-for="epic in project?.epics || []" :key="epic.id" :value="epic.id">{{ epic.title }}</option>
                            </select>
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-sm font-medium text-on-surface">Title <span class="text-error">*</span></label>
                            <input v-model="storyForm.title" type="text" placeholder="e.g. As a user, I want to..." class="w-full bg-surface-container-low border border-outline-variant/50 rounded-xl px-4 py-3 text-sm text-on-surface placeholder:text-on-surface-variant/40 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all" />
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-sm font-medium text-on-surface">Description <span class="text-error">*</span></label>
                            <textarea v-model="storyForm.description" rows="3" placeholder="Describe the user story..." class="w-full bg-surface-container-low border border-outline-variant/50 rounded-xl px-4 py-3 text-sm text-on-surface placeholder:text-on-surface-variant/40 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all resize-none" />
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-sm font-medium text-on-surface">Acceptance Criteria</label>
                            <div v-for="(criteria, index) in storyForm.acceptance_criteria" :key="index" class="flex items-center gap-2 mb-2">
                                <input v-model="storyForm.acceptance_criteria[index]" type="text" placeholder="Enter criteria..." class="flex-1 bg-surface-container-low border border-outline-variant/50 rounded-xl px-4 py-2.5 text-sm text-on-surface placeholder:text-on-surface-variant/40 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all" />
                                <button type="button" @click="storyForm.acceptance_criteria.splice(index, 1)" class="p-1.5 hover:bg-error-container/20 rounded-lg transition-colors text-on-surface-variant/40 hover:text-error cursor-pointer">
                                    <span class="material-symbols-outlined text-[16px]">close</span>
                                </button>
                            </div>
                            <button type="button" @click="storyForm.acceptance_criteria.push('')" class="inline-flex items-center gap-1.5 text-xs font-medium text-primary hover:text-primary/80 cursor-pointer">
                                <span class="material-symbols-outlined text-[14px]">add</span>
                                Add Criteria
                            </button>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div class="space-y-1.5">
                                <label class="text-sm font-medium text-on-surface">Priority</label>
                                <select v-model="storyForm.priority" class="w-full bg-surface-container-low border border-outline-variant/50 rounded-xl px-4 py-3 text-sm text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all">
                                    <option value="low">Low</option>
                                    <option value="medium">Medium</option>
                                    <option value="high">High</option>
                                </select>
                            </div>
                            <div class="space-y-1.5">
                                <label class="text-sm font-medium text-on-surface">Story Points</label>
                                <input v-model.number="storyForm.story_points" type="number" min="1" max="100" placeholder="1" class="w-full bg-surface-container-low border border-outline-variant/50 rounded-xl px-4 py-3 text-sm text-on-surface placeholder:text-on-surface-variant/40 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all" />
                            </div>
                        </div>
                    </div>
                    <div v-if="storyForm.errors?.epic_id || storyForm.errors?.title || storyForm.errors?.description" class="mt-3 p-3 bg-error/10 rounded-xl">
                        <p v-if="storyForm.errors?.epic_id" class="text-sm text-error">{{ storyForm.errors.epic_id }}</p>
                        <p v-if="storyForm.errors?.title" class="text-sm text-error">{{ storyForm.errors.title }}</p>
                        <p v-if="storyForm.errors?.description" class="text-sm text-error">{{ storyForm.errors.description }}</p>
                    </div>
                    <div class="flex items-center justify-end gap-3 mt-6">
                        <button @click="showAddStory = false" class="px-4 py-2.5 text-sm font-medium rounded-xl border border-outline-variant/50 text-on-surface hover:bg-surface-container transition-colors cursor-pointer">Cancel</button>
                        <button @click="addStory" :disabled="submitting || !storyForm.epic_id || !storyForm.title || !storyForm.description" class="inline-flex items-center gap-2 bg-primary text-on-primary px-5 py-2.5 rounded-xl font-semibold text-sm hover:brightness-110 transition-all disabled:opacity-50 cursor-pointer">
                            <svg v-if="submitting" class="animate-spin h-4 w-4" viewBox="0 0 24 24" fill="none"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" /><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" /></svg>
                            {{ submitting ? 'Adding...' : 'Add Story' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { ref, computed } from 'vue'
import { Head, Link, router, useForm } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/Authenticated.vue'

const props = defineProps({
    project: { type: Object, required: true },
})

const activeTab = ref('board')
const showAddEpic = ref(false)
const showAddStory = ref(false)
const showAddBacklog = ref(false)
const showAddSprint = ref(false)
const submitting = ref(false)
const openBacklogMenu = ref(null)
const addingToSprint = ref(null)

// Drag and drop
const draggingItem = ref(null)
const draggingFrom = ref(null)
const draggingFromSprintId = ref(null)
const dragOverColumn = ref(null)

const epicForm = useForm({ title: '', description: '', priority: 'medium', status: 'planning' })
const storyForm = useForm({ epic_id: '', title: '', description: '', acceptance_criteria: [''], priority: 'medium', story_points: null })
const backlogForm = useForm({ title: '', description: '', priority: 'medium' })
const sprintForm = useForm({ name: '', goal: '', start_date: '', end_date: '' })

const totalStories = computed(() => {
    return (props.project?.epics || []).reduce((sum, epic) => sum + (epic.user_stories?.length || 0), 0)
})

const boardBacklog = computed(() => {
    const sprintIds = new Set()
    for (const sprint of props.project?.sprints || []) {
        for (const item of sprint.backlogItems || []) {
            sprintIds.add(item.id)
        }
    }
    return (props.project?.backlogs || []).filter(b => !sprintIds.has(b.id))
})

const tabs = computed(() => [
    { key: 'board', label: 'Board', icon: 'view_kanban', count: null },
    { key: 'backlog', label: 'Backlog', icon: 'list_alt', count: boardBacklog.value.length },
    { key: 'stories', label: 'Stories', icon: 'auto_stories', count: totalStories.value },
    { key: 'epics', label: 'Epics', icon: 'layers', count: props.project?.epics?.length || 0 },
    { key: 'sprints', label: 'Sprints', icon: 'sprint', count: props.project?.sprints?.length || 0 },
])

async function addEpic() {
    submitting.value = true
    try {
        const response = await fetch(`/api/projects/${props.project.id}/epics`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            body: JSON.stringify({ title: epicForm.title, description: epicForm.description, priority: epicForm.priority, status: epicForm.status }),
        })
        if (response.ok) {
            showAddEpic.value = false
            epicForm.reset()
            router.reload({ only: ['project'] })
        }
    } catch (e) {
        console.error(e)
    } finally {
        submitting.value = false
    }
}

async function addStory() {
    submitting.value = true
    try {
        const criteria = storyForm.acceptance_criteria.filter(c => c.trim() !== '')
        const response = await fetch(`/api/projects/${props.project.id}/stories`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            body: JSON.stringify({
                epic_id: storyForm.epic_id,
                title: storyForm.title,
                description: storyForm.description,
                acceptance_criteria: criteria.length > 0 ? criteria : null,
                priority: storyForm.priority,
                story_points: storyForm.story_points,
            }),
        })
        if (response.ok) {
            showAddStory.value = false
            storyForm.reset()
            router.reload({ only: ['project'] })
        } else {
            const data = await response.json()
            if (data.errors) {
                storyForm.errors = data.errors
            }
        }
    } catch (e) {
        console.error(e)
    } finally {
        submitting.value = false
    }
}

async function addBacklog() {
    submitting.value = true
    try {
        const response = await fetch(`/api/projects/${props.project.id}/backlog`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            body: JSON.stringify({ title: backlogForm.title, description: backlogForm.description, priority: backlogForm.priority }),
        })
        if (response.ok) {
            showAddBacklog.value = false
            backlogForm.reset()
            router.reload({ only: ['project'] })
        }
    } catch (e) {
        console.error(e)
    } finally {
        submitting.value = false
    }
}

async function addSprint() {
    submitting.value = true
    try {
        const response = await fetch(`/api/projects/${props.project.id}/sprints`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            body: JSON.stringify({ name: sprintForm.name, goal: sprintForm.goal, start_date: sprintForm.start_date, end_date: sprintForm.end_date }),
        })
        if (response.ok) {
            showAddSprint.value = false
            sprintForm.reset()
            router.reload({ only: ['project'] })
        }
    } catch (e) {
        console.error(e)
    } finally {
        submitting.value = false
    }
}

function formatDate(date) {
    if (!date) return ''
    return new Date(date).toLocaleDateString('en-US', { month: 'short', day: 'numeric' })
}

function sprintDuration(sprint) {
    if (!sprint.start_date || !sprint.end_date) return ''
    const start = new Date(sprint.start_date)
    const end = new Date(sprint.end_date)
    const days = Math.ceil((end - start) / (1000 * 60 * 60 * 24))
    return days <= 7 ? `${days}d` : `${Math.ceil(days / 7)}w`
}

function priorityClass(priority) {
    const map = {
        high: 'text-red-600 bg-red-50 dark:bg-red-950 dark:text-red-400',
        medium: 'text-amber-600 bg-amber-50 dark:bg-amber-950 dark:text-amber-400',
        low: 'text-green-600 bg-green-50 dark:bg-green-950 dark:text-green-400',
    }
    return map[priority?.toLowerCase()] || 'text-on-surface-variant bg-surface-container-high'
}

function statusClass(status) {
    const map = {
        planning: 'text-blue-600 bg-blue-50 dark:bg-blue-950 dark:text-blue-400',
        active: 'text-green-600 bg-green-50 dark:bg-green-950 dark:text-green-400',
        completed: 'text-on-surface-variant bg-surface-container-high',
    }
    return map[status] || 'text-on-surface-variant bg-surface-container-high'
}

function sprintStatusClass(status) {
    const map = {
        planned: 'text-blue-600 bg-blue-50 dark:bg-blue-950 dark:text-blue-400',
        active: 'text-green-600 bg-green-50 dark:bg-green-950 dark:text-green-400',
        completed: 'text-on-surface-variant bg-surface-container-high',
    }
    return map[status] || 'text-on-surface-variant bg-surface-container-high'
}

function epicStatusClass(status) {
    const map = {
        planning: 'text-blue-600 bg-blue-50 dark:bg-blue-950 dark:text-blue-400',
        in_progress: 'text-amber-600 bg-amber-50 dark:bg-amber-950 dark:text-amber-400',
        completed: 'text-green-600 bg-green-50 dark:bg-green-950 dark:text-green-400',
    }
    return map[status] || 'text-on-surface-variant bg-surface-container-high'
}

function backlogStatusClass(status) {
    const map = {
        backlog: 'text-on-surface-variant bg-surface-container-high',
        todo: 'text-blue-600 bg-blue-50 dark:bg-blue-950 dark:text-blue-400',
        in_progress: 'text-amber-600 bg-amber-50 dark:bg-amber-950 dark:text-amber-400',
        completed: 'text-green-600 bg-green-50 dark:bg-green-950 dark:text-green-400',
    }
    return map[status] || 'text-on-surface-variant bg-surface-container-high'
}

function toggleBacklogMenu(itemId) {
    openBacklogMenu.value = openBacklogMenu.value === itemId ? null : itemId
}

function getCsrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
}

async function addToSprint(backlogId, sprintId) {
    addingToSprint.value = backlogId
    try {
        const response = await fetch(`/api/projects/${props.project.id}/sprints/${sprintId}/items`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': getCsrfToken(),
            },
            body: JSON.stringify({ backlog_id: backlogId }),
        })
        const result = await response.json()
        if (response.ok) {
            openBacklogMenu.value = null
            router.reload({ only: ['project'] })
        } else {
            console.error(result.message || 'Failed to add to sprint')
        }
    } catch (e) {
        console.error(e)
    } finally {
        addingToSprint.value = null
    }
}

async function removeFromSprint(backlogId, sprintId) {
    try {
        const response = await fetch(`/api/projects/${props.project.id}/sprints/${sprintId}/items`, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': getCsrfToken(),
            },
            body: JSON.stringify({ backlog_id: backlogId }),
        })
        if (response.ok) {
            router.reload({ only: ['project'] })
        }
    } catch (e) {
        console.error(e)
    }
}

// Drag and drop handlers
function onDragStart(item, from, sprintId = null) {
    draggingItem.value = item
    draggingFrom.value = from
    draggingFromSprintId.value = sprintId
}

function onDragEnd() {
    draggingItem.value = null
    draggingFrom.value = null
    draggingFromSprintId.value = null
    dragOverColumn.value = null
}

function onDragOver(column) {
    dragOverColumn.value = column
}

function onDragLeave() {
    dragOverColumn.value = null
}

async function onDrop(toColumn, toSprintId) {
    dragOverColumn.value = null

    if (!draggingItem.value) return

    const itemId = draggingItem.value.id
    const from = draggingFrom.value
    const fromSprintId = draggingFromSprintId.value

    // Same column, no move needed
    if (from === toColumn) return

    // Moving from backlog to sprint
    if (from === 'backlog' && toColumn.startsWith('sprint-')) {
        await addToSprint(itemId, toSprintId)
        return
    }

    // Moving from sprint to backlog
    if (from === 'sprint' && toColumn === 'backlog') {
        await removeFromSprint(itemId, fromSprintId)
        return
    }

    // Moving from one sprint to another
    if (from === 'sprint' && toColumn.startsWith('sprint-') && fromSprintId !== toSprintId) {
        await removeFromSprint(itemId, fromSprintId)
        await addToSprint(itemId, toSprintId)
        return
    }

    onDragEnd()
}
</script>
