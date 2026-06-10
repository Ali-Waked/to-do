<form action="{{ $action }}" method="POST" class="w-full md:ml-64 p-gutter pb-24 md:pb-gutter">

    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    {{-- HEADER --}}
    <header
        class="sticky -mt-6 mb-6 top-0 z-50 flex items-center justify-between w-full px-gutter h-16 bg-surface border-b border-outline-variant">

        <h1 class="font-headline-md text-primary font-bold">
            {{ isset($task->id) ? 'Edit Task' : 'New Task' }}
        </h1>

        <div class="flex items-center gap-base">
            <a href="{{ route('tasks.index') }}"
                class="px-md py-sm text-on-surface-variant hover:bg-surface-container-low rounded-lg">
                Discard
            </a>

            <button type="submit"
                class="px-md py-sm bg-primary text-on-primary rounded-lg font-bold hover:opacity-90 active:scale-95 transition">
                {{ isset($task->id) ? 'Update Task' : 'Create Task' }}
            </button>
        </div>
    </header>

    <div class="w-full max-w-container-max grid grid-cols-1 lg:grid-cols-12 gap-lg">

        {{-- LEFT --}}
        <div class="lg:col-span-8 space-y-md">

            <div class="bg-surface-container-lowest p-md md:p-lg rounded-xl border border-outline-variant/30">

                {{-- TITLE --}}
                <div class="mb-lg">
                    <label class="block text-label-sm uppercase text-outline mb-xs">Task Title</label>

                    <input name="title" value="{{ old('title', $task->title ?? '') }}" required
                        placeholder="What needs to be done?"
                        class="w-full bg-transparent border-b-2 border-outline-variant py-sm text-headline-lg focus:border-primary" />
                </div>

                {{-- DESCRIPTION --}}
                <div class="mb-lg">
                    <label class="block text-label-sm uppercase text-outline mb-xs">Description</label>

                    <textarea name="description" rows="6" placeholder="Add more details..."
                        class="w-full p-md bg-surface-container-low rounded-lg ring-1 ring-outline-variant focus:ring-2 focus:ring-primary resize-none">{{ old('description', $task->description ?? '') }}</textarea>
                </div>

                {{-- SUBTASKS --}}
                <div>

                    <div class="flex justify-between items-center mb-base">
                        <label class="text-label-sm uppercase text-outline">Sub-tasks</label>
                        <span class="text-primary font-bold" id="subtask-count">1 Step</span>
                    </div>

                    <div id="subtask-container" class="space-y-sm">

                        {{-- existing --}}
                        <div class="flex items-center gap-sm subtask-item group">
                            <span class="material-symbols-outlined text-outline-variant">radio_button_unchecked</span>

                            <input type="text" name="subtasks[]"
                                value="{{ old('subtasks.0', 'Gather project requirements') }}"
                                class="flex-1 bg-transparent border-none focus:ring-0" />

                            <button type="button" class="opacity-0 group-hover:opacity-100 text-error subtask-delete">
                                <span class="material-symbols-outlined text-[18px]">delete</span>
                            </button>
                        </div>

                        {{-- placeholder --}}
                        <div class="flex items-center gap-sm subtask-item group placeholder">
                            <span class="material-symbols-outlined text-outline-variant">add</span>

                            <input type="text" placeholder="Add a step..."
                                class="flex-1 bg-transparent border-none focus:ring-0" />

                            <button type="button" class="opacity-0 group-hover:opacity-100 text-primary subtask-add">
                                <span class="material-symbols-outlined text-[18px]">add</span>
                            </button>
                        </div>

                    </div>

                    <button type="button" id="add-subtask-btn"
                        class="mt-md text-primary hover:underline flex items-center gap-sm">
                        <span class="material-symbols-outlined">add_circle</span>
                        Add another sub-task
                    </button>

                </div>
            </div>
        </div>

        {{-- RIGHT --}}
        <aside class="lg:col-span-4 space-y-md">

            <div class="bg-surface-container-lowest p-md rounded-xl border border-outline-variant/30">

                <h3 class="text-label-sm uppercase text-outline mb-md">Settings</h3>

                {{-- DATE --}}
                <div
                    class="relative flex items-center justify-between p-sm bg-surface-container-low rounded-lg hover:bg-surface-container-high transition-colors cursor-pointer mb-2">
                    <label for="due-date" class="flex items-center gap-sm cursor-pointer select-none">
                        <span class="material-symbols-outlined text-primary">calendar_today</span>
                        <span class="font-body-md text-body-md">Due Date</span>
                    </label>

                    <div class="relative">
                        <input type="date" id="due-date" name="due_date"
                            value="{{ old('due_date', isset($task->due_date) ? \Carbon\Carbon::parse($task->due_date)->format('Y-m-d') : '') }}"
                            class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                            onchange="document.getElementById('due-date-display').innerText = this.value || 'Set date'" />

                        <span id="due-date-display" class="font-body-md text-on-surface-variant pointer-events-none">
                            {{ old('due_date', isset($task->due_date) ? \Carbon\Carbon::parse($task->due_date)->format('Y-m-d') : 'Set date') }}
                        </span>
                    </div>
                </div>
                <div
                    class="relative flex items-center justify-between p-sm bg-surface-container-low rounded-lg hover:bg-surface-container-high transition-colors cursor-pointer mb-2">
                    <label for="reminder-time" class="flex items-center gap-sm cursor-pointer select-none">
                        <span class="material-symbols-outlined text-primary">schedule</span>
                        <span class="font-body-md text-body-md">Reminder Time</span>
                    </label>

                    <div class="relative">
                        <input type="time" id="reminder-time" name="reminder_time"
                            value="{{ old('reminder_time', isset($task->reminder_time) ? \Carbon\Carbon::parse($task->reminder_time)->format('H:i') : '') }}"
                            class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                            onchange="document.getElementById('reminder-display').innerText = this.value || 'Set time'" />

                        <span id="reminder-display" class="font-body-md text-on-surface-variant pointer-events-none">
                            {{ old('reminder_time', isset($task->reminder_time) ? \Carbon\Carbon::parse($task->reminder_time)->format('H:i') : 'Set time') }}
                        </span>
                    </div>
                </div>

                {{-- CATEGORY --}}
                <div
                    class="relative flex items-center justify-between p-sm bg-surface-container-low rounded-lg hover:bg-surface-container-high transition-colors">
                    <label for="category_id" class="flex items-center gap-sm select-none">
                        <span class="material-symbols-outlined text-primary">label</span>
                        <span class="font-body-md text-body-md">Category</span>
                    </label>

                    <div class="relative w-1/2">
                        <select id="category_id" name="category_id"
                            class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                            <option value="">Select category</option>

                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id', $task->category_id ?? '') == $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>

                        <span id="category-display" class="font-body-md text-on-surface-variant pointer-events-none">
                            @php
                                $selectedCategory = $categories->firstWhere(
                                    'id',
                                    old('category_id', $task->category_id ?? null),
                                );
                            @endphp

                            {{ $selectedCategory->name ?? 'Select category' }}
                        </span>
                    </div>
                </div>

                {{-- PRIORITY (CLEAN RADIO + PEER) --}}
                <div class="grid grid-cols-3 gap-sm mt-md">
                    @foreach (\App\Enums\TaskPriority::cases() as $priority)
                        <label class="cursor-pointer">
                            <input type="radio" name="priority" value="{{ $priority->value }}" class="peer sr-only"
                                @checked(old('priority', $task->priority->value ?? 'medium') === $priority->value)>

                            <div
                                class="w-18 h-11 flex items-center justify-center rounded-lg border text-center transition border-outline-variant text-sm
                                    {{ $priority->checkedClass() }}">
                                {{ $priority->label() }}
                            </div>
                        </label>
                    @endforeach
                </div>

            </div>
        </aside>
    </div>
