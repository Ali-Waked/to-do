@component('mail::message')

# You've been invited to a team!

Hi {{ $invitee->name }},

**{{ $inviter->name }}** has invited you to join **{{ $team->name }}** on {{ config('email.brand.name') }}.

@component('mail::panel')
**Team Details:**

- **Team:** {{ $team->name }}
- **Role:** {{ ucfirst($role) }}
- **Invited by:** {{ $inviter->name }}
@endcomponent

@component('mail::button', ['url' => $acceptUrl])
View Team
@endcomponent

If you don't want to join this team, you can safely ignore this email.

Thanks,<br>
{{ config('email.defaults.signature', 'The ' . config('email.brand.name') . ' Team') }}

@endcomponent
