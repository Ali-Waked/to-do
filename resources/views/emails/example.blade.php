@component('mail::message')

# Email Template Example

This is an example email showing all available components.

@component('mail::divider')
@endcomponent

## Alert Components

@component('mail::alert', ['type' => 'success'])
This is a success alert message.
@endcomponent

@component('mail::alert', ['type' => 'warning'])
This is a warning alert message.
@endcomponent

@component('mail::alert', ['type' => 'error'])
This is an error alert message.
@endcomponent

@component('mail::alert', ['type' => 'info'])
This is an info alert message.
@endcomponent

## Code Block

@component('mail::code')
ABC123
@endcomponent

## Badge Components

@component('mail::badge', ['color' => 'primary'])
Primary
@endcomponent

@component('mail::badge', ['color' => 'success'])
Success
@endcomponent

@component('mail::badge', ['color' => 'warning'])
Warning
@endcomponent

@component('mail::badge', ['color' => 'error'])
Error
@endcomponent

## Panel Component

@component('mail::panel')
This is a panel component. It can contain any content and is styled with a background color and rounded corners.
@endcomponent

## Table Component

@component('mail::table', ['headers' => ['Name', 'Status', 'Priority'], 'rows' => [['Task 1', 'Completed', 'High'], ['Task 2', 'In Progress', 'Medium'], ['Task 3', 'To Do', 'Low']]])
@endcomponent

## Button Component

@component('mail::button', ['url' => '#'])
Primary Button
@endcomponent

@component('mail::button', ['url' => '#', 'color' => '#4a6360'])
Secondary Button
@endcomponent

## Divider

@component('mail::divider')
@endcomponent

## Spacer

@component('mail::spacer', ['height' => 24])
@endcomponent

Thanks,<br>
{{ config('email.defaults.signature', 'The ' . config('email.brand.name') . ' Team') }}

@endcomponent
