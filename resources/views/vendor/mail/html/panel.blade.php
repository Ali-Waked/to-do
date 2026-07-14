@php
    $bgColor = $bgColor ?? config('email.colors.surface_container_low', '#f2f4f0');
@endphp
<table class="panel" width="100%" cellpadding="0" cellspacing="0" role="presentation" style="background-color: {{ $bgColor }}; border-radius: 12px; margin: 16px 0; border: 1px solid {{ config('email.colors.outline_variant', '#bfc9c5') }};">
    <tr>
        <td style="padding: 20px 24px;">
            {!! Illuminate\Mail\Markdown::parse($slot) !!}
        </td>
    </tr>
</table>
