<?php

namespace Modules\HumanResource\Filament\Resources;

use Illuminate\Database\Eloquent\Builder;
use Modules\HumanResource\Filament\Resources\ResDocumentTypeResource\Pages;
use Modules\HumanResource\Filament\Resources\ResDocumentTypeResource\RelationManagers;
use App\Models\Resources\ResDocumentType;
use App\Traits\Resources\GeneratesCleanModelLabel;
use App\Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use App\Filament\Tables;
use Filament\Tables\Table;

class ResDocumentTypeResource extends Resource
{
    use GeneratesCleanModelLabel;

    protected static ?string $model = ResDocumentType::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Configuration - Others';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Hidden::make('module_name')->default('HumanResource'),
                Forms\Components\TextInput::make('name')->required(),
                Forms\Components\TextInput::make('description')->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('description')->sortable()->searchable(),
            ])
            ->modifyQueryUsing(function (Builder $query) {
                return $query->where('module_name', 'HumanResource');
            })
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListResDocumentTypes::route('/'),
            'create' => Pages\CreateResDocumentType::route('/create'),
            'view' => Pages\ViewResDocumentType::route('/{record}'),
            'edit' => Pages\EditResDocumentType::route('/{record}/edit'),
        ];
    }
}
