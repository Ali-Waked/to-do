@php
    $color = $color ?? config('email.colors.primary', '#00685f');
    $textColor = $textColor ?? '#ffffff';
@endphp
<table class="action" align="center" width="100%" cellpadding="0" cellspacing="0" role="presentation" style="margin: 24px 0;">
    <tr>
        <td align="center">
            <table width="100%" border="0" cellpadding="0" cellspacing="0" role="presentation">
                <tr>
                    <td align="center">
                        <table border="0" cellpadding="0" cellspacing="0" role="presentation">
                            <tr>
                                <td>
                                    <a href="{{ $url }}" class="button" target="_blank" rel="noopener" style="display: inline-block; background-color: {{ $color }}; color: {{ $textColor }}; font-family: {{ config('email.font.family') }}; font-size: {{ config('email.font.size_body', '15px') }}; font-weight: 600; line-height: 1; text-decoration: none; padding: 14px 32px; border-radius: 100px; letter-spacing: -0.2px;">
                                        {{ $slot }}
                                    </a>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
