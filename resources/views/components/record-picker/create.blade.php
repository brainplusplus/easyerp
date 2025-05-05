
<div>
    <x-filament::input
        wire:model="search"
        placeholder="Search"
        class="mb-4"
    />

    <button wire:click="$emit('openRecordPickerModal', '{{ $name }}', '{{ $modelClass }}', {{ json_encode($searchFields) }}, {{ $isMultiple ? 'true' : 'false' }})">
        Open Record Picker
    </button>

    <button wire:click="$emit('openRecordCreationModal', '{{ $modelClass }}')">
        Add New Record
    </button>

    @if ($isMultiple)
        <ul>
            @foreach($selectedRecords as $record)
                <li>{{ $record }}</li>
            @endforeach
        </ul>
    @else
        <div>{{ implode(', ', $selectedRecords) }}</div>
    @endif
</div>
