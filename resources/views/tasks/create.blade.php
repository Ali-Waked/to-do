<x-layouts.main-layout>

    @include('tasks._form', [
        'action' => route('tasks.store'),
        'task' => new \App\Models\Task(),
        'method' => 'POST',
    ])
</x-layouts.main-layout>
