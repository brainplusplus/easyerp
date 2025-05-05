@php
    use Filament\Support\Facades\FilamentView;

    $canSelectPlaceholder = $this->select->canSelectPlaceholder();
    $isDisabled = $this->select->isDisabled();
    $isPrefixInline = $this->select->isPrefixInline();
    $isSuffixInline = $this->select->isSuffixInline();
    $prefixActions = $this->select->getPrefixActions();
    $prefixIcon = $this->select->getPrefixIcon();
    $prefixLabel = $this->select->getPrefixLabel();
    $suffixActions = $this->select->getSuffixActions();
    $suffixIcon = $this->select->getSuffixIcon();
    $suffixLabel = $this->select->getSuffixLabel();
    $statePath = $this->select->getStatePath();
@endphp

<x-dynamic-component
    :component="$this->select->getFieldWrapperView()"
    :field="$this->select"
    :inline-label-vertical-alignment="\Filament\Support\Enums\VerticalAlignment::Center"
>
    <x-filament::input.wrapper
        :disabled="$this->select->isDisabled"
        :inline-prefix="$this->select->isPrefixInline"
        :inline-suffix="$this->select->isSuffixInline"
        :prefix="$this->select->prefixLabel"
        :prefix-actions="$this->select->prefixActions"
        :prefix-icon="$this->select->prefixIcon"
        :prefix-icon-color="$this->select->getPrefixIconColor()"
        :suffix="$this->select->suffixLabel"
        :suffix-actions="$this->select->suffixActions"
        :suffix-icon="$this->select->suffixIcon"
        :suffix-icon-color="$this->select->getSuffixIconColor()"
        :valid="! $this->select->errors->has($this->select->statePath)"
        :attributes="
            \Filament\Support\prepare_inherited_attributes($this->select->getExtraAttributeBag())
                ->class(['fi-fo-select'])
        "
    >
        @if ((! ($this->select->isSearchable() || $this->select->isMultiple()) && $this->select->isNative()))
            <x-filament::input.select
                :autofocus="$this->select->isAutofocused()"
                :disabled="$this->select->isDisabled"
                :id="$this->select->getId()"
                :inline-prefix="$this->select->isPrefixInline && (count($this->select->prefixActions) || $this->select->prefixIcon || filled($this->select->prefixLabel))"
                :inline-suffix="$this->select->isSuffixInline && (count($this->select->suffixActions) || $this->select->suffixIcon || filled($this->select->suffixLabel))"
                :required="$this->select->isRequired() && (! $this->select->isConcealed())"
                :attributes="
                    $this->select->getExtraInputAttributeBag()
                        ->merge([
                            $this->select->applyStateBindingModifiers('wire:model') => $this->select->statePath,
                        ], escape: false)
                "
            >
                @php
                    $isHtmlAllowed = $this->select->isHtmlAllowed();
                @endphp

                @if ($this->select->canSelectPlaceholder)
                    <option value="">
                        @if (! $this->select->isDisabled)
                            {{ $this->select->getPlaceholder() }}
                        @endif
                    </option>
                @endif

                @foreach ($this->select->getOptions() as $this->select->value => $this->select->label)
                    @if (is_array($this->select->label))
                        <optgroup label="{{ $this->select->value }}">
                            @foreach ($this->select->label as $this->select->groupedValue => $this->select->groupedLabel)
                                <option
                                    @disabled($this->select->isOptionDisabled($this->select->groupedValue, $this->select->groupedLabel))
                                    value="{{ $this->select->groupedValue }}"
                                >
                                    @if ($this->select->isHtmlAllowed)
                                        {!! $this->select->groupedLabel !!}
                                    @else
                                        {{ $this->select->groupedLabel }}
                                    @endif
                                </option>
                            @endforeach
                        </optgroup>
                    @else
                        <option
                            @disabled($this->select->isOptionDisabled($this->select->value, $this->select->label))
                            value="{{ $this->select->value }}"
                        >
                            @if ($this->select->isHtmlAllowed)
                                {!! $this->select->label !!}
                            @else
                                {{ $this->select->label }}
                            @endif
                        </option>
                    @endif
                @endforeach
            </x-filament::input.select>
        @else
            <div
                class="hidden"
                x-data="{
                    isDisabled: @js($this->select->isDisabled),
                    init: function () {
                        const container = $this->select->el.nextElementSibling
                        container.dispatchEvent(
                            new CustomEvent('set-select-property', {
                                detail: { isDisabled: this.isDisabled },
                            }),
                        )
                    },
                }"
            ></div>
            <div
                @if (FilamentView::hasSpaMode())
                    {{-- format-ignore-start --}}x-load="visible || event (ax-modal-opened)"{{-- format-ignore-end --}}
                @else
                    x-load
                @endif
                x-load-src="{{ \Filament\Support\Facades\FilamentAsset::getAlpineComponentSrc('select', 'filament/forms') }}"
                x-data="selectFormComponent({
                            canSelectPlaceholder: @js($this->select->canSelectPlaceholder),
                            isHtmlAllowed: @js($this->select->isHtmlAllowed()),
                            getOptionLabelUsing: async () => {
                                return await $this->select->wire.getFormSelectOptionLabel(@js($this->select->statePath))
                            },
                            getOptionLabelsUsing: async () => {
                                return await $this->select->wire.getFormSelectOptionLabels(@js($this->select->statePath))
                            },
                            getOptionsUsing: async () => {
                                return await $this->select->wire.getFormSelectOptions(@js($this->select->statePath))
                            },
                            getSearchResultsUsing: async (search) => {
                                return await $this->select->wire.getFormSelectSearchResults(@js($this->select->statePath), search)
                            },
                            isAutofocused: @js($this->select->isAutofocused()),
                            isMultiple: @js($this->select->isMultiple()),
                            isSearchable: @js($this->select->isSearchable()),
                            livewireId: @js($this->select->this->getId()),
                            hasDynamicOptions: @js($this->select->hasDynamicOptions()),
                            hasDynamicSearchResults: @js($this->select->hasDynamicSearchResults()),
                            loadingMessage: @js($this->select->getLoadingMessage()),
                            maxItems: @js($this->select->getMaxItems()),
                            maxItemsMessage: @js($this->select->getMaxItemsMessage()),
                            noSearchResultsMessage: @js($this->select->getNoSearchResultsMessage()),
                            options: @js($this->select->getOptionsForJs()),
                            optionsLimit: @js($this->select->getOptionsLimit()),
                            placeholder: @js($this->select->getPlaceholder()),
                            position: @js($this->select->getPosition()),
                            searchDebounce: @js($this->select->getSearchDebounce()),
                            searchingMessage: @js($this->select->getSearchingMessage()),
                            searchPrompt: @js($this->select->getSearchPrompt()),
                            searchableOptionFields: @js($this->select->getSearchableOptionFields()),
                            state: $this->select->wire.{{ $this->select->applyStateBindingModifiers("\$this->select->entangle('{$this->select->statePath}')") }},
                            statePath: @js($this->select->statePath),
                        })"
                wire:ignore
                x-on:keydown.esc="select.dropdown.isActive && $this->select->event.stopPropagation()"
                x-on:set-select-property="$this->select->event.detail.isDisabled ? select.disable() : select.enable()"
                {{
                    $this->select->attributes
                        ->merge($this->select->getExtraAlpineAttributes(), escape: false)
                        ->class([
                            '[&_.choices\_\_inner]:ps-0' => $this->select->isPrefixInline && (count($this->select->prefixActions) || $this->select->prefixIcon || filled($this->select->prefixLabel)),
                        ])
                }}
            >
                <select
                    x-ref="input"
                    {{
                        $this->select->getExtraInputAttributeBag()
                            ->merge([
                                'disabled' => $this->select->isDisabled,
                                'id' => $this->select->getId(),
                                'multiple' => $this->select->isMultiple(),
                            ], escape: false)
                            ->class([
                                'h-9 w-full rounded-lg border-none bg-transparent !bg-none',
                            ])
                    }}
                ></select>
            </div>
        @endif
    </x-filament::input.wrapper>
</x-dynamic-component>
