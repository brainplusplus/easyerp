<?php

namespace App\Livewire;

use App\Filament\Forms\Components\SelectExtended;
use App\Models\User;
use Filament\Forms\ComponentContainer;
use Filament\Forms\Components\Select;
use Filament\Support\Components\ComponentManager;
use Illuminate\View\ComponentAttributeBag;
use Livewire\Component;

class SelectLookupField extends Component
{

    public function render()
    {
//        dd('test2');
//        dd($this->select);
        return view('livewire.select-lookup-field');
    }
    public Select $select;
    public ?string $statePath = null;

    public function updated($property)
    {
        if ($property === 'selectField.state') {
            $this->dispatch('updateFormComponentState', [
                'statePath' => $this->statePath,
                'value' => $this->select->getState(),
            ]);
        }
    }
    public function renderSelect(): \Illuminate\View\View
    {
        $excludes = ['viewData','viewIdentifier','lookupQuery', 'lookupColumns','lookupFilters','useLookup','getLookupQuery','getLookupColumns','getLookupFilters','getView','getSelect'];
        $params = [
            'attributes' => new ComponentAttributeBag,
//                ...array_filter(ComponentManager::resolve()->extractPublicMethods($this->select), fn ($_, $key) => !in_array($key, $excludes),
//                ARRAY_FILTER_USE_BOTH),
            ...ComponentManager::resolve()->extractPublicMethods($this->select),
//            ...(isset($this->select->viewIdentifier) ? [$this->select->viewIdentifier => $this->select] : []),
            ...(['field' => $this->select]),
//        ...[],
//            ...$this->select->viewData,
        ];
//        $select = (Select::) $this->select;
//        dd($this->select);

//        $params = array_filter($params, fn ($_, $key) => !in_array($key, $excludes),ARRAY_FILTER_USE_BOTH);
//        $params['viewData'] = 'getDefaultView';
//        $params['viewIdentifier'] = 'field';
//                var_dump(array_keys($params));
//        exit();
        return view('filament-forms::components.select',$params
        );
    }
}
