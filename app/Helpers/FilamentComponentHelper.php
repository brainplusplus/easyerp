<?php
namespace App\Helpers;

use App\Models\Resources\ResAdministrativeDivision;
use App\Models\Resources\ResCountry;
use App\Traits\Helpers\Filament\Forms\Components\HasFormTextGenerators;
use App\Traits\Helpers\Filament\Forms\Components\HasFormUploadFileGenerators;
use App\Traits\Helpers\Filament\Forms\Components\HasFormSelectAddressGenerators;
use App\Traits\Helpers\Filament\Forms\Components\HasFormSelectGenerators;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Filament\Forms\Components\FileUpload;
class FilamentComponentHelper {
    use HasFormUploadFileGenerators;
    use HasFormSelectGenerators;
    use HasFormSelectAddressGenerators;
    use HasFormTextGenerators;


    public static function generateSelectParentJsonForms(
        $model = Model::class, $label = "Parent",
        $isUsingCompleteName = true
    ){
        $forms = [
            Select::make('parent_id')
                ->label($label)
                ->options(
                    $isUsingCompleteName ?
                        $model::all()->pluck('complete_name', 'id') :
                        $model::all()->pluck('name', 'id')
                )
                ->searchable()
                ->nullable()
                ->reactive()
                ->afterStateUpdated(fn ($state, callable $set, callable $get) =>
                FilamentComponentHelper::updatePathFields($model, $get('name'), $set, $state)
                ),

            Hidden::make('parent')
                ->dehydrateStateUsing(function ($state, callable $get) use ($model) {
                    $parentId = $get('parent_id');
                    if ($parentId) {
                        $parent = $model::find($parentId);
                        return $parent ? $parent->toArrayJson() : (object)[];
                    }
                    return (object)[];
                }),

            Hidden::make('parent_path'),
        ];
        if($isUsingCompleteName){
            $forms[] = Hidden::make('complete_name');
        }
        return $forms;
    }

    public static function updatePathFields($model, ?string $name, callable $set, ?string $parentId = null): void
    {
        if (!$name && !$parentId) {
            return;
        }

        $uuid = $name ? StringHelper::GenerateUUIDFromString($name) : null;

        if ($parentId) {
            $parent = $model::find($parentId);
            if ($parent) {
                $parentPath = $parent->parent_path . '/' . $uuid;
                $completeName = $parent->complete_name . ' / ' . $name;
            } else {
                $parentPath = $uuid;
                $completeName = $name;
            }
        } else {
            $parentPath = $uuid;
            $completeName = $name;
        }

        $set('parent_path', $parentPath);
        $set('complete_name', $completeName);
    }


}
