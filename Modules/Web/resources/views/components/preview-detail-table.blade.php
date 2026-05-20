<table>
    @foreach($data as $key => $value)
        <tr>
            <td><strong>{{$key}}</strong></td>
            <td><strong>:</strong></td>
            <td>{{$value}}</td>
        </tr>
    @endforeach
</table>
