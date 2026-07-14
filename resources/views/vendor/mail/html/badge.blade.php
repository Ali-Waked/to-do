@php
    $color = $color ?? 'primary';
    $styles = match($color) {
        'success' => 'background-color: ' . config('email.colors.success_bg', '#e8f5e9') . '; color: ' . config('email.colors.success', '#2e7d32'),
        'warning' => 'background-color: ' . config('email.colors.warning_bg', '#fff3e0') . '; color: ' . config('email.colors.warning', '#e65100'),
        'error' => 'background-color: ' . config('email.colors.error_bg', '#ffdad6') . '; color: ' . config('email.colors.error', '#ba1a1a'),
        default => 'background-color: ' . config('email.colors.primary_light', '#9cf2e0') . '; color: ' . config('email.colors.primary_dark', '#004d44'),
    };
@endphp
<span style="display: inline-block; padding: 4px 12px; border-radius: 100px; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; {{ $styles }}">
    {{ $slot }}
</span>
