<tr>
    <td class="header" align="center">
        <a href="{{ config('email.brand.website_url', url('/')) }}" class="logo" style="text-decoration: none;">
            {{ config('email.brand.name', config('app.name', 'TaskFlow')) }}
        </a>
        @if(config('email.brand.tagline'))
            <p style="font-size: 13px; color: #6f7976; margin: 8px 0 0; letter-spacing: -0.1px;">
                {{ config('email.brand.tagline') }}
            </p>
        @endif
    </td>
</tr>
