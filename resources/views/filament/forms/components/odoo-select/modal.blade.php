<x-dynamic-component
    :component="$component->getFieldWrapperView()"
    :field="$component"
>
    <div x-data="{
        state: $wire.entangle('{{ $component->getStatePath() }}'),
        selectedRecords: @entangle('data.selectedRecords').defer,

        init: function () {
            this.$watch('selectedRecords', (value) => {
                if (value === null || value === undefined) return

                const isMultiple = {{ $component->isMultiple() ? 'true' : 'false' }}

                if (isMultiple) {
                    this.state = value
                } else {
                    this.state = value.length ? value[0] : null
                }

                $wire.closeModal()
            })
        }
    }">
        <div class="space-y-4">
            @php
                $columns = $component->getTableColumns();
                $modifyQuery = $component->getModifyTableQueryUsing();
                $options = $component->getOptions();

                // If options is a Collection of models, get the query
                if ($options instanceof \Illuminate\Support\Collection) {
                    if ($options->isNotEmpty() && $options->first() instanceof \Illuminate\Database\Eloquent\Model) {
                        $modelClass = get_class($options->first());
                        $query = $modelClass::query();

                        if ($modifyQuery) {
                            $query = $modifyQuery($query);
                        }

                        $data = $query->get();
                    } else {
                        $data = $options;
                    }
                }
                // If options is a callable, execute it to get data
                else if (is_callable($options)) {
                    $data = $options();
                }
                // If options is an array, convert to collection
                else if (is_array($options)) {
                    $data = collect($options);
                }
                else {
                    $data = collect();
                }
            @endphp

            <div class="overflow-hidden overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-700">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-800">
                        <tr>
                            <th scope="col" class="w-12 px-4 py-3 text-left">
                                <span class="sr-only">Select</span>
                            </th>
                            @foreach($columns as $column)
                                <th scope="col" class="px-4 py-3 text-left text-sm font-medium text-gray-500 dark:text-gray-400">
                                    {{ $column['label'] }}
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700 bg-white dark:bg-gray-700">
                        @foreach($data as $key => $record)
                            @php
                                $recordId = $component->isMultiple() ? $key : $record;
                                $recordLabel = '';

                                if (is_object($record) && method_exists($record, 'getKey')) {
                                    $recordId = $record->getKey();

                                    // Try to get a suitable label for the record
                                    if (isset($columns[0]['key']) && method_exists($record, $columns[0]['key'])) {
                                        $recordLabel = $record->{$columns[0]['key']};
                                    } elseif (method_exists($record, '__toString')) {
                                        $recordLabel = (string) $record;
                                    }
                                }
                            @endphp
                            <tr
                                wire:key="record-{{ $recordId }}"
                                x-on:click="
                                    const value = '{{ $recordId }}';

                                    if ({{ $component->isMultiple() ? 'true' : 'false' }}) {
                                        if (! Array.isArray(selectedRecords)) {
                                            selectedRecords = []
                                        }

                                        const index = selectedRecords.indexOf(value)

                                        if (index !== -1) {
                                            selectedRecords.splice(index, 1)
                                        } else {
                                            selectedRecords.push(value)
                                        }
                                    } else {
                                        selectedRecords = [value]
                                    }
                                "
                                class="cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-600"
                            >
                                <td class="px-4 py-3 text-sm">
                                    <input
                                        type="{{ $component->isMultiple() ? 'checkbox' : 'radio' }}"
                                        class="rounded border-gray-300 text-primary-600 shadow-sm focus:border-primary-300 focus:ring focus:ring-primary-200 focus:ring-opacity-50"
                                        x-bind:checked="{{ $component->isMultiple() ? 'Array.isArray(selectedRecords) && selectedRecords.includes(\'' . $recordId . '\')' : 'selectedRecords && selectedRecords.includes(\'' . $recordId . '\')' }}"
                                    />
                                </td>
                                @foreach($columns as $column)
                                    <td class="whitespace-nowrap px-4 py-3 text-sm">
                                        @if(is_array($record) && isset($record[$column['key']]))
                                            {{ $record[$column['key']] }}
                                        @elseif(is_object($record) && isset($column['key']) && property_exists($record, $column['key']))
                                            {{ $record->{$column['key']} }}
                                        @elseif(is_object($record) && isset($column['key']) && method_exists($record, $column['key']))
                                            {{ $record->{$column['key']}() }}
                                        @elseif(is_object($record) && isset($column['key']) && method_exists($record, 'get' . ucfirst($column['key'])))
                                            {{ $record->{'get' . ucfirst($column['key'])}() }}
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="flex justify-end space-x-2">
                <x-filament::button
                    wire:click="closeModal"
                    color="secondary"
                    outlined
                >
                    Cancel
                </x-filament::button>

                <x-filament::button
                    x-on:click="
                        if ({{ $component->isMultiple() ? 'true' : 'false' }}) {
                            state = selectedRecords
                        } else {
                            state = selectedRecords[0] ?? null
                        }
                        $wire.closeModal()
                    "
                >
                    Confirm
                </x-filament::button>
            </div>
        </div>
    </div>
</x-dynamic-component>
