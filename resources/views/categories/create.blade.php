<x-layouts.main-layout page-name="Create New Category">

    <!-- Form Area -->
    <div class="flex-grow flex flex-col items-center py-xl px-margin-mobile md:px-gutter -mt-12">
        <div class="w-full max-w-xl bg-surface-container-lowest rounded-xl p-lg card-shadow">
            @include('categories._form', [
                'method' => 'POST',
                'action' => route('categories.store'),
                'category' => new App\Models\Category(),
            ])
        </div>

    </div>
</x-layouts.main-layout>
