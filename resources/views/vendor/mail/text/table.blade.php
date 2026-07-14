@if (isset($head) && $head)
@foreach ($head as $column)
{{ $column }}{!! $loop->last ? '' : ' |' !!}
@endforeach
@endif
@foreach ($body as $row)
@foreach ($row as $cell)
{!! strip_tags($cell) !!}{!! $loop->last ? '' : ' |' !!}
@endforeach
@endforeach
