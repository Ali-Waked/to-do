@component('mail::message')

# Task completed!

Hi {{ $notifyUser->name }},

**{{ $completedBy->name }}** has completed a task.

@component('mail::panel')
**Task Details:**

- **Title:** {{ $task->title }}
- **Priority:** {{ ucfirst($task->priority) }}
- **Completed by:** {{ $completedBy->name }}
@if($task->category)
- **Category:** {{ $task->category->name }}
@endif
@endcomponent

@component('mail::button', ['url' => $taskUrl])
View Task
@endcomponent

Great progress! Keep up the good work.

Thanks,<br>
{{ config('email.defaults.signature', 'The ' . config('email.brand.name') . ' Team') }}

@endcomponent
