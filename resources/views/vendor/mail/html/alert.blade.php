@php
    $type = $type ?? 'info';
    $styles = match($type) {
        'success' => 'background-color: ' . config('email.colors.success_bg', '#e8f5e9') . '; border: 1px solid ' . config('email.colors.success', '#2e7d32') . '; color: ' . config('email.colors.success', '#2e7d32'),
        'warning' => 'background-color: ' . config('email.colors.warning_bg', '#fff3e0') . '; border: 1px solid ' . config('email.colors.warning', '#e65100') . '; color: ' . config('email.colors.warning', '#e65100'),
        'error' => 'background-color: ' . config('email.colors.error_bg', '#ffdad6') . '; border: 1px solid ' . config('email.colors.error', '#ba1a1a') . '; color: ' . config('email.colors.error', '#ba1a1a'),
        default => 'background-color: ' . config('email.colors.info_bg', '#e3f2fd') . '; border: 1px solid ' . config('email.colors.info', '#1565c0') . '; color: ' . config('email.colors.info', '#1565c0'),
    };
    $icon = $icon ?? match($type) {
        'success' => '&#10004;',
        'warning' => '&#9888;',
        'error' => '&#10006;',
        default => '&#8505;',
    };
@endphp
<table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="margin: 20px 0;">
    <tr>
        <td style="border-radius: 12px; padding: 16px 20px; {{ $styles }}; font-size: 14px; font-weight: 500;">
            <span style="margin-right: 8px;">{!! $icon !!}</span>
            {!! Illuminate\Mail\Markdown::parse($slot) !!}
        </td>
    </tr>
</table>
