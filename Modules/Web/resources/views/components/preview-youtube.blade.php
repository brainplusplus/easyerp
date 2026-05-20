@if ($path)
    <iframe src="{{ asset($path) }}" width="100%" height="500px"></iframe>
    <a href="{{ asset($path) }}" target="_blank">Lihat {{ $name }}</a>
@else
    <p>{{$name}} tidak di upload</p>
@endif