</form>

<x-slot:script>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const container = document.getElementById("subtask-container");
            const counter = document.getElementById("subtask-count");
            const addBtn = document.getElementById("add-subtask-btn");

            function updateCounter() {
                const items = container.querySelectorAll(".subtask-item:not(.placeholder)");
                counter.textContent = `${items.length} Step${items.length !== 1 ? 's' : ''}`;
            }

            function addTask(value = "") {
                const row = document.createElement("div");
                row.className = "flex items-center gap-sm subtask-item group";

                row.innerHTML = `
            <span class="material-symbols-outlined text-outline-variant">radio_button_unchecked</span>
            <input type="text" name="subtasks[]" value="${value}"
                class="flex-1 bg-transparent border-none focus:ring-0" />
            <button type="button" class="opacity-0 group-hover:opacity-100 text-error subtask-delete">
                <span class="material-symbols-outlined text-[18px]">delete</span>
            </button>
        `;

                container.prepend(row);
                updateCounter();
            }

            container.addEventListener("click", (e) => {
                const del = e.target.closest(".subtask-delete");
                if (del) {
                    del.closest(".subtask-item").remove();
                    updateCounter();
                }
            });

            addBtn.addEventListener("click", () => addTask(""));

            container.addEventListener("keydown", (e) => {
                if (e.key === "Enter") {
                    const input = e.target;
                    if (input.name !== "subtasks[]") return;

                    e.preventDefault();

                    if (input.value.trim()) {
                        addTask(input.value.trim());
                        input.value = "";
                    }
                }
            });

            updateCounter();
        });
    </script>
</x-slot:script>
