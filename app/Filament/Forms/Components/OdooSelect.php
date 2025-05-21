<?php

namespace App\Filament\Forms\Components;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Actions\Action;
use Filament\Support\Concerns\HasExtraAttributes;
use Illuminate\Support\Collection;

class OdooSelect extends Select
{
    protected bool $hasSearchMoreOption = true;

    protected bool $isMultiple = false;

    protected ?string $tableModalHeading = null;

    protected ?string $tableModalDescription = null;

    protected array|\Closure|null $tableColumns = null;

    protected ?\Closure $modifyTableQueryUsing = null;

    public function searchMore(bool $condition = true): static
    {
        $this->hasSearchMoreOption = $condition;

        return $this;
    }

    public function tableModalHeading(string $heading): static
    {
        $this->tableModalHeading = $heading;

        return $this;
    }

    public function tableModalDescription(?string $description): static
    {
        $this->tableModalDescription = $description;

        return $this;
    }

    public function tableColumns(array|\Closure $columns): static
    {
        $this->tableColumns = $columns;

        return $this;
    }

    public function modifyTableQueryUsing(?\Closure $callback): static
    {
        $this->modifyTableQueryUsing = $callback;

        return $this;
    }

    public function getTableColumns(): array
    {
        if ($this->tableColumns === null) {
            return [];
        }

        return $this->evaluate($this->tableColumns);
    }

    public function getTableModalHeading(): string
    {
        return $this->tableModalHeading ?? 'Search Records';
    }

    public function getTableModalDescription(): ?string
    {
        return $this->tableModalDescription;
    }

    public function hasSearchMoreOption(): bool
    {
        return $this->hasSearchMoreOption;
    }

    public function getModifyTableQueryUsing(): ?\Closure
    {
        return $this->modifyTableQueryUsing;
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->registerActions([
            fn (OdooSelect $component): Action =>
                Action::make('searchMore')
                    ->label('Search More...')
                    ->modalHeading($this->getTableModalHeading())
                    ->modalDescription($this->getTableModalDescription())
                    ->extraAttributes(['class' => 'filament-odoo-select-search-more'])
                    ->modalContent(view(
                        'filament.forms.components.odoo-select.modal',
                        ['component' => $component]
                    ))
                    ->visible(fn (): bool => $component->hasSearchMoreOption()),
        ]);

        $this->afterStateHydrated(function (OdooSelect $component, $state) {
            // Initialize table selection with current value
            if ($state) {
                $component->searchMoreState($state);
            }
        });

        $this->saveRelationshipsUsing(null);
    }

    public function multiple(bool $condition = true): static
    {
        $this->isMultiple = $condition;

        return parent::multiple($condition);
    }

    public function isMultiple(): bool
    {
        return $this->isMultiple;
    }

    public function searchMoreState($state): void
    {
        $this->getChildComponentContainer()->fill(['selectedRecords' => $state]);
    }
}
