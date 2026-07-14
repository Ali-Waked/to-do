@component('mail::message')

# New task assigned to you

Hi {{ $assignee->name }},

**{{ $assigner->name }}** has assigned you a new task.

@component('mail::panel')
**Task Details:**

- **Title:** {{ $task->title }}
- **Priority:** {{ ucfirst($task->priority) }}
- **Status:** {{ ucfirst(str_replace('_', ' ', $task->status)) }}
@if($task->due_date)
- **Due Date:** {{ $task->due_date->format('M d, Y') }}
@endif
@if($task->category)
- **Category:** {{ $task->category->name }}
@endif
@endcomponent

@if($task->description)
@component('mail::panel')
{!! $task->description !!}
@endcomponent
@endif

@component('mail::button', ['url' => $taskUrl])
View Task
@endcomponent

Thanks,<br>
{{ config('email.defaults.signature', 'The ' . config('email.brand.name') . ' Team') }}

@endcomponent
