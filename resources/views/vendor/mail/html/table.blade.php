@php
    $headers = $headers ?? [];
    $rows = $rows ?? [];
@endphp
<table class="data-table" width="100%" cellpadding="0" cellspacing="0" role="presentation" style="width: 100%; margin: 16px 0; border: 1px solid {{ config('email.colors.outline_variant', '#bfc9c5') }}; border-radius: 8px; overflow: hidden; border-collapse: collapse;">
    @if(count($headers) > 0)
        <thead>
            <tr>
                @foreach($headers as $header)
                    <th style="background-color: {{ config('email.colors.surface_container_low', '#f2f4f0') }}; padding: 12px 16px; text-align: left; font-size: 13px; font-weight: 600; color: {{ config('email.colors.on_surface', '#191c1b') }}; border-bottom: 1px solid {{ config('email.colors.outline_variant', '#bfc9c5') }};">
                        {{ $header }}
                    </th>
                @endforeach
            </tr>
        </thead>
    @endif
    <tbody>
        @foreach($rows as $row)
            <tr>
                @foreach($row as $cell)
                    <td style="padding: 12px 16px; font-size: 14px; color: {{ config('email.colors.on_surface_variant', '#3f4946') }}; border-bottom: 1px solid {{ config('email.colors.surface_container', '#eceee9') }};">
                        {{ $cell }}
                    </td>
                @endforeach
            </tr>
        @endforeach
    </tbody>
</table>
