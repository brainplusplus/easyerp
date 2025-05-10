<?php

namespace App\Filament\Forms\Components;

use Filament\Support\Contracts\TranslatableContentDriver;
use App\Filament\Tables;
use Livewire\Component;
use Filament\Tables\Concerns\InteractsWithTable;

use App\Models\User;
use Closure;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\Column;
use Filament\Tables\Filters\Filter;
use Illuminate\Support\Collection;
use Illuminate\View\ComponentAttributeBag;
use Livewire\Attributes\On;

class SelectLookupTable extends SelectExtended
{
    protected bool $useLookup = false;
    protected ?Closure $lookupColumns = null;
    protected ?Closure $lookupFilters = null;
    protected ?Closure $lookupQuery = null;

    public SelectExtended $select;

    protected function setUp(): void
    {
        parent::setUp();

//        $this->select = SelectExtended::make('test') ->label('Test')
//            ->options(User::all()->pluck('name', 'id'));

        $this->registerListeners([
            'selectLookupTableSelected' => [
                function (Select $component, Collection $records): void {
                    $this->setSelectedRecords($records);
                    Notification::make()
                        ->title('Saved successfully')
                        ->success()
                        ->send();
                } ,
            ],
        ]);
    }

    public function lookupQuery(Closure $callback): static
    {
        $this->lookupQuery = $callback;
        return $this;
    }

    public function lookupColumns(array|Closure $columns): static
    {
        $this->lookupColumns = is_array($columns) ? fn () => $columns : $columns;
        return $this;
    }

    public function lookupFilters(array|Closure $filters): static
    {
        $this->lookupFilters = is_array($filters) ? fn () => $filters : $filters;
        return $this;
    }

    public function useLookup(bool $condition = true): static
    {
        $this->useLookup = $condition;
        return $this;
    }

    public function getLookupQuery()
    {
        return $this->evaluate($this->lookupQuery);
    }

    public function getLookupColumns(): array
    {
        return $this->evaluate($this->lookupColumns) ?? [];
    }

    public function getLookupFilters(): array
    {
        return $this->evaluate($this->lookupFilters) ?? [];
    }

    public function getView(): string
    {
        return 'filament.forms.components.select-lookup';
    }

    #[On('selectLookupTableSelected')]
    protected function setSelectedRecords(array|string $records): void
    {
        Notification::make()
            ->title('Saved 2 successfully')
            ->success()
            ->send();
        // Jika multiple
        if ($this->isMultiple()) {
            $this->state($records); // langsung set array value
        } else {
            $this->state(is_array($records) ? $records[0] ?? null : $records);
        }
    }

    public function getSelect(): SelectExtended {
        $this->select = $this;
        return $this->select;
    }
    public function renderSelect(): \Illuminate\View\View
    {
        return view('filament-forms::components.select', [
            'attributes' => new ComponentAttributeBag,
            ...$this->extractPublicMethods(),
            ...(isset($this->viewIdentifier) ? [$this->viewIdentifier => $this] : []),
            ...$this->viewData,
        ],
        );
    }

    function startsWithAnyLetter(string $text, array $letters): bool
    {
        $text = strtolower($text);
        foreach ($letters as $letter) {
            if (str_starts_with($text, strtolower($letter))) {
                return true;
            }
        }
        return false;
    }
}
