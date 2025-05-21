{{--layout: 'fitData', XXXXX--}}

{{--responsiveLayout: 'collapse'--}}
<div
    x-data="{
        tabulator: null,
        init() {
            this.tabulator = new Tabulator('#previewTable', {
                    data: @js($rows),
                    columns: @js($columns),
                    renderHorizontal:'virtual',
                    pagination: 'local',
                    paginationSize: 10,
                    height: '400px'
            });
        }
    }"
>
    <div
        id="previewTable"
        class="fi-ta-container bg-white dark:bg-gray-900 rounded-xl shadow-sm"
        style="min-height: 400px;"
    >
        <div class="fi-ta-empty-state p-6 text-center text-gray-500">
            Memuat data...
        </div>
    </div>
</div>
