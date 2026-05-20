@if(count($list) > 0)
<table class="min-w-full divide-y divide-gray-200 dark:divide-neutral-700">
    <thead>
    <tr>
        @foreach($list[0] as $key => $value)
            <th scope="col" class="px-6 py-3 text-xs font-medium text-gray-500 uppercase dark:text-neutral-500">{{$key}}</th>
        @endforeach
    </tr>
    </thead>
    <tbody class="divide-y divide-gray-200 dark:divide-neutral-700">
    @foreach($list as $key => $row)
        <tr>
{{--            @foreach($row as $rowKey => $columnValue)--}}
{{--                @if(is_array($columnValue))--}}
{{--                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800 dark:text-neutral-200">{{json_encode($columnValue)}}</td>--}}
{{--                @else--}}
{{--                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800 dark:text-neutral-200">{{$columnValue}}</td>--}}
{{--                @endif--}}
{{--            @endforeach--}}

                @foreach($list[0] as $rowKey => $columnValue)
                    @if(is_array($row[$rowKey]))
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800 dark:text-neutral-200">
                            {!! \App\Helpers\JsonHelper::jsonToTable($row[$rowKey]) !!}
                        </td>
                    @else
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800 dark:text-neutral-200">{{$row[$rowKey]}}</td>
                    @endif
                @endforeach
        </tr>
    @endforeach
    </tbody>
</table>
@else
    <p>No data</p>
@endif
