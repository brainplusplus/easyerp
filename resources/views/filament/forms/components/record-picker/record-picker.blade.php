<x-dynamic-component
    :component="$getFieldWrapperView()"
    :field="$field"
>
    <div class="space-y-2">
        <div class="flex items-center gap-2">
            <x-filament::button
                type="button"
                color="primary"
                wire:click="$emit('openRecordPickerModal', '{{ $getStatePath() }}', '{{ $getModel() }}', {{ json_encode($getSearchFields()) }}, {{ $isMultiple() ? 'true' : 'false' }})"
            >
                Pilih Record
            </x-filament::button>

            <x-filament::button
                type="button"
                color="gray"
                wire:click="$emit('openRecordCreationModal', '{{ $getModel() }}')"
            >
                Baru
            </x-filament::button>
        </div>

        @if($state)
            <div class="text-sm text-gray-600">
                {{ $isMultiple() ? json_encode($state) : $state }}
            </div>
        @endif
    </div>
</x-dynamic-component>
