<x-dynamic-component
    :component="$getFieldWrapperView()"
    :id="$getId()"
    :label="$getLabel()"
    :label-sr-only="$isLabelHidden()"
    :helper-text="$getHelperText()"
    :hint="$getHint()"
    :hint-icon="$getHintIcon()"
    :required="$isRequired()"
    :state-path="$getStatePath()"
>
    <div
        x-data="{
            hasSearchMoreOption: {{ $hasSearchMoreOption() ? 'true' : 'false' }},
        }"
        x-on:odoo-select-change.window="
            if ($event.detail.id === '{{ $getId() }}') {
                $wire.set('{{ $getStatePath() }}', $event.detail.value)
            }
        "
    >
        <div class="relative">
            @php
                $selectOptions = $getOptions();

                // Add "Search More..." option if enabled
                if ($hasSearchMoreOption() && !empty($selectOptions)) {
                    if ($selectOptions instanceof \Illuminate\Support\Collection) {
                        $selectOptions = $selectOptions->all();
                    }

                    $searchMoreKey = 'search_more';

                    // Add a separator before the search more option
                    $selectOptions['divider'] = '──────────';

                    // Add the search more option as the last option
                    $selectOptions[$searchMoreKey] = 'Search More...';
                }

                $overrideOptions = $selectOptions;
            @endphp

            <select
                id="{{ $getId() }}"
                {{ $isMultiple() ? 'multiple' : '' }}
                {!! $isDisabled() ? 'disabled' : '' !!}
                {!! $isAutofocused() ? 'autofocus' : '' !!}
                {!! ($placeholder = $getPlaceholder()) ? "data-placeholder=\"{$placeholder}\"" : '' !!}
                {{ $attributes->merge($getExtraAttributes())->merge($getExtraInputAttributeBag()->getAttributes()) }}
                x-on:change="
                    const value = $event.target.value

                    if (value === 'search_more') {
                        $event.preventDefault()
                        $event.stopPropagation()

                        // Reset selection to previous value
                        if (Array.isArray($wire.{{ $getStatePath() }})) {
                            $el.value = $wire.{{ $getStatePath() }}
                        } else {
                            $el.value = $wire.{{ $getStatePath() }} || ''
                        }

                        // Get the search more action
                        let actions = {{ json_encode($getActions()) }};
                        let searchMoreAction = actions.find(action => action.name === 'searchMore')

                        if (searchMoreAction) {
                            // Trigger the searchMore action
                            $wire.mountAction('{{ $getStatePath() }}', 'searchMore')
                        }

                        return false
                    }
                "
            >
                @if (! $isMultiple() && ! $isOptionDisabled(null))
                    <option value="">{{ $getPlaceholder() }}</option>
                @endif

                @foreach ($overrideOptions as $value => $label)
                    @if ($label === 'divider')
                        <option disabled>{{ $value }}</option>
                    @else
                        <option
                            value="{{ $value }}"
                            {!! $isOptionDisabled($value) ? 'disabled' : '' !!}
                            @selected(in_array($value, $getSelectedOptions()))
                        >
                            {{ $label }}
                        </option>
                    @endif
                @endforeach
            </select>
        </div>
    </div>
</x-dynamic-component>
