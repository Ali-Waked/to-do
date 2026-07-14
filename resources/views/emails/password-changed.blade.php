@component('mail::message')

# Password changed successfully

Hi {{ $user->name }},

Your password has been changed successfully.

@component('mail::alert', ['type' => 'warning'])
If you did not make this change, please contact our support team immediately at [{{ config('email.brand.support_email') }}]({{ $supportUrl }}).
@endcomponent

@component('mail::panel')
**Account Details:**

- **Email:** {{ $user->email }}
- **Changed at:** {{ now()->format('M d, Y \a\t h:i A') }}
@endcomponent

For security, you may want to:
- Review your recent account activity
- Update your password again if needed
- Enable two-factor authentication

Thanks,<br>
{{ config('email.defaults.signature', 'The ' . config('email.brand.name') . ' Team') }}

@endcomponent
