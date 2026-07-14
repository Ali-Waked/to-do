@component('mail::message')

# Welcome to {{ config('email.brand.name', config('app.name')) }}!

Hi {{ $user->name }},

Thank you for joining **{{ config('email.brand.name') }}**! We're excited to have you on board.

{{ config('email.brand.name') }} helps you manage tasks, collaborate with teams, and plan sprints — all in one place.

@component('mail::panel')
**Here's what you can do:**

- Create and organize tasks with categories
- Collaborate with teams on projects
- Use AI-powered sprint planning
- Track your progress with analytics
@endcomponent

@component('mail::button', ['url' => $loginUrl])
Go to Dashboard
@endcomponent

If you have any questions, feel free to reach out to our support team at [{{ config('email.brand.support_email') }}](mailto:{{ config('email.brand.support_email') }}).

Thanks,<br>
{{ config('email.defaults.signature', 'The ' . config('email.brand.name') . ' Team') }}

@endcomponent
