<x-layouts.main-layout page-name="Tasks">
    <!-- <x-slot:header> -->
    <!-- </x-slot:header> -->
    <x-slot:search>
        <div
            class="hidden md:flex items-center bg-surface-container rounded-full px-4 py-2 border border-outline-variant">
            <span class="material-symbols-outlined text-outline mr-2">search</span>
            <input class="bg-transparent border-none focus:ring-0 text-body-md w-64" placeholder="Search tasks..."
                type="text" />
        </div>
    </x-slot:search>
    <div class="max-w-container-max mx-auto">
        <header class="mb-lg">
            <h1 class="font-headline-lg text-headline-lg text-on-surface mb-2">My Tasks</h1>
            <p class="text-on-surface-variant font-body-md text-body-md">Stay on top of your workflow and
                priorities.</p>
        </header>
        <!-- Filters Bar -->
        {{-- <div class="flex flex-wrap gap-md mb-lg items-center">
                    <div
                        class="flex items-center gap-sm bg-surface-container-lowest p-xs rounded-xl card-shadow border border-outline-variant">
                        <span
                            class="pl-3 text-label-sm font-label-sm text-outline uppercase tracking-wider">Priority</span>
                        <div class="flex gap-1">
                            <button
                                class="px-4 py-1.5 rounded-lg text-body-md font-bold bg-error-container text-on-error-container transition-all active:scale-95">High</button>
                            <button
                                class="px-4 py-1.5 rounded-lg text-body-md hover:bg-surface-container-high transition-all">Medium</button>
                            <button
                                class="px-4 py-1.5 rounded-lg text-body-md hover:bg-surface-container-high transition-all">Low</button>
                        </div>
                    </div>
                    <div
                        class="flex items-center gap-sm bg-surface-container-lowest p-xs rounded-xl card-shadow border border-outline-variant">
                        <span
                            class="pl-3 text-label-sm font-label-sm text-outline uppercase tracking-wider">Category</span>
                        <div class="flex gap-1">
                            <button
                                class="px-4 py-1.5 rounded-lg text-body-md font-bold bg-primary-container text-on-primary-container transition-all active:scale-95">All</button>
                            <button
                                class="px-4 py-1.5 rounded-lg text-body-md hover:bg-surface-container-high transition-all">Work</button>
                            <button
                                class="px-4 py-1.5 rounded-lg text-body-md hover:bg-surface-container-high transition-all">Personal</button>
                            <button
                                class="px-4 py-1.5 rounded-lg text-body-md hover:bg-surface-container-high transition-all">Shopping</button>
                        </div>
                    </div>
                </div> --}}
        <!-- Task List Section (Asymmetric / Clean Grid) -->
        <div class="grid grid-cols-1 gap-md">
            <!-- Task Item 1 -->
            <div
                class="bg-surface-container-lowest p-md rounded-xl card-shadow task-card-hover border border-transparent transition-all flex items-start gap-md group">
                <input class="custom-checkbox mt-1" type="checkbox" />
                <div class="flex-grow">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="font-headline-md text-headline-md text-on-surface task-title">Finalize Q4
                            Marketing Proposal</h3>
                        <span
                            class="bg-error-container text-on-error-container text-label-sm px-3 py-1 rounded-full font-label-sm uppercase">High</span>
                    </div>
                    <div class="flex flex-wrap gap-base items-center text-on-surface-variant">
                        <div class="flex items-center gap-1">
                            <span class="material-symbols-outlined text-[18px]">calendar_today</span>
                            <span class="text-body-md font-body-md">Due tomorrow</span>
                        </div>
                        <div class="w-1 h-1 bg-outline-variant rounded-full"></div>
                        <div class="flex items-center gap-1">
                            <span class="material-symbols-outlined text-[18px]">label</span>
                            <span class="text-body-md font-body-md">Work</span>
                        </div>
                        <div class="w-1 h-1 bg-outline-variant rounded-full"></div>
                        <div class="flex items-center gap-1">
                            <span class="material-symbols-outlined text-[18px]">attachment</span>
                            <span class="text-body-md font-body-md">2 files</span>
                        </div>
                    </div>
                </div>
                <button
                    class="opacity-0 group-hover:opacity-100 p-2 hover:bg-surface-container rounded-lg transition-all">
                    <span class="material-symbols-outlined">more_vert</span>
                </button>
            </div>
            <!-- Task Item 2 -->
            <div
                class="bg-surface-container-lowest p-md rounded-xl card-shadow task-card-hover border border-transparent transition-all flex items-start gap-md group">
                <input class="custom-checkbox mt-1" type="checkbox" />
                <div class="flex-grow">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="font-headline-md text-headline-md text-on-surface task-title">Weekly grocery
                            run - Whole Foods</h3>
                        <span
                            class="bg-surface-container-highest text-on-surface-variant text-label-sm px-3 py-1 rounded-full font-label-sm uppercase">Low</span>
                    </div>
                    <div class="flex flex-wrap gap-base items-center text-on-surface-variant">
                        <div class="flex items-center gap-1">
                            <span class="material-symbols-outlined text-[18px]">calendar_today</span>
                            <span class="text-body-md font-body-md">Saturday, 10 AM</span>
                        </div>
                        <div class="w-1 h-1 bg-outline-variant rounded-full"></div>
                        <div class="flex items-center gap-1">
                            <span class="material-symbols-outlined text-[18px]">label</span>
                            <span class="text-body-md font-body-md">Shopping</span>
                        </div>
                    </div>
                </div>
                <button
                    class="opacity-0 group-hover:opacity-100 p-2 hover:bg-surface-container rounded-lg transition-all">
                    <span class="material-symbols-outlined">more_vert</span>
                </button>
            </div>
            <!-- Task Item 3 (Completed) -->
            <div
                class="bg-surface-container-low p-md rounded-xl task-completed flex items-start gap-md group opacity-70">
                <input checked="" class="custom-checkbox mt-1" type="checkbox" />
                <div class="flex-grow">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="font-headline-md text-headline-md text-on-surface task-title">Morning
                            Exercise (30m)</h3>
                        <span
                            class="bg-secondary-fixed text-on-secondary-fixed-variant text-label-sm px-3 py-1 rounded-full font-label-sm uppercase">Medium</span>
                    </div>
                    <div class="flex flex-wrap gap-base items-center text-on-surface-variant">
                        <div class="flex items-center gap-1">
                            <span class="material-symbols-outlined text-[18px]">label</span>
                            <span class="text-body-md font-body-md">Personal</span>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Progress Indicator Card (Bento Style) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-md mt-lg">
                <div
                    class="bg-primary-container text-on-primary-container p-lg rounded-2xl flex flex-col justify-between card-shadow min-h-[160px]">
                    <div>
                        <h4 class="font-headline-md text-headline-md mb-2">Productivity Pulse</h4>
                        <p class="font-body-md text-body-md opacity-90">You have completed 12 tasks this week.
                            Keep the momentum going!</p>
                    </div>
                    <div class="w-full bg-primary bg-opacity-30 h-1.5 rounded-full mt-4">
                        <div class="bg-on-primary h-1.5 rounded-full" style="width: 75%"></div>
                    </div>
                </div>
                <div
                    class="bg-surface-container-lowest border border-outline-variant p-lg rounded-2xl card-shadow flex items-center justify-center">
                    <div class="text-center">
                        <div
                            class="w-16 h-16 bg-tertiary-fixed text-on-tertiary-fixed rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="material-symbols-outlined text-3xl">emoji_events</span>
                        </div>
                        <h4 class="font-headline-md text-headline-md">New Goal!</h4>
                        <p class="font-body-md text-body-md text-on-surface-variant">Complete 5 more work tasks
                            to unlock the 'Focus Master' badge.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.main-layout>
