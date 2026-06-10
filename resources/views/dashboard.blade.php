<x-layouts.main-layout>
    <x-slot:search>
        <div class="text-gray-900">
            <span class="text-body-md">Welcome back,<span class="font-bold"> {{ Auth::user()->name }}</span>
                👋</span>
        </div>
    </x-slot:search>
</x-layouts.main-layout>
