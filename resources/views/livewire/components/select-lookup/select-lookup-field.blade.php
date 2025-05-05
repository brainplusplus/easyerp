{{--{{ $this->select->render() }}--}}

@php
    $selectField = \Filament\Forms\Components\Select::make('state')
        ->options([
            'option-1' => 'Option 1',
            'option-2' => 'Option 2',
        ]);
@endphp

{{ $selectField->render() }}
