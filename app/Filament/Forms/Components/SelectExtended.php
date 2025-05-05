<?php

namespace App\Filament\Forms\Components;

use Closure;
use Filament\Forms\Components\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Support\Components\ComponentManager;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\MessageBag;

class SelectExtended extends \Filament\Forms\Components\Select
{
//    public string $viewIdentifier = 'field';
//    public mixed $viewData;
////    public $field;
///

    public bool | Closure $isDisabled = false;

    public bool | Closure $isPrefixInline = false;

    public bool | Closure $isSuffixInline = false;

    public string | Htmlable | Closure | null $prefixLabel = null;
    public array $prefixActions = [];
    public string | Closure | null $prefixIcon = null;
    public  string | Htmlable | Closure | null $suffixLabel = null;
    public array $suffixActions = [];
    public string|Closure|null $suffixIcon = null;

    public ?string $statePath = null;

    public Closure|bool|null $canSelectPlaceholder = false;

    public string|Closure|Htmlable|null $label = null;

    public bool | Closure $isHtmlAllowed = false;


    public MessageBag $errors;

    protected function setUp(): void
    {
        parent::setUp();

        $this->errors = new MessageBag();

        $this->default(static fn (Select $component): ?array => $component->isMultiple() ? [] : null);

        $this->afterStateHydrated(static function (Select $component, $state): void {
            if (! $component->isMultiple()) {
                return;
            }

            if (is_array($state)) {
                return;
            }

            $component->state([]);
        });

        $this->getOptionLabelUsing(static function (Select $component, $value): ?string {
            $options = $component->getOptions();

            foreach ($options as $groupedOptions) {
                if (! is_array($groupedOptions)) {
                    continue;
                }

                if (! array_key_exists($value, $groupedOptions)) {
                    continue;
                }

                return $groupedOptions[$value];
            }

            if (! array_key_exists($value, $options)) {
                return $value;
            }

            return $options[$value];
        });

        $this->getOptionLabelsUsing(static function (Select $component, array $values): array {
            $options = $component->getOptions();

            $labels = [];

            foreach ($values as $value) {
                foreach ($options as $groupedOptions) {
                    if (! is_array($groupedOptions)) {
                        continue;
                    }

                    if (! array_key_exists($value, $groupedOptions)) {
                        continue;
                    }

                    $labels[$value] = $groupedOptions[$value];

                    continue 2;
                }

                $labels[$value] = $options[$value] ?? $value;
            }

            return $labels;
        });

        $this->transformOptionsForJsUsing(static function (Select $component, array $options): array {
            return collect($options)
                ->map(fn ($label, $value): array => is_array($label)
                    ? ['label' => $value, 'choices' => $component->transformOptionsForJs($label)]
                    : ['label' => $label, 'value' => strval($value), 'disabled' => $component->isOptionDisabled($value, $label)])
                ->values()
                ->all();
        });

        $this->placeholder(static fn (Select $component): ?string => $component->isDisabled() ? null : __('filament-forms::components.select.placeholder'));

        $this->suffixActions([
            $this->getCreateOptionAction(),
            $this->getEditOptionAction(),
        ]);
    }

    public function extractPublicMethods(): array
    {
        return ComponentManager::resolve()->extractPublicMethods($this);
    }

}
