<?php

namespace App\Filament\Components;

use Closure;
use Filament\Forms\Components\Field;

class RecordPicker extends Field
{
    protected string $view = 'forms.components.record-picker';

    protected string|Closure|null|\Illuminate\Database\Eloquent\Model $model = null;

    protected bool $isMultiple = false;

    protected array $searchFields = [];
    protected array $tableFields = [];
    protected array $formFields = [];

    public function model(string | Closure $model): static
    {
        $this->model = $model;
        return $this;
    }

    public function getModel(): string
    {
        return $this->evaluate($this->model);
    }

    public function multiple(bool $condition = true): static
    {
        $this->isMultiple = $condition;
        return $this;
    }

    public function isMultiple(): bool
    {
        return $this->isMultiple;
    }

    public function searchFields(array $fields): static
    {
        $this->searchFields = $fields;
        return $this;
    }

    public function tableFields(array $fields): static
    {
        $this->tableFields = $fields;
        return $this;
    }

    public function formFields(array $fields): static
    {
        $this->formFields = $fields;
        return $this;
    }

    public function getSearchFields(): array
    {
        return $this->searchFields ?: (new ($this->getModel()))->getFillable();
    }

    public function getTableFields(): array
    {
        return $this->tableFields ?: (new ($this->getModel()))->getFillable();
    }

    public function getFormFields(): array
    {
        return $this->formFields ?: (new ($this->getModel()))->getFillable();
    }
}
