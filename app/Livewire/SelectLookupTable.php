<?php

namespace App\Livewire;

use App\Filament\Forms\Components\SelectLookup;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\Concerns\CanBeMounted;
use Filament\Actions\Concerns\CanDispatchEvent;
use Filament\Actions\Concerns\HasAction;
use Filament\Actions\Concerns\HasMountableArguments;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Support\Contracts\TranslatableContentDriver;
use App\Filament\Tables;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Livewire\Attributes\On;
use Livewire\Component;
use Filament\Tables\Concerns\InteractsWithTable;
use Closure;

class SelectLookupTable extends Component implements HasForms, Tables\Contracts\HasTable
{
    use InteractsWithTable;
    use InteractsWithForms;
    use InteractsWithActions;

//    protected $listeners = ['selectLookupTableSelected2' => '$refresh'];


//    public Tables\Table $table;
//    use CanDispatchEvent;
    public function showAction(): Action
    {

        $this->id = Str::orderedUuid();
        Notification::make()
            ->title('Saved 2 SelectLookupTable:showAction')
            ->success()
            ->send();
        return Action::make('test')
            ->requiresConfirmation()
            ->action(function (array $arguments) {
                dd('Test action called', $arguments);
            })->modal();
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

//    #[On('selectLookupTableSelected2')]
//    public function setSelectedRecords(array|string $records): void
//    {
//        Notification::make()
//            ->title('Saved 2 setSelectedRecords successfully')
//            ->success()
//            ->send();
//        // Jika multiple
//        if ($this->isMultiple()) {
//            $this->state($records); // langsung set array value
//        } else {
//            $this->state(is_array($records) ? $records[0] ?? null : $records);
//        }
//    }

//    public SelectLookup $instance;

    public ?string $id;
    public ?string $statePath;
    public array|string|int $selectedRecords;
    public Builder | Closure | null $lookupQuery = null;

    public function mount(string $id, string $statePath, $selectedRecords = null, Builder | Closure | null $lookupQuery): void
    {
//        $this->instance = $instance;
        $this->selectedRecords = $selectedRecords;
        $this->selectedTableRecords = $selectedRecords;
        $this->cachedSelectedTableRecords = User::query()->whereKey($selectedRecords)->get();
        if(count($selectedRecords) > 0) {
//            dd($this->cachedSelectedTableRecords);
//            dd($selectedRecords);
        }
        $this->id = $id;
        $this->statePath = $statePath;
        $this->lookupQuery = $lookupQuery;
    }

    public function lookupQuery(Builder | Closure | null $lookupQuery): static
    {
        $this->lookupQuery = $lookupQuery;
        return $this;
    }

    public function getLookupQuery()
    {
        return $this->evaluate($this->lookupQuery);
    }

    public function isTableRecordSelectable(): ?Closure
    {
//        dd('test');
//        $this->getAllTableSummaryQuery();
//        $this->getTableSummarySelectedState()
//        $this->table->getTab()
        return function () {
            // Cek apakah ID record ada dalam selectedRecords
            return count($this->selectedRecords) > 0;
        };
    }
    public function mountSelectTableBulkAction(string $name, ?array $selectedRecords = null): mixed
    {
//        dd($selectedRecords);
        $this->mountedTableBulkAction = $name;

        if ($selectedRecords !== null) {
            $this->selectedTableRecords = $selectedRecords;
        }

        $action = $this->getMountedTableBulkAction();

        if (! $action) {
            return null;
        }

        if ($action->isDisabled()) {
            return null;
        }

        $this->cacheMountedTableBulkActionForm(mountedBulkAction: $action);

        return null;
    }
    protected function getTableBulkActions(): array
    {
        return [
            Tables\Actions\BulkAction::make('choose')
                ->label('Choose')
                ->color('danger')
                ->action(function (Collection $records): void {
//                    $this->dispatch('close-modal');
//                    $this->dispatchFormEvent('selectLookupTableSelected', [
//                        'statePath' => $this->statePath,
//                        'records' => $records,
//                    ]);
                }),
        ];
    }


    protected function getTableQuery()
    {
        /** @var \App\Filament\Forms\Components\SelectLookup $component */
        $component = $this->getFormComponent();
        return $component->getLookupQuery();
    }

    protected function getTableColumns(): array
    {
        return $this->getFormComponent()->getLookupColumns();
    }

    protected function getTableFilters(): array
    {
        return $this->getFormComponent()->getLookupFilters();
    }

    public function selectRecord($recordId)
    {
//        $this->dispatch('close-modal');
        $this->dispatch('selectLookupTableSelected', [
            'statePath' => $this->statePath,
            'recordId' => $recordId,
        ]);
    }

    protected function getFormComponent()
    {
        return filament()->getCurrentPanel()
            ->getFormComponent($this->statePath);
    }

    public function render()
    {
        return view('livewire.select-lookup-table');
    }

    public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
    {
        // TODO: Implement makeFilamentTranslatableContentDriver() method.
        return null;
    }
}
