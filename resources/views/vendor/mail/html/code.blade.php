<table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="margin: 20px 0;">
    <tr>
        <td style="background-color: {{ config('email.colors.surface_container_low', '#f2f4f0') }}; border: 1px solid {{ config('email.colors.outline_variant', '#bfc9c5') }}; border-radius: 8px; padding: 16px 20px; font-family: 'SF Mono', 'Fira Code', 'Fira Mono', Menlo, Consolas, monospace; font-size: 18px; color: {{ config('email.colors.on_surface', '#191c1b') }}; word-break: break-all; text-align: center; letter-spacing: 4px; font-weight: 600;">
            {{ $slot }}
        </td>
    </tr>
</table>
