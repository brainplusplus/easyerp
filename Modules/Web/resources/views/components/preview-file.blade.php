@if ($path)
    @if ($type == "Image")
        <img src="{{ asset('storage/'.$path) }}" width="100%" height="600px"></img>
    @else
        <iframe src="{{ asset('storage/'.$path) }}" width="100%" height="600px"></iframe>
    @endif
    <a href="{{ asset('storage/'.$path) }}" target="_blank">Download {{ $name }}</a>
@else
    <p>{{$name}} tidak di upload</p>
@endif
