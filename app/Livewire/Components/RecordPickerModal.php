<?php

namespace App\Livewire\Components;

use Livewire\Component;
use Livewire\WithPagination;

class RecordPickerModal extends Component
{
    use WithPagination;

    public $fieldId;
    public $modelClass;
    public $search = '';
    public $isOpen = false;
    public $isMultiple = false;
    public $selectedRecords = [];
    public $searchFields = [];

    protected $listeners = [
        'openRecordPickerModal' => 'open',
        'selectRecord' => 'selectRecord',
    ];

    public function open(string $fieldId, string $modelClass, array $searchFields = ['name'], bool $isMultiple = false): void
    {
        $this->fieldId = $fieldId;
        $this->modelClass = $modelClass;
        $this->searchFields = $searchFields;
        $this->isMultiple = $isMultiple;
        $this->isOpen = true;
    }

    public function selectRecord($recordId): void
    {
        if ($this->isMultiple) {
            if (in_array($recordId, $this->selectedRecords)) {
                $this->selectedRecords = array_filter($this->selectedRecords, fn($id) => $id !== $recordId);
            } else {
                $this->selectedRecords[] = $recordId;
            }
        } else {
            $this->selectedRecords = [$recordId];
            $this->emit('recordSelected', $this->fieldId, $recordId);
            $this->isOpen = false;
        }
    }

    public function render()
    {
        $query = ($this->modelClass)::query();
        if ($this->search) {
            $query->where(function ($q) {
                foreach ($this->searchFields as $field) {
                    $q->orWhere($field, 'like', '%' . $this->search . '%');
                }
            });
        }

        $records = $query->paginate(10);

        return view('components.record-picker.modal', [
            'records' => $records,
        ]);
    }
}
