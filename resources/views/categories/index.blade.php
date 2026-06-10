<x-layouts.main-layout page-name="Categories">
    <x-slot:search>
        <div
            class="hidden sm:flex items-center bg-surface-container-low px-sm py-xs rounded-full border border-outline-variant">
            <span class="material-symbols-outlined text-on-surface-variant text-[20px]">search</span>
            <input
                class="bg-transparent border-none focus:ring-0 text-body-md placeholder:text-on-surface-variant w-48 lg:w-64"
                placeholder="Search categories..." type="text">
        </div>
    </x-slot:search>
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-md mb-xl mb-10">
        <div>
            <h2
                class="font-headline-lg-mobile md:font-headline-lg text-headline-lg-mobile md:text-headline-lg text-on-surface">
                Manage Workspaces</h2>
            <p class="font-body-lg text-body-lg text-on-surface-variant mt-xs">Organize your tasks by context
                and track overall progress.</p>
        </div>
        <a href="{{ route('categories.create') }}"
            class="bg-primary text-on-primary px-lg py-sm rounded-full font-bold flex items-center justify-center gap-xs shadow-sm hover:opacity-90 transition-all">
            <span class="material-symbols-outlined">create_new_folder</span>
            Create New Category
        </a>
    </div>
    <!-- Bento Grid of Categories -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">

        @foreach ($categories as $category)
            <a href="{{ route('categories.show', $category->uuid) }}"
                class="bg-surface-container-lowest rounded-xl p-6 border border-outline-variant card-shadow card-hover transition-all cursor-pointer group flex flex-col h-full">

                <!-- Header -->
                <div class="flex justify-between items-start mb-6">
                    <div class="w-12 h-12 flex items-center justify-center rounded-xl text-primary"
                        style="background-color: {{ $category['color'] }}20; color: {{ $category['color'] }}">
                        <span class="material-symbols-outlined">
                            {{ $category['icon'] ?? 'folder' }}
                        </span>
                    </div>

                    <button class="material-symbols-outlined text-outline hover:text-on-surface transition-colors p-1">
                        more_vert
                    </button>
                </div>

                <!-- Content -->
                <div class="flex-1">
                    <h3 class="font-headline-md text-headline-md text-on-surface mb-1">
                        {{ $category['name'] }}
                    </h3>

                    <p class="font-label-sm text-label-sm text-on-surface-variant mb-6">
                        {{ $category['description'] ?? 'No description' }}
                    </p>
                </div>

                <!-- Footer (placeholder values since not in your array) -->
                <div class="mt-auto space-y-3">
                    <div class="flex justify-between text-label-sm text-on-surface-variant font-medium">
                        <span>Progress</span>
                        <span>{{ $category['progress'] ?? 0 }}%</span>
                    </div>

                    <div class="h-[6px] w-full bg-surface-container-highest rounded-full overflow-hidden">
                        <div class="h-full bg-primary transition-all duration-700"
                            style="width: {{ $category['progress'] ?? 0 }}%"></div>
                    </div>
                </div>

            </a>
        @endforeach

    </div>
</x-layouts.main-layout>
