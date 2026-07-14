{!! strip_tags($header) !!}

{!! strip_tags($slot) !!}
@if (isset($actionText))
{{ $actionText }}: {!! $actionUrl !!}
@endif
{!! strip_tags($subcopy) !!}

{!! strip_tags($footer) !!}
