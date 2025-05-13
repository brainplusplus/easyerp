@if ($url)
    @if ($type == "Image")
        <img src="{{ $url }}" width="100%" height="600px" alt='preview' class='w-48 rounded border'></img>
    @else
{{--        <iframe width="100%" height="600px"--}}
{{--                src="https://view.officeapps.live.com/op/embed.aspx?src={{ urlencode($url) }}&embedded=true"--}}
{{--                class='w-full h-64 border rounded'--}}
{{--            frameborder="0"--}}
{{--        ></iframe>--}}
        <iframe width="100%" height="600px"
            src="https://docs.google.com/gview?url={{ urlencode($url) }}&embedded=true"
                class='w-full h-64 border rounded'
            frameborder="0"
        ></iframe>
    @endif
{{--    https://gist.github.com/tzmartin/1cf85dc3d975f94cfddc04bc0dd399be--}}
    <a href="{{ $url }}" target="_blank"
       class='text-primary-600 underline'>
        📄 Open in new tab of : {{ $name }}
    </a>
@else
    <p>{{$name}} tidak di upload</p>
@endif

