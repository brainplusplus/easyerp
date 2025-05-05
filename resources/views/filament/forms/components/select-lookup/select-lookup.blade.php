<x-dynamic-component :component="$getFieldWrapperView()" :field="$field">
    {{time()}}
    @include("filament-forms::components.select")
{{--    {!!  $renderTable() !!}--}}
        {!!  $renderTable2() !!}
    {{--@@php
        $tableContent = $renderTable();
    @@endphp


        <div id="list-table">
        @json($renderTable())
    </div>
    <script>
    var test = '';
    </script>
        <script>

            function refreshTable(){
                // alert('refreshTable')
                var listTable = document.getElementById('list-table');
                listTable.innerHTML = '';
                var contents = @json($renderTable());
                listTable.innerHTML = contents;
            }
            refreshTable();

        </script>--}}
</x-dynamic-component>
{{--<x-filament::modal>--}}
{{--    <x-slot name="trigger">--}}
{{--        <x-filament::button>--}}
{{--            Open modal--}}
{{--        </x-filament::button>--}}
{{--    </x-slot>--}}

{{--<livewire:select-lookup-table--}}
{{--    :key="time()"--}}
{{--    :id="$getStatePath()"--}}
{{--    :statePath="$getStatePath()"--}}
{{--    :selectedRecords="$getState()"--}}
{{--    :lookupQuery="$getLookupQuery()"--}}
{{--/>--}}
<script>

    function triggerSelectRecords(records) {
        console.log('test')
        // alert('sdfsdf');
        // Livewire.all()[1].$wire.mountSelectTableBulkAction('choose',records)
        {{--Livewire.mountSelectTableBulkAction('choose', @js($this->selectedRecords)) /* The IDs of your selected rows */--}}
        setTimeout(function() {
            const rows = document.querySelectorAll('tr'); // Pilih semua elemen <tr>

            records.forEach(record => {
                // Iterasi melalui semua baris dan periksa wire:key
                rows.forEach(row => {
                    const wireKey = row.getAttribute('wire:key'); // Ambil nilai dari wire:key
                    if (wireKey && wireKey.match(/table\.records\.\d+/)) { // Cocokkan dengan pola 'table.records.' diikuti angka
                        // Cocokkan bagian dinamis dari wire:key dengan record
                        const checkbox = row.querySelector('input[type="checkbox"]');
                        checkbox.checked = false;
                        if (wireKey.match(`table.records.${record}`)) {
                            // Temukan checkbox terkait dengan record
                            if (checkbox && !checkbox.checked) {
                                checkbox.click(); // Klik checkbox jika belum dicentang
                            }
                        }
                    }
                });
            });
        }, 500);


    }


</script>

{{--</x-filament::modal>--}}

