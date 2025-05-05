<div>
aaaa
    {{ $this->id }}
    <br/>sdfsd
    {{time()}}
    {{ $this->getTable() }}

    <!-- Tombol Select, mengirimkan nilai ke komponen SelectLookup -->
{{--    <x-filament::button wire:click="selectRecord({{ $this->getTableRecords()->first()?->id ?? 0 }})">--}}
{{--        Select--}}
{{--    </x-filament::button>--}}
{{--    <div>--}}
    <button wire:click="mountAction('show', { id: 12345 })">
        Button
    </button>

    @script
    <script>
        $wire.mountSelectTableBulkAction('choose', @js($this->selectedRecords)) /* The IDs of your selected rows */
    </script>
    @endscript

{{--    @script--}}


{{--    @endscript--}}
{{--    <a href="#" wire:click=="$wire.$refresh()">--}}
{{--        Refresh this component using an Alpine click event!--}}
{{--    </a>--}}
        <x-filament-actions::modals />
{{--    </div>--}}
</div>
