<x-layouts.main-layout>
    <main class="w-full md:ml-64 p-gutter pb-24 md:pb-gutter" x-data="taskPage()">
        <header
            class="sticky -mt-6 top-0 z-30 bg-surface flex items-center justify-between w-full px-gutter h-20 border-b border-outline-variant mb-4">
            <div class="flex items-center gap-md">
                <h1 class="font-headline-md text-headline-md font-bold text-primary">Categories</h1>
                <div
                    class="hidden sm:flex items-center bg-surface-container-low px-sm py-xs rounded-full border border-outline-variant">
                    <span class="material-symbols-outlined text-on-surface-variant text-[20px]">search</span>
                    <input
                        class="bg-transparent border-none focus:ring-0 text-body-md placeholder:text-on-surface-variant w-48 lg:w-64"
                        placeholder="Search categories..." type="text">
                </div>
            </div>
            <div class="flex items-center gap-sm">
                <button
                    class="material-symbols-outlined p-base rounded-full hover:bg-surface-container-low transition-colors text-on-surface-variant">notifications</button>
                <div class="h-8 w-[1px] bg-outline-variant mx-xs"></div>
                <button
                    class="bg-primary-container text-on-primary-container px-md py-xs rounded-full font-bold font-body-md hover:opacity-80 transition-all">Add
                    Task</button>
                <img alt="User Profile" class="w-8 h-8 rounded-full ml-xs"
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuD0IHwp20df2O83r9U8H0CNmI_xPvRXRMSoeoMSdKVSjJbUE6LNLLwnqL8mhSnsbFcpU2Y5WOMR1UFxKOG6n7RBenGkLYKUe5YVJcBYdIQlw4KWM9GXWd4pXfMo9VX5Vbo2ACJMO_iaJEEwRr8K98ZjnslAcyufJe9dr7X_BSkDzDhRDsf6mSqW3fAl7wvj8oFer8csN_ht1B2PSpj9y8tKE39j0P64TDHLsksPDOGBwjMj4I5qPX5ZqMxMGiP5FzqMQf2Ir3fLl10">
            </div>
        </header>

        {{-- ================= HEADER ================= --}}
        <div class="max-w-container-max mx-auto">

            <div class="flex flex-col md:flex-row md:items-end justify-between gap-md mb-xl">

                <div>
                    <nav class="flex items-center gap-xs text-label-sm text-on-surface-variant mb-xs">
                        <span class="hover:text-primary cursor-pointer">Categories</span>
                        <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                        <span class="text-on-surface font-bold">{{ $category->name }}</span>
                    </nav>

                    <div class="flex items-center gap-sm">
                        <div class="w-3 h-10 bg-primary rounded-full"></div>
                        <h1 class="font-headline-lg text-on-surface">{{ $category->name }}</h1>
                    </div>

                    <p class="text-body-lg text-on-surface-variant max-w-2xl">
                        {{ $category->description }}
                    </p>
                </div>

                <div class="flex items-center gap-sm">

                    {{-- EDIT --}}
                    <a href="{{ route('categories.edit', $category->uuid) }}"
                        class="px-md py-sm border rounded-lg flex items-center gap-xs">
                        <span class="material-symbols-outlined text-[20px]">edit</span>
                        Edit
                    </a>

                    {{-- DELETE --}}
                    <button @click="openDeleteModal()"
                        class="px-md py-sm border border-error text-error rounded-lg flex items-center gap-xs">
                        <span class="material-symbols-outlined text-[20px]">delete</span>
                        Delete
                    </button>

                </div>
            </div>

            {{-- ================= TASK STATS ================= --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-md mb-xl">

                <div class="p-md border rounded-xl">
                    <span class="text-label-sm">Completion Rate</span>
                    <div class="text-primary text-headline-lg font-bold">{{ $stats['progress'] }}%</div>
                </div>

                <div class="p-md border rounded-xl">
                    <span class="text-label-sm">Active Tasks</span>
                    <div class="text-headline-lg font-bold">{{ $stats['active'] }}</div>
                </div>

                <div class="p-md border rounded-xl">
                    <span class="text-label-sm">High Priority</span>
                    <div class="text-error text-headline-lg font-bold">{{ $stats['high'] }}</div>
                </div>

                <div class="p-md border rounded-xl">
                    <span class="text-label-sm">Overdue</span>
                    <div class="text-headline-lg font-bold">{{ $stats['overdue'] }}</div>
                </div>

            </div>

            {{-- ================= TASK LIST ================= --}}
            <div class="grid grid-cols-1 xl:grid-cols-3 gap-lg">

                {{-- LEFT TASKS --}}
                <div class="xl:col-span-2 flex flex-col gap-sm">

                    @foreach ($tasks as $task)
                        <div class="flex items-center gap-md p-md border rounded-xl">

                            {{-- STATUS CHECK --}}
                            <div class="w-6 h-6 rounded-full border flex items-center justify-center">
                                @if ($task->status === \App\Enums\TaskStatus::COMPLETED)
                                    <span class="material-symbols-outlined text-primary">check</span>
                                @endif
                            </div>

                            {{-- CONTENT --}}
                            <div class="flex-1">

                                <div class="flex justify-between">
                                    <h3
                                        class="font-semibold {{ $task->status === 'completed' ? 'line-through opacity-60' : '' }}">
                                        {{ $task->title }}
                                    </h3>

                                    {{-- PRIORITY BADGE --}}
                                    <span
                                        class="px-sm py-[2px] rounded-full text-label-sm
                                    @if ($task->priority === 'high') bg-error-container text-error
                                    @elseif($task->priority === 'medium') bg-yellow-100 text-yellow-700
                                    @else bg-surface-container-highest @endif">
                                        {{ ucfirst($task->priority) }}
                                    </span>
                                </div>

                                <div class="text-label-sm text-on-surface-variant flex gap-md">
                                    <span>{{ $task->due_date ?? 'No date' }}</span>
                                </div>

                            </div>

                        </div>
                    @endforeach

                    {{-- ADD TASK BUTTON --}}
                    <button @click="openAddTaskModal('{{ $category->name }}', {{ $category->id }})"
                        class="mt-4 p-md border-dashed border rounded-xl w-full flex justify-center gap-xs">
                        <span class="material-symbols-outlined">add</span>
                        Add Task to {{ $category->name }}
                    </button>

                </div>

            </div>

        </div>

        {{-- ================= DELETE MODAL ================= --}}
        <div x-show="deleteModal" class="fixed inset-0 bg-black/50 flex items-center justify-center">

            <div class="bg-white p-6 rounded-xl w-96">

                <h2 class="text-lg font-bold mb-4">Confirm Delete</h2>

                <p class="mb-6 text-sm text-gray-600">
                    Are you sure you want to delete this category?
                </p>

                <div class="flex justify-end gap-sm">

                    <button @click="deleteModal = false" class="px-4 py-2 border rounded">
                        Cancel
                    </button>

                    <form method="POST" action="{{ route('categories.destroy', $category->id) }}">
                        @csrf
                        @method('DELETE')

                        <button class="px-4 py-2 bg-red-600 text-white rounded">
                            Delete
                        </button>
                    </form>

                </div>

            </div>
        </div>

        {{-- ================= ADD TASK MODAL ================= --}}
        <div x-show="addTaskModal" class="fixed inset-0 bg-black/50 flex items-center justify-center">

            <div class="bg-white p-6 rounded-xl w-96">

                <h2 class="text-lg font-bold mb-4">
                    Add Task to <span x-text="categoryName"></span>
                </h2>

                <form method="POST" action="{{ route('tasks.store') }}">
                    @csrf

                    <input type="hidden" name="category_id" :value="categoryId">

                    <input type="text" name="title" placeholder="Task title"
                        class="w-full border border-gray-500 p-2 mb-3 rounded">

                    <textarea name="description" placeholder="Task description"
                        class="resize-none w-full bolrder border-gray-500 p-2 mb-2 rounded"></textarea>


                    <div
                        class="relative flex items-center justify-between p-sm  border-gray-500 rounded hover:bg-surface-container-low transition-colors cursor-pointer mb-3 border">
                        <label for="due-date" class="flex items-center gap-sm cursor-pointer select-none">
                            <span class="material-symbols-outlined text-primary">calendar_today</span>
                            <span class="font-body-md text-body-md">Due Date</span>
                        </label>

                        <div class="relative">
                            <input type="date" id="due-date" name="due_date"
                                value="{{ old('due_date', isset($task->due_date) ? \Carbon\Carbon::parse($task->due_date)->format('Y-m-d') : '') }}"
                                class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                                onchange="document.getElementById('due-date-display').innerText = this.value || 'Set date'" />

                            <span id="due-date-display"
                                class="font-body-md text-on-surface-variant pointer-events-none">
                                {{ old('due_date', isset($task->due_date) ? \Carbon\Carbon::parse($task->due_date)->format('Y-m-d') : 'Set date') }}
                            </span>
                        </div>
                    </div>

                    <div
                        class="relative flex items-center justify-between p-sm border border-gray-500  rounded-lg hover:bg-surface-container-low transition-colors cursor-pointer mb-3">
                        <label for="reminder-time" class="flex items-center gap-sm cursor-pointer select-none">
                            <span class="material-symbols-outlined text-primary">schedule</span>
                            <span class="font-body-md text-body-md">Reminder Time</span>
                        </label>

                        <div class="relative">
                            <input type="time" id="reminder-time" name="reminder_time"
                                value="{{ old('reminder_time', isset($task->reminder_time) ? \Carbon\Carbon::parse($task->reminder_time)->format('H:i') : '') }}"
                                class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                                onchange="document.getElementById('reminder-display').innerText = this.value || 'Set time'" />

                            <span id="reminder-display"
                                class="font-body-md text-on-surface-variant pointer-events-none">
                                {{ old('reminder_time', isset($task->reminder_time) ? \Carbon\Carbon::parse($task->reminder_time)->format('H:i') : 'Set time') }}
                            </span>
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-sm ">
                        @foreach (\App\Enums\TaskPriority::cases() as $priority)
                            <label class="cursor-pointer">
                                <input type="radio" name="priority" value="{{ $priority->value }}"
                                    class="peer sr-only" @checked(old('priority', $task->priority->value ?? 'medium') === $priority->value)>

                                <div
                                    class="w-18 h-11 flex items-center justify-center rounded-lg border text-center transition border-outline-variant text-sm
                                    {{ $priority->checkedClass() }}">
                                    {{ $priority->label() }}
                                </div>
                            </label>
                        @endforeach
                    </div>

                    <div class="flex justify-end gap-sm mt-6">
                        <button type="button" @click="addTaskModal = false" class="border px-4 py-2">
                            Cancel
                        </button>

                        <button class="bg-primary text-white px-4 py-2 rounded">
                            Save
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </main>

    {{-- ================= ALPINE JS ================= --}}
    <x-slot:script>
        <script>
            function taskPage() {
                return {
                    deleteModal: false,
                    addTaskModal: false,
                    categoryName: '',
                    categoryId: null,

                    openDeleteModal() {
                        this.deleteModal = true;
                    },

                    openAddTaskModal(name, id) {
                        this.categoryName = name;
                        this.categoryId = id;
                        this.addTaskModal = true;
                    }
                }
            }
        </script>
    </x-slot:script>

</x-layouts.main-layout>
