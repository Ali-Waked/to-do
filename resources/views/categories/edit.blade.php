<x-layouts.main-layout>
    <main class="w-full md:ml-64 p-gutter pb-24 md:pb-gutter">
        <!-- Header -->
        <header
            class="sticky -mt-6 top-0 z-30 bg-surface flex items-center justify-between w-full px-gutter h-20 border-b border-outline-variant">
            <div class="flex items-center gap-md">
                <h1 class="font-headline-lg text-headline-lg text-on-surface">Edit {{ $category->name }}</h1>
            </div>
            <a href="{{ route('categories.index') }}"
                class="hidden md:flex items-center gap-base text-on-surface-variant hover:text-primary transition-colors font-body-md text-body-md">
                Back to Overview
            </a>
        </header>
        <!-- Form Area -->
        <div class="flex-grow flex flex-col items-center py-xl px-margin-mobile md:px-gutter -mt-12">
            <div class="w-full max-w-xl bg-surface-container-lowest rounded-xl p-lg card-shadow">
                @include('categories._form', [
                    'method' => 'PUT',
                    'action' => route('categories.update', $category->uuid),
                    'category' => $category,
                ])
            </div>

        </div>
    </main>
</x-layouts.main-layout>
