<?php

namespace App\Filament\Forms\Components;
use App\Models\User;
use Closure;
use Filament\Actions\Concerns\CanDispatchEvent;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasRecord;
use Filament\Forms\Components\Livewire;
use Filament\Forms\Components\Select;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Infolists\Contracts\HasInfolists;
use Filament\Notifications\Notification;
use Filament\Support\Concerns\ResolvesDynamicLivewireProperties;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\BulkAction;
use Filament\Tables\Actions\Concerns\InteractsWithRecords;
use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\HasActions;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\Filter;
use App\Filament\Tables;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\View\ComponentAttributeBag;
use Livewire\Attributes\On;
use Filament\Forms\Components\Field;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Exceptions\PropertyNotFoundException;

class SelectLookup extends Select implements HasForms, HasTable
{
    use InteractsWithTable;
    use InteractsWithForms;
    use ResolvesDynamicLivewireProperties;
    use Tables\Concerns\CanPaginateRecords;
    use CanDispatchEvent;
    public Select $select;

    protected ?Select $selectField = null;
    protected Builder | Closure | null $lookupQuery;
    protected ?Closure $lookupColumns = null;
    protected ?Closure $lookupFilters = null;

    public function setUp(): void
    {
        parent::setUp();
        $this->registerListeners(['selectLookupTableSelected' => [function ($component) {
        //...
            Log::emergency('test3');


            $this->dispatchTo("select-lookup-table",'selectLookupTableSelected2', []);

//            $this->dispatchTo(\App\Livewire\SelectLookupTable::class,'selectLookupTableSelected2', []);
//            dd('test3');

        Notification::make()
            ->title('Saved 33322 successfully')
            ->success()
            ->send();
    }]]);
        $this->afterStateHydrated(function (SelectLookup $component, $state) {
            $this->bootedInteractsWithTable();
//            $this->selectField = $this->select = Select::make($this->getName())->options($this->getLookupQuery()->pluck('id', 'name'));
//            $this->selectField->container($this->container);
            Log::emergency($this->getFieldWrapperView());
            Log::critical(json_encode($this->getLookupQuery()->pluck('name', 'id')));

            $component->options($this->getLookupQuery()->pluck('name', 'id'));
            $component->registerListeners(['selectLookupTableSelected' => [function ($component) {
                //...
                Log::emergency('test5');

                dd('test5');
                Notification::make()
                    ->title('Saved 33355 successfully')
                    ->success()
                    ->send();
            }]]);
        });

        Log::emergency('The system is down! ');

//        $this->registerListeners([
//            'selectLookupTableSelected' => 'handleSelected',
//        ]);
    }

    public function handleSelected($payload)
    {
        dd('test5');
        Notification::make()
            ->title('Saved 33355 successfully')
            ->success()
            ->send();
    }

    public function selectField(Select $select): static
    {
        $this->selectField = $select;
        return $this;
    }

    public function getSelectField(): ?Select
    {
        return $this->selectField;
    }

    public function lookupQuery(Builder | Closure | null $lookupQuery): static
    {
        $this->lookupQuery = $lookupQuery;
        return $this;
    }

    public function lookupColumns(array|Closure $columns): static
    {
        $this->lookupColumns = is_array($columns) ? fn () => $columns : $columns;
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

    public function getInstance(){
        return $this;
    }

    public function renderTable()
    {
//        if (! $this->isPrepared()) {
//            return '';
//        }

//        $comp = new \App\Livewire\SelectLookupTable();
//        $comp->mount($this->getStatePath());
//        $comp->bootedInteractsWithTable();
//        return $comp->render();

//        dd($this->container);
//        $livewireComponent = Livewire::make(
//            'select-lookup-table',
//            [
//                'statePath' => $this->getStatePath(),
//            ]
//        );

//        $livewireComponent = new Livewire(
//            'select-lookup-table',
//            [
//                'id' => Str::orderedUuid(),
//                'statePath' => $this->getStatePath(),
//            ]
//        );
//
//        $livewireComponent->id = Str::orderedUuid();

        $livewireComponent = new Livewire(
            'select-lookup-table',
            [
                'key' => Str::orderedUuid(),
                'id' => Str::orderedUuid(),
                'statePath' => $this->getStatePath(),
                'selectedRecords' => $this->getState()
            ]
        );

//        $livewireComponent->configure();

        $livewireComponent->container($this->container);

        // Mengembalikan hasil render sebagai string HTML
        return time().$livewireComponent->render()->render();
//        return Livewire::make(
//            \App\Livewire\SelectLookupTable::class,
//            ['statePath' => $this->getStatePath()]
//        );
    }

    protected function isPrepared(): bool
    {
//        dd($this->container);
        // Cek kalau container dan statePath sudah ready
        return $this->container !== null && $this->getStatePath() !== null;
    }

    public function rendered()
    {
        $this->dispatch('trigger-select-records', [
            'records' => $this->getState(), // The IDs of your selected rows
        ]);
    }

    public function getView(): string
    {
        return 'filament.forms.components.select-lookup';
    }


    ///table


//    use InteractsWithActions;
    public function __get($property): mixed
    {

        if (
            $this instanceof HasForms &&
            (! $this->isCachingForms()) &&
            $form = $this->getForm($property)
        ) {
            return $form;
        }

        if (
            $this instanceof HasInfolists &&
            $infolist = $this->getInfolist($property)
        ) {
            return $infolist;
        }

        if (
            $this instanceof \Filament\Actions\Contracts\HasActions &&
            $action = $this->getAction($property)
        ) {
            return $action;
        }
        return [];
    }

    public function table(Tables\Table $table): Tables\Table
    {
        $this->selectedTableRecords = $this->selectedRecords;
        return $table
            ->query(User::query())
            ->columns([
                Tables\Columns\TextColumn::make('name'),
            ])
            ->filters([
                // ...
            ])
            ->actions([
                // ...
                Tables\Actions\Action::make('tessss')->action(fn (User $record) => $record->id )
                    ->requiresConfirmation()
            ])
            ->bulkActions([
                // ...
                Tables\Actions\BulkAction::make('choose')
//                    ->hiddenLabel(true)
//                    ->hidden(true)
                    ->label('Choose selected')
                    ->color('success')
                    ->action(function (Collection $records): void {
//                        $this->dispatch('close-modal');

                        $value = [
                            'statePath' => $this->statePath,
                            'value' => $records->isNotEmpty() ? $records->first()->id : [],
                        ];
//                        dd($value);
//                        dd($this->cachedSelectedTableRecords);
//                        $this->dispatch('updateFormComponentState', $value);
                        $this->js('Livewire.all()[0].$wire.set("'.$this->statePath.'",'.json_encode($records->isNotEmpty() ? $records->pluck('id'): []).')');
//                        $this->dispatch('selectLookupTableSelected', records: $records)
//                        ->to("app.filament.resources.user-resource.pages.create-user");
//                        $this->dispatchFormEvent('selectLookupTableSelected', $this->statePath, $records);
                    })
            ])
            ;
    }

    public function getTablePage(): int
    {
        return $this->getPage($this->getTablePaginationPageName());
    }
    public function renderTable2(){
        return $this->table->view('filament.forms.components.select-lookup-table')->render()->render();
    }
}
