<?php

namespace App\Livewire\Components;

use Livewire\Component;

class RecordCreationModal extends Component
{
    public $modelClass;
    public $formData = [];

    public function open(string $modelClass): void
    {
        $this->modelClass = $modelClass;
        $this->formData = [];
    }

    public function save(): void
    {
        $model = new $this->modelClass;
        $model->fill($this->formData);
        $model->save();

        $this->emit('recordCreated', $model->id);
        $this->reset(['formData']);
    }

    public function render()
    {
        return view('components.record-picker.create');
    }
}
